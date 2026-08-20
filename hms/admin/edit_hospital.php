<?php
session_start();
error_reporting(0);
include('include/config.php');
if (strlen($_SESSION['id'] == 0)) {
	header('location:logout.php');
} else {

	$hospital_id = intval($_GET['id']);
	if (isset($_POST['submit'])) {
		$hospital_name = $_POST['hospital_name'];
		$hospital_address = $_POST['hospital_address'];
		$target_path = '../../uploaded_image';
		$fileName = basename($_FILES['hospital_image']['name']);

		$sql = mysqli_query($con, "Update hospital set hospital_name='$hospital_name',hospital_address='$hospital_address',hospital_image='$fileName' where hospital_id='$hospital_id'");
		if ($sql) {
			if (move_uploaded_file($_FILES['hospital_image']['tmp_name'], $target_path . '/' . $fileName)) {
				
				echo "<script>alert('Hospital details updated successfully.');</script>";
			echo "<script>window.location.href ='manage_hospital.php'</script>";
			} else {
				$msg = "Error moving uploaded file.";
			}
		} else {
			$msg = "Database update error: " . mysqli_error($con);
		}
		}
	?>
	<!DOCTYPE html>
	<html lang="en">

	<head>
		<title>Admin | Edit Hospital Detail</title>

		<link
			href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic"
			rel="stylesheet" type="text/css" />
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
									<h1 class="mainTitle">Admin | Edit Hospital Detail</h1>
								</div>
								<ol class="breadcrumb">
									<li>
										<span>Admin</span>
									</li>
									<li class="active">
										<span>Edit Hospital</span>
									</li>
								</ol>
							</div>
						</section>
						<!-- end: PAGE TITLE -->
						<!-- start: BASIC EXAMPLE -->
						<div class="container-fluid container-fullw bg-white">
							<div class="row">
								<div class="col-md-12">
									<h5 style="color: green; font-size:18px; ">
										<?php if ($msg) {
											echo htmlentities($msg);
										} ?>
									</h5>
									<div class="row margin-top-30">
										<div class="col-lg-8 col-md-12">
											<div class="panel panel-white">
												<div class="panel-heading">
													<h5 class="panel-title">Edit Hospital info</h5>
												</div>
												<div class="panel-body">

													<?php
													$hospital_id = $_GET['id'];
													$select = mysqli_query($con, "SELECT * FROM hospital WHERE hospital_id='{$hospital_id}'");
													$row = mysqli_fetch_assoc($select);

													?>

													<form role="form" name="addhospital" method="post"
														onSubmit="return valid();" enctype="multipart/form-data">


														<div class="form-group">
															<label for="hospital_name">
																Hospital Name
															</label>
															<input type="text" name="hospital_name" class="form-control"
																value="<?php echo htmlentities($row['hospital_name']); ?>">
														</div>


														<div class="form-group">
															<label for="hospital_address">
																Hospital Address
															</label>
															<input name="hospital_address" class="form-control"
																value="<?php echo htmlentities($row['hospital_address']); ?>">
														</div>
														<div class="form-group">
															<label for="hospital_image">
																Hospital Image
															</label>
															<input type="file" name="hospital_image" class="form-control"
																value="<?php echo htmlentities($row['hospital_image']); ?>">
														</div>




														<button type="submit" name="submit" id="submit"
															class="btn btn-o btn-primary">
															Update
														</button>
													</form>
												</div>
											</div>
										</div>

									</div>
								</div>
								<div class="col-lg-12 col-md-12">
									<div class="panel panel-white">


									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- end: BASIC EXAMPLE -->






				<!-- end: SELECT BOXES -->

			</div>
		</div>
		</div>
		<!-- start: FOOTER -->
		<?php include('include/footer.php'); ?>
		<!-- end: FOOTER -->

		<!-- start: SETTINGS -->
		<?php include('include/setting.php'); ?>

		<!-- end: SETTINGS -->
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
			jQuery(document).ready(function () {
				Main.init();
				FormElements.init();
			});
		</script>
		<!-- end: JavaScript Event Handlers for this page -->
		<!-- end: CLIP-TWO JAVASCRIPTS -->
	</body>

	</html>
<?php } ?>