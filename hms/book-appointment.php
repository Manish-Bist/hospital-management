
<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

include('include/config.php');
include('include/checklogin.php');
check_login();
$newtimeslot = "";

function checkDoctorAvailability($doctorId, $appointmentDate, $appointmentTime)
{
    global $con;
    
 
    $queryResult = mysqli_query($con, "SELECT userStatus, doctorStatus FROM appointment WHERE doctorId = '$doctorId' AND appointmentDate = '$appointmentDate' AND appointmentTime = '$appointmentTime' ORDER BY id DESC");
    
    if ($queryResult) {
        if (mysqli_num_rows($queryResult) > 0) {
            $row = mysqli_fetch_row($queryResult);
            $userStatus = $row[0];
            $doctorStatus = $row[1];

			if(isset($userStatus) && isset($doctorStatus)){
				if ($userStatus && $doctorStatus) {
					return false; 
				}
			}
            
            
        }
    }
    
    return true; 
}





class DoctorVector
{
	public $specilization;
	public $hospital_name;
	public $doctorId;
	public $availableTimeSlots;

	public function __construct($specilization, $hospital_name, $doctorId, $availableTimeSlots)
	{
		$this->specilization = $specilization;
		$this->hospital_name = $hospital_name;
		$this->doctorId = $doctorId;
		$this->availableTimeSlots = $availableTimeSlots;
	}

	public function toArray()
	{
		return array(
			'specilization' => crc32($this->specilization),
			'hospital_name' => crc32($this->hospital_name),
			'doctorId' => $this->doctorId,
			'availableTimeSlots' => $this->availableTimeSlots,
		);
	}
}


// Vector representation of a user
class UserVector
{
	public $preferences = array();

	public function addPreference($specilization, $hospital_name, $doctorId, $availableTimeSlots)
	{
		$this->preferences[] = new DoctorVector($specilization, $hospital_name, $doctorId, $availableTimeSlots);
	}

	public function toArray()
	{
		$vectorArray = array();
		foreach ($this->preferences as $preference) {
			$vectorArray[] = $preference->toArray();
		}
		return $vectorArray;
	}
}


// Function to calculate cosine similarity between two vectors
function calculateCosineSimilarity($vector1, $vector2)
{
	// Ensure vectors are both arrays
	if (!is_array($vector1) || !is_array($vector2)) {
		return 0; // Return 0 for invalid input
	}

	$dotProduct = 0;
	$magnitude1 = 0;
	$magnitude2 = 0;

	foreach ($vector1 as $key => $value) {
		if (isset($vector2[$key])) {
			// Ensure values are numeric (e.g., time slots represented as integers)
			if (is_numeric($value) && is_numeric($vector2[$key])) {
				$dotProduct += $value * $vector2[$key];
				$magnitude1 += $value * $value;
				$magnitude2 += $vector2[$key] * $vector2[$key];
			}
		}
	}

	$magnitude1 = sqrt($magnitude1);
	$magnitude2 = sqrt($magnitude2);

	if ($magnitude1 == 0 || $magnitude2 == 0) {
		return 0; // Prevent division by zero
	}

	return $dotProduct / ($magnitude1 * $magnitude2);
}

function generateDoctorRecommendations($userPreference, $availableDoctors, $selectedDoctorId, $selectedDate, $con)
{
	$recommendations = array();

	foreach ($availableDoctors as $doctorVector) {
		if ($doctorVector->doctorId == $selectedDoctorId) {
			$doctorTimeSlots = array_diff($doctorVector->availableTimeSlots, getBookedTimeSlots($selectedDoctorId, $selectedDate, $con));

			// Calculate cosine similarity between user preference and doctor's available time slots
			$cosineSimilarity = calculateCosineSimilarity($userPreference, array_fill_keys($doctorTimeSlots, 1));
			$recommendations[] = array(
				'doctorVector' => $doctorVector,
				'cosineSimilarity' => $cosineSimilarity,
				'availableTimeSlots' => $doctorTimeSlots
			);
		}
	}

	// Sort recommendations by cosine similarity in descending order
	usort($recommendations, function ($a, $b) {
		return $b['cosineSimilarity'] <=> $a['cosineSimilarity'];
	});

	return $recommendations;
}

function getBookedTimeSlots($doctorId, $appointmentDate, $con)
{
	$bookedTimeSlots = array();

	$query = "SELECT appointmentTime FROM appointment WHERE doctorId = '$doctorId' AND appointmentDate = '$appointmentDate'";
	$result = mysqli_query($con, $query);

	if ($result && mysqli_num_rows($result) > 0) {
		while ($row = mysqli_fetch_assoc($result)) {
			$bookedTimeSlots[] = $row['appointmentTime'];
		}
	}

	return $bookedTimeSlots;
}



