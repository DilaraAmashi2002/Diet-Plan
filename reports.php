<?php
// Error reporting
error_reporting(0);

// Include database connection
include 'includes/connection.php';

// Check if the user is logged in
session_start();
// Check if the user is logged in and the user ID is set in the session
if (!isset($_SESSION['userid'])) {
    // Redirect the user to the sign-in page if not logged in
    header("Location: signin.php");
    exit();
}

// Fetch health plans for the current user
$user_id = $_SESSION['userid'];
$sql = "SELECT healthplan.*, user.First_name AS user_first_name, user.Last_name AS user_last_name, employee.first_name AS emp_first_name, employee.last_name AS emp_last_name
FROM healthplan 
INNER JOIN user ON healthplan.User_ID = user.User_ID 
INNER JOIN employee ON healthplan.emp_id = employee.emp_id 
WHERE healthplan.User_ID = 
$user_id";
$result = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reports - Nutrinet Health Checkup Center</title>
    <link rel="stylesheet" type="text/css" href="css/report_faq_style.css">
    <link rel="stylesheet" type="text/css" href="content/css/header_footer_style.css">
    <link rel="stylesheet" type="text/css" href="content/css/login_style.css"> 
    <script src="content/js/script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>
<header class="header">
    <div class="brand">
        <img src="content/images/logo icon.png" alt="logo" class="brand-logo">
    </div>
    <nav class="navbar" id="navMenu">
        <button class="nav-toggle" onclick="myFunction()">
            <i class="fa fa-bars"></i>
        </button>
        <div class="nav-content">
        <a href="index.php" class="nav-item active">Home</a>
				<a href="about.html" class="nav-item">About</a>
				<a href="services.html" class="nav-item">Services</a>
				<a href="packages.html" class="nav-item">Packages</a>
				<a href="profile.php" class="nav-item">User Profile</a>
				<a href="faq.php" class="nav-item">FAQ</a>
				<a href="signin.php" class="nav-item nav-button">Sign-in &nbsp<i class="fa fa-sign-in"></i></a>
				<a href="registration.php" class="nav-item nav-button">Sign-up &nbsp<i class="fa fa-user-plus"></i></a>
		</div>
    </nav>
</header>
<main>
    <div class="overlay">
    <section class="health-plan-form">
    <?php
    // Check if there are any health plans for the user
    if (mysqli_num_rows($result) > 0) {
        // Start the table container
        echo "<div class='table-container'>";
        // Table heading
        echo "<h2>Health Plans</h2>";
        // Start the table
        echo "<table class='table'>";
        // Table header
        echo "<thead><tr><th>Health Plan</th><th>Plan ID</th></tr></thead>";
        // Table body
        echo "<tbody>";
        // Loop through each health plan and display the data in table rows
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>Health Plan Report</td>";
            // Wrap the plan ID inside an anchor tag with a class and text "View Report"
            echo "<td><a href='#' class='plan-id' data-plan-id='" . $row['plan_id'] . "'>View Report</a></td>";
            echo "</tr>";
        }
        echo "</tbody>";
        // End the table
        echo "</table>";
        // End the table container
        echo "</div>";
    } else {
        // If no health plans found, display a message
        echo "<p>No health plans found.</p>";
    }
?>

        </section>
</main>
<!-- Modal for displaying additional details -->
<div id="healthPlanModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <div id="planDetails"></div>
    </div>
</div>
<footer>
		<div class="container">
			<div class="left-content">
				<a href="#"><img src="content/images/logo.png" alt="logo"></a>
				<p>Nutrinet is a comprehensive online wellness hub committed to empowering individuals to enhance their health and well-being through personalized diet plans and proactive health monitoring.</p>
			</div>
			<div class="center-content">
				<h3>Quick Links</h3>
				<ul>
                    <li><a href="index.php">Home</a></li>
					<li><a href="about.html">About Us</a></li>
					<li><a href="services.html">Services</a></li>
					<li><a href="packages.html">Packages</a></li>
					<li><a href="profile.php">User Profile</a></li>
					<li><a href="faq.php">FAQ</a></li>
					<li><a href="signin.php">Sign-in &nbsp;<i class="fa fa-sign-in"></i></a></li>
					<li><a href="registration.php">Sign-up &nbsp;<i class="fa fa-user-plus"></i></a></li>
				</ul>
			</div>
			<div class="right-content">
				<h3>Follow us on</h3>
				<ul class="social-icons">
					<li><i class="fa fa-facebook"> Facebook</i></li>
					<li><i class="fa fa-twitter"></i> Twitter</li>
					<li><i class="fa fa-instagram"></i> Instagram</li>
					<li><i class="fa fa-linkedin"></i> Linkedin</li>
					<li><i class="fa fa-youtube"> Youtube</i></li>
				</ul>
			</div>
		</div>
		<div class="copyright">
			Nutrinet Health Checkup Center&copy;2024 All rights reserved | Design by Kavindu Vijayarathne</a>
		</div>
	</footer>
    <script>
    // Get the modal
    var modal = document.getElementById("healthPlanModal");

    // Get all plan IDs
    var planIds = document.querySelectorAll(".plan-id");

    // Loop through each plan ID and attach a click event listener
    planIds.forEach(function(planId) {
        planId.addEventListener("click", function() {
            // Fetch additional details using AJAX
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    if (xhr.status === 200) {
                        // Populate the modal with the fetched details
                        document.getElementById("planDetails").innerHTML = xhr.responseText;
                        modal.style.display = "block"; // Display the modal
                    } else {
                        console.error("Error fetching plan details: " + xhr.status);
                    }
                }
            };
            // Access the plan ID using the data attribute
            xhr.open("GET", "get_plan_details.php?plan_id=" + this.getAttribute('data-plan-id'), true);
            xhr.send();
        });
    });

    // Close the modal when the close button is clicked
    modal.querySelector(".close").addEventListener("click", function() {
        modal.style.display = "none";
    });

    // Close the modal when the user clicks outside of it
    window.addEventListener("click", function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    });
</script>

</body>
</html>
