<?php
session_start(); // Start the session to access session variables

// Check if the user is logged in and the user ID is set in the session
if (!isset($_SESSION['userid'])) {
    // Redirect the user to the sign-in page if not logged in
    header("Location: signin.php");
    exit();
}

// Establish connection to your database
$servername = "localhost";
$username = "root";
$password = ""; // No password for root
$dbname = "dietplan_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user details from the database
$sql = "SELECT First_name, Last_name, Email, Contact_no, Gender FROM user WHERE User_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['userid']);
$stmt->execute();
$stmt->store_result();

// Bind result variables
$stmt->bind_result($first_name, $last_name, $email, $contact_no, $gender);

// Fetch user details
$stmt->fetch();

$stmt->close();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>User Profile - Nutrinet Health Checkup Center</title>
        <link rel="stylesheet" type="text/css" href="css/header.css">
        <link rel="stylesheet" type="text/css" href="css/account.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
        <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
        </head>
        <body>
        <header class="header">
            <div class="brand">
                <img src="images/logo icon.png" alt="logo" class="brand-logo">
            </div>
            <nav class="navbar" id="navMenu">
                <button class="nav-toggle" onclick="myFunction()">
                    <i class="fa fa-bars"></i>
                </button>

                <!--header-->
                <div class="nav-content">
                <a href="index.php" class="nav-item">Home</a>
				<a href="about.html" class="nav-item">About</a>
				<a href="services.html" class="nav-item">Services</a>
				<a href="packages.html" class="nav-item">Packages</a>
				<a href="profile.php" class="nav-item active">User Profile</a>
				<a href="faq.php" class="nav-item">FAQ</a>
				<a href="signin.php" class="nav-item nav-button">Sign-in &nbsp<i class="fa fa-sign-in"></i></a>
				<a href="registration.php" class="nav-item nav-button">Sign-up &nbsp<i class="fa fa-user-plus"></i></a>
                </div>
            </nav>
        </header>


    <!--body content-->
    <div>
        <div class="heading-1">
            <h1>Your Profile</h1>
        </div>


        <div class="container">
            <!-- Profile Section -->
            <div class="profile-section">
                <div class="profile-details">
                    <div class="profile-photo">
                        <img src="content/images/user.png" alt="Profile Photo">
                    </div>
                    <div class="edit-profile">
                    <a href="reports.php"><button><i class="fa fa-file-text"></i> Health Plan Reports</button></a>

                    </div>
                    <div class="edit-profile">
                    <a href="edit_profile.php"><button><i class="fa fa-edit"></i> Edit</button></a>
                    </div>

                    <div class="edit-profile">
                    <a href="delete_profile.php" onclick="return confirm('Are you sure you want to delete your account?')"><button><i class="fa fa-trash-o"></i> Delete Account</button></a>

                    </div>

                    <div class="edit-profile">
                    <a href="logout.php"><button><i class="fa fa-sign-out"></i> Logout</button></a>

                    </div>

                </div>
            </div>

            <!-- Info Section -->
            <div class="info-section">
                <div class="user-info">
                    <div class="info-item">
                        First Name: <?php echo $first_name; ?>
                    </div>
                    <div class="info-item">
                        Last Name: <?php echo $last_name; ?>
                    </div>
                    <div class="info-item">
                        Email: <?php echo $email; ?>
                    </div>
                    <div class="info-item">
                        Contact Number: <?php echo $contact_no; ?>
                    </div>
                    <div class="info-item">
                        Gender: <?php echo $gender; ?>
                    </div>
                <div class="info-item">
                    <button onclick="location.href='add_feedback.php'" class="form-button">Add Feedback</button>
                </div>
                
                </div>

            </div>
        </div>
    </div>

<!--footer-->
<footer>
            <div class="container">
                <div class="left-content">
                    <a href="#"><img src="images/logo.png" alt="logo"></a>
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
                Nutrinet Health Checkup Center&copy;2024 All rights reserved | Designed by Minduli Nureka</a>
            </div>
        </footer>
        
      </body>
      
    </body>
</html>