if (isset($_POST['submit'])) {
	$specilization = $_POST['Doctorspecialization'];
	$hospital_name = $_POST['hospital_name'];
	$doctorid = $_POST['doctor'];
	$userid = $_SESSION['id'];
	$fees = $_POST['fees'];
	$appdate = $_POST['appdate'];
	$time = $_POST['apptime'];
	$userstatus = 1;
	$docstatus = 1;
	$today = date("Y-m-d");
	$availableTimeSlots = array('7:00 AM', '7:30 AM', '8:00 AM', '8:30 AM', '9:00 AM', '9:30 AM', '10:00 AM');

	$userVector = new UserVector();
	$userVector->addPreference($specilization, $hospital_name, $doctorid, $availableTimeSlots);

	$availableDoctorsQuery = "SELECT id, doctorName, specilization, hospital_name FROM doctors";
	$availableDoctorsResult = mysqli_query($con, $availableDoctorsQuery);
	$availableDoctors = array();
	while ($row = mysqli_fetch_assoc($availableDoctorsResult)) {
		$availableTimeSlots = array('7:00 AM', '7:30 AM', '8:00 AM', '8:30 AM', '9:00 AM', '9:30 AM', '10:00 AM');
		$doctor = new DoctorVector($row['specilization'], $row['hospital_name'], $row['id'], $availableTimeSlots);
		$availableDoctors[] = $doctor;
	}
	$selectedTime = $_POST['apptime'];

	$doctorStatus = checkDoctorAvailability($doctorid, $appdate, $selectedTime);

	// After checking doctor availability, use cosine similarity to recommend time slots
	if ($appdate < $today) {
		echo "<script>alert('Invalid appointment date. Please select a date on or after today.');</script>";
	} elseif (!$doctorStatus) {
		echo "<script>alert('The selected time slot is not available. Here are some recommended time slots:');</script>";

		// Get booked time slots for the selected doctor and date
		$bookedTimeSlots = getBookedTimeSlots($doctorid, $appdate, $con);

		// Filter booked time slots from the available time slots
		$filteredRecommendedTimeSlots = array_diff($availableTimeSlots, $bookedTimeSlots);

		if (!empty($filteredRecommendedTimeSlots)) {
			$newtimeslot .= "<form method='post'>";
			$newtimeslot .= "<input type='hidden' value='" . $specilization . "' name='specilization'> ";
			$newtimeslot .= "<input type='hidden' value='" . $hospital_name . "' name='hospital_name'> ";
			$newtimeslot .= "<input type='hidden' value='" . $doctorid . "' name='doctor'> ";
			$newtimeslot .= "<input type='hidden' value='" . $userid . "' name='id'> ";
			$newtimeslot .= "<input type='hidden' value='" . $appdate . "' name='appdate'> ";
			$newtimeslot .= "<input type='hidden' value='" . $time . "' name='time'> ";
			$newtimeslot .= "<div class='form-group'>";
			$newtimeslot .= "<input type='hidden' value='" . $fees . "' name='fees'> ";
			$newtimeslot .= "<label for='RecommendedTimeSlots'>Recommended Time Slots:</label>";
			$newtimeslot .= "<div class='checkbox-group'>";
			foreach ($filteredRecommendedTimeSlots as $timeSlot) {
				$newtimeslot .= "<div class='checkbox'>";
				$newtimeslot .= "<label>";
				$newtimeslot .= "<input type='checkbox' name='recommendedTimeSlots[]' value='" . htmlentities($timeSlot) . "'>";
				$newtimeslot .= htmlentities($timeSlot);
				$newtimeslot .= "</label>";
				$newtimeslot .= "</div>";
			}
			$newtimeslot .= "</div>";
			$newtimeslot .= "</div>";
			$newtimeslot .= "<button type='submit' name='submitRecommendedTimeSlots' style='background-color: #4CAF50; color: white;'>Book Recommended Time </button>";
			$newtimeslot .= "</form>";
			$newtimeslot .= "<script> 
			window.onload = function() {
			document.getElementById('recommendModel').click();
			}
			</script>";
			// echo $newtimeslot;
		}
	} else {
		// Doctor is available, book appointment
		$query = "INSERT INTO appointment(doctorSpecialization, hospital_name, doctorId, userId, consultancyFees, appointmentDate, appointmentTime, userStatus, doctorStatus) VALUES ('$specilization', '$hospital_name', '$doctorid', '$userid', '$fees', '$appdate', '$time', '$userstatus', '$docstatus')";
		$query = mysqli_query($con, $query);
		if ($query) {
			echo "<script defer >alert('Your appointment successfully booked');</script>";
		}
	}
}

