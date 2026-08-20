<?php
session_start();

include('include/config.php');
include('include/checklogin.php');
check_login();


if (!isset($_SESSION['notifications'])) {
    $_SESSION['notifications'] = array();
}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>User  | Dashboard</title>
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
		<style>
        body {
            background-color: #2F7AAB; 
        }
    </style>
		
		<script>
        // Function to fetch and display notifications
        function fetchNotifications() {
            // Fetch notifications stored in the PHP session
            let notifications = <?php echo json_encode($_SESSION['notifications']); ?>;

            // Ensure notifications is an array and not empty
            if (Array.isArray(notifications) && notifications.length > 0) {
                // Loop through the notifications and display them
                notifications.forEach(function(notification) {
                    alert(notification); // You can display notifications in a different way (e.g., a modal, a notification bar, etc.)
                });
            }
        }

        // Call the function to fetch and display notifications when the page loads
        $(document).ready(function() {
            fetchNotifications();
        });
</script>

	
<script>
    // Function to update the notification count
    function updateNotificationCount(count) {
        const notificationCount = document.getElementById('notificationCount');
        notificationCount.innerText = count;
    }

    // Call the function to update the notification count when the page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Fetch the notification count from your backend (replace with actual count)
        const notificationCount = <?php echo count($_SESSION['notifications']); ?>;
        updateNotificationCount(notificationCount);
    });
</script>
<script>
    // Function to display notifications
    function displayNotifications() {
        const notificationArea = document.getElementById('notificationArea');
        const notificationCount = document.getElementById('notificationCount');
        
        // Fetch notifications stored in the PHP session
        let notifications = <?php echo json_encode($_SESSION['notifications']); ?>;

        // Ensure notifications is an array and not empty
        if (Array.isArray(notifications) && notifications.length > 0) {
            // Loop through the notifications and display them
            notificationArea.innerHTML = '';  // Clear existing notifications
            notifications.forEach(function(notification) {
                notificationArea.innerHTML += '<div>' + notification + '</div>';
            });
        } else {
            notificationArea.innerHTML = 'No new notifications.';
        }

        // Reset the notification count and update the notifications array
        notificationCount.innerText = '0';
        <?php $_SESSION['notifications'] = array(); ?>;
    }
</script>


	</head>
	<body>
		<div id="app">		
<?php include('include/sidebar.php');?>
			<div class="app-content">
				
						<?php include('include/header.php');?>
						
				<!-- end: TOP NAVBAR -->
				<div class="main-content" >
					<div class="wrap-content container" id="container">
						<!-- start: PAGE TITLE -->
						<section id="page-title">
							<div class="row">
								<div class="col-sm-8">
									<h1 class="mainTitle">User | Dashboard</h1>
																	</div>
								<ol class="breadcrumb">
									<li>
										<span>User</span>
									</li>
									<li class="active">
										<span>Notification</span>
									</li>
								</ol>
							</div>
                        </section>
					</div>
				</div>
				<div id="notificationArea"></div>
					</div>
				</div>
			</div>
			<!-- start: FOOTER -->
	<?php include('include/footer.php');?>
			<!-- end: FOOTER -->
		
			<!-- start: SETTINGS -->
	<?php include('include/setting.php');?>
			<>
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
			jQuery(document).ready(function() {
				Main.init();
				FormElements.init();
			});
		</script>
		<!-- end: JavaScript Event Handlers for this page -->
		<!-- end: CLIP-TWO JAVASCRIPTS -->
	</body>
</html>
