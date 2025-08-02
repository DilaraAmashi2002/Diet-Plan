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

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if all required fields are filled
    if (isset($_POST['first_name']) && isset($_POST['last_name']) && isset($_POST['email']) && isset($_POST['contact_no']) && isset($_POST['gender'])) {
        // Update user information in the database
        $update_sql = "UPDATE user SET First_name=?, Last_name=?, Email=?, Contact_no=?, Gender=? WHERE User_ID=?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("sssssi", $_POST['first_name'], $_POST['last_name'], $_POST['email'], $_POST['contact_no'], $_POST['gender'], $_SESSION['userid']);

        // Execute the update statement
        if ($update_stmt->execute()) {
            // Redirect the user back to the profile page after successful update
            header("Location: profile.php");
            exit();
        } else {
            echo "Error updating record: " . $conn->error;
        }

        $update_stmt->close();
    } else {
        // Redirect the user back to the edit profile page if any required field is missing
        header("Location: edit_profile.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile - Nutrinet Health Checkup Center</title>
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
				<a href="profile.php" class="nav-item">User Profile</a>
				<a href="faq.php" class="nav-item">FAQ</a>
				<a href="signin.php" class="nav-item nav-button">Sign-in &nbsp<i class="fa fa-sign-in"></i></a>
				<a href="registration.php" class="nav-item nav-button">Sign-up &nbsp<i class="fa fa-user-plus"></i></a>
        </div>
    </nav>
</header>

<!--body content-->
<div>
    <div class="heading-1">
        <h1>Edit Your Profile</h1>
    </div>

    <div class="container">
        <!-- Profile Section -->
        <div class="profile-section">
            <div class="edit-profile">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="info-item">
                        <label for="first_name">First Name:</label>
                        <input type="text" id="first_name" name="first_name" value="<?php echo $first_name; ?>">
                    </div>
                    <div class="info-item">
                        <label for="last_name">Last Name:</label>
                        <input type="text" id="last_name" name="last_name" value="<?php echo $last_name; ?>">
                    </div>
                    <div class="info-item">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" value="<?php echo $email; ?>">
                    </div>
                    <div class="info-item">
                        <label for="contact_no">Contact Number:</label>
                        <input type="text" id="contact_no" name="contact_no" value="<?php echo $contact_no; ?>">
                    </div>
                    <div class="info-item">
                    <label for="gender">Gender:</label>
                    <select id="gender" name="gender">
                        <option value="Male" <?php if($gender === 'Male') echo 'selected'; ?>>Male</option>
                        <option value="Female" <?php if($gender === 'Female') echo 'selected'; ?>>Female</option>
                        <option value="Other" <?php if($gender === 'Other') echo 'selected'; ?>>Other</option>
                    </select>
                </div>

                    <button type="submit">Update Profile</button>
                </form>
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
        Nutrinet Health Checkup Center&copy;2024 All rights reserved | Designed by Methmi Pathirana</a>
    </div>
</footer>

</body>
</html>