if (isset($_POST['submitRecommendedTimeSlots'])) {
	// Assuming the form provides necessary data
	$specilization = $_POST['specilization'];
	$hospital_name = $_POST['hospital_name'];
	$doctorid = $_POST['doctor'];
	$userid = $_SESSION['id'];
	$fees = $_POST['fees'];
	$appdate = $_POST['appdate'];
	$userstatus = 1; // Assuming a default value
	$docstatus = 1; // Assuming a default value

	if (!empty($_POST['recommendedTimeSlots'])) {
		foreach ($_POST['recommendedTimeSlots'] as $timeSlot) {
			// Book the appointment for each selected recommended time slot
			$query = "INSERT INTO appointment(doctorSpecialization, hospital_name, doctorId, userId, consultancyFees, appointmentDate, appointmentTime, userStatus, doctorStatus) 
                        VALUES ('$specilization', '$hospital_name', '$doctorid', '$userid', '$fees', '$appdate', '$timeSlot', '$userstatus', '$docstatus')";
			$result = mysqli_query($con, $query);
			if ($result) {
				echo "<script>alert('Your appointment for time slot $timeSlot successfully booked');</script>";
			} else {
				echo "<script>alert('Failed to book appointment for time slot $timeSlot');</script>";
			}
		}
	}
}




?>

<!DOCTYPE html>
<html lang="en">

<head>
	<title>User | Book Appointment</title>

	<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
	<link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
	<link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
	<link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
	<link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
	<link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
	<link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
	<link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
	<link rel="stylesheet" href="assets/css/styles.css">
	<link rel="stylesheet" href="assets/css/plugins.css">
	<link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
	<script>
		function getdoctor(val) {
			$.ajax({
				type: "POST",
				url: "get_doctor.php",
				data: 'specilizationid=' + val,
				success: function(data) {
					$("#doctor").html(data);
				}
			});
		}

		function getdoctorsFromSelection(val) {
			var sp = document.querySelector('[name="Doctorspecialization"]');
			var spval = sp.options[sp.selectedIndex].value;
			console.log(spval);
			$.ajax({
				type: "POST",
				url: "get_doctors.php",
				data: `hospital=${val}&specilization=${spval}`,
				success: function(data) {
					$('#doctor').html(data);
				}
			})
		}
	</script>


	<script>
		function getfee(val) {
			$.ajax({
				type: "POST",
				url: "get_doctor.php",
				data: 'doctor=' + val,
				success: function(data) {
					$("#fees").html(data);
				}
			});
		}
	</script>




</head>

