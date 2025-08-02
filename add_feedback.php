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

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if all required fields are filled
    if (isset($_POST['rating']) && isset($_POST['description'])) {
        // Prepare SQL statement to insert feedback into the database
        $insert_sql = "INSERT INTO feedback (user_id, rating, description, date) VALUES (?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);

        // Bind parameters and execute the statement
        $insert_stmt->bind_param("iiss", $_SESSION['userid'], $_POST['rating'], $_POST['description'], date("Y-m-d"));
        if ($insert_stmt->execute()) {
            // Display a success message using JavaScript alert
            echo "<script>alert('Feedback submitted successfully!');</script>";
            // Redirect the user to the profile page
            header("Location: profile.php");
            exit();
        } else {
            // Handle error if the insertion fails
            echo "Error: " . $insert_stmt->error;
        }
        // Close the prepared statement
        $insert_stmt->close();
    } else {
        // Redirect the user back to the feedback page if any required field is missing
        header("Location: add_feedback.php");
        exit();
    }
}

// Close the database connection
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Feedback - Nutrinet Health Checkup Center</title>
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
    <!-- Add Feedback Section -->
    <div class="feedback-section">
                <h2>Add Feedback</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="feedback-form">
                    <div class="info-item">
                        <label for="rating">Rating:</label>
                        <select id="rating" name="rating">
                            <option value="5">5 - Excellent</option>
                            <option value="4">4 - Very Good</option>
                            <option value="3">3 - Good</option>
                            <option value="2">2 - Fair</option>
                            <option value="1">1 - Poor</option>
                        </select>
                    </div>
                    <div class="info-item">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="1"></textarea>
                    </div>
                    <button type="submit">Submit Feedback</button>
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