<body>

	<div id="app">
		<?php include('include/sidebar.php'); ?>
		<div class="app-content">

			<?php include('include/header.php'); ?>

			<!-- end: TOP NAVBAR -->
			<div class="main-content">
				<div class="wrap-content container" id="container">
					<!-- start: PAGE TITLE -->
					<section id="page-title">
						<div class="row">
							<div class="col-sm-8">
								<h1 class="mainTitle">User | Book Appointment</h1>
							</div>
							<ol class="breadcrumb">
								<li>
									<span>User</span>
								</li>
								<li class="active">
									<span>Book Appointment</span>
								</li>
							</ol>
					</section>
					<!-- end: PAGE TITLE -->
					<!-- start: BASIC EXAMPLE -->
					<div class="container-fluid container-fullw bg-white">
						<div class="row">
							<div class="col-md-12">

								<div class="row margin-top-30">
									<div class="col-lg-8 col-md-12">
										<div class="panel panel-white">
											<div class="panel-heading">
												<h5 class="panel-title">Book Appointment</h5>
											</div>
											<div class="panel-body">
												<p style="color:red;">
													<?php echo htmlentities($_SESSION['msg1']); ?>
													<?php echo htmlentities($_SESSION['msg1'] = ""); ?>
												</p>
												<form role="form" name="book" method="post">



													<div class="form-group">
														<label for="DoctorSpecialization">
															Doctor Specialization
														</label>
														<select name="Doctorspecialization" class="form-control" required="required">
															<option value="" <?php if (isset($specilization) && $specilization == '') echo 'selected'; ?>>Select Specialization</option>
															<?php
															$ret = mysqli_query($con, "select * from doctorspecilization");
															while ($row = mysqli_fetch_array($ret)) {
																echo "<option value='" . htmlentities($row['specilization']) . "'";
																if (isset($specilization) && $specilization == $row['specilization']) echo 'selected';
																echo ">" . htmlentities($row['specilization']) . "</option>";
															}
															?>
														</select>
													</div>

													<div class="form-group">
														<label for="hospital_name">
															Hospital Name
														</label>
														<select name="hospital_name" class="form-control" required="true" onchange="getdoctorsFromSelection(this.value)">
															<option value="" <?php if (isset($hospital_name) && $hospital_name == '') echo 'selected'; ?>>Select Hospital</option>
															<?php
															$ret = mysqli_query($con, "select * from hospital");
															while ($row = mysqli_fetch_array($ret)) {
																echo "<option value='" . htmlentities($row['hospital_name']) . "'";
																if (isset($hospital_name) && $hospital_name == $row['hospital_name']) echo 'selected';
																echo ">" . htmlentities($row['hospital_name']) . "</option>";
															}
															?>
														</select>
													</div>


													<div class="form-group">
														<label for="doctor">
															Doctors
														</label>
														<select name="doctor" class="form-control" id="doctor" onChange="getfee(this.value);" required="required">
															<option value="" <?php if (isset($doctorid) && $doctorid == '') echo 'selected'; ?>>Select Doctor</option>
															<?php
															$ret = mysqli_query($con, "select * from doctors");
															while ($row = mysqli_fetch_array($ret)) {
																echo "<option value='" . htmlentities($row['id']) . "'";
																if (isset($doctorid) && $doctorid == $row['id']) echo 'selected';
																echo ">" . htmlentities($row['doctorName']) . "</option>";
															}
															?>
														</select>
													</div>





													<div class="form-group">
														<label for="consultancyfees">
															Consultancy Fees
														</label>
														<select name="fees" class="form-control" id="fees" readonly>
															<option value="#">--- Fees ---</option>
														</select>
													</div>

													<div class="form-group">
														<label for="AppointmentDate">
															Date
														</label>
														<input class="form-control datepicker" name="appdate" required="required" data-date-format="yyyy-mm-dd" value="<?php if (isset($appdate)){ echo htmlentities($appdate);} ?>">
													</div>

													<div class="form-group">
														<label for="Appointmenttime">Time</label>
														<select class="form-control" name="apptime" id="" required="required">
															<option value="" <?php if (isset($time) && $time == '') echo 'selected'; ?>>Select a time slot</option>
															<?php
															$ret = mysqli_query($con, "select * from doctorsTime");
															while ($row = mysqli_fetch_array($ret)) {
																echo "<option value='" . htmlentities($row['appointmentTime']) . "'";
																if (isset($time) && $time == $row['appointmentTime']) echo 'selected';
																echo ">" . htmlentities($row['appointmentTime']) . "</option>";
															}
															?>
														</select>
													</div>
													<script>
														var timeInput = document.getElementById('timepicker1');
														timeInput.addEventListener('change', handleTimeSelection);

														function handleTimeSelection() {
															var selectedTime = timeInput.value;
															// Do something with the selected time
															console.log('Selected time:', selectedTime);
														}
													</script>
													<?php
													echo $newtimeslot;
													?>


													<button type="submit" name="submit" class="btn btn-o btn-primary">
														Submit
													</button>
												</form>
											</div>
										</div>
									</div>


								</div>
							</div>

						</div>
					</div>


				</div>
			</div>
		</div>
		<!-- start: FOOTER -->
		<?php include('include/footer.php'); ?>
		<!-- end: FOOTER -->

		<!-- start: SETTINGS -->
		<?php include('include/setting.php'); ?>

		<!-- end: SETTINGS -->
		<!-- Button trigger modal -->
<button type="button" style="display: none;" id="recommendModel" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
  Launch demo modal
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Select Recommended Schedule</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <?php echo $newtimeslot; ?>
      </div>
      
    </div>
  </div>
</div>
	</div>
	<!-- start: MAIN JAVASCRIPTS -->
	<script src="vendor/jquery/jquery.min.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
	<script src="vendor/modernizr/modernizr.js"></script>
	<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
	<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
	<script src="vendor/switchery/switchery.min.js"></script>
	<!-- end: MAIN JAVASCRIPTS -->
	<!-- start: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
	<script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
	<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
	<script src="vendor/autosize/autosize.min.js"></script>
	<script src="vendor/selectFx/classie.js"></script>
	<script src="vendor/selectFx/selectFx.js"></script>
	<script src="vendor/select2/select2.min.js"></script>
	<script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
	<script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
	<!-- end: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
	<!-- start: CLIP-TWO JAVASCRIPTS -->
	<script src="assets/js/main.js"></script>
	<!-- start: JavaScript Event Handlers for this page -->
	<script src="assets/js/form-elements.js"></script>
	<script>
		jQuery(document).ready(function() {
			Main.init();
			FormElements.init();
		});

		$('.datepicker').datepicker({
			format: 'yyyy-mm-dd',
			startDate: '-3d'
		});
	</script>
	<script type="text/javascript">
		$('#timepicker1').timepicker();
	</script>
	<!-- end: JavaScript Event Handlers for this page -->
	<!-- end: CLIP-TWO JAVASCRIPTS -->

	<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.0/jquery.min.js"></script>

</body>

</html>