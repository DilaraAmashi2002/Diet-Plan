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
    // Retrieve form data
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';
    $country = $_POST['country'] ?? '';
    $zip_code = $_POST['zip_code'] ?? '';
    $card_number = $_POST['card_number'] ?? '';
    $expiration_date = $_POST['expiration_date'] ?? '';
    $cvv = $_POST['cvv'] ?? '';
    $package_id = $_POST['package'] ?? '';

    // Insert payment details into the database
    $sql = "INSERT INTO payments (User_ID, full_name, email, address, country, zip_code, card_number, expiration_date, cvv, package_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssssssi", $_SESSION['userid'], $fullname, $email, $address, $country, $zip_code, $card_number, $expiration_date, $cvv, $package_id);

    if ($stmt->execute()) {
        // Payment successful
        echo '<script>alert("Payment successful!");</script>';
        echo '<script>window.location.href = "profile.php";</script>';
        exit();
    } else {
        // Payment failed
        echo '<script>alert("Payment failed. Please try again.");</script>';
    }
    

    $stmt->close();
}

?>


<!DOCTYPE html>
<html>
    <head>
        <title>Payment</title>
        <link rel="stylesheet" type="text/css" href="css/header.css">
        <link rel="stylesheet" type="text/css" href="css/payment_style.css">
       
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
      <main>
      <div class="payment-container">
      <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <div class="raw">
        <div class="col">
            <h3 class="title">Billing Address</h3>
            <div class="inputBox">
                <span>Full Name</span>
                <input type="text" name="fullname" placeholder="John Doe">
            </div>
            <div class="inputBox">
                <span>Email</span>
                <input type="text" name="email" placeholder="Johndoe@example.com">
            </div>
            <div class="inputBox">
                <span>Address</span>
                <input type="text" name="address" placeholder="House no - street - location">
            </div>
            <div class="inputBox">
                <span>Country</span>
                <input type="text" name="country" placeholder="Sri Lanka">
            </div>
            <div class="inputBox">
                <span>Zip Code</span>
                <input type="text" name="zip_code" placeholder="91100">
            </div>
        </div>

        <div class="col">
            <h3 class="title">Payment</h3>
            <div class="inputBox">
                <span>Card Accepted</span>
                <img src="content/images/card_img.png">
            </div>
            <div class="inputBox">
                <span>Card Number</span>
                <input type="text" name="card_number" maxlength="19" placeholder="0000-0000-0000-0000">
            </div>
            <div class="inputBox">
                <label for="expDate">Expiration Date:</label>
                <input type="text" id="expDate" name="expiration_date" maxlength="5" pattern="\d{2}/\d{2}" placeholder="MM/YY" required>
            </div>
            <div class="inputBox">
                <span>CVV</span>
                <input type="text" name="cvv" placeholder="911">
            </div>
        </div>
        <div class="col">
            <h3 class="title">Select Package</h3>
            <div class="inputBox">
                <span>Package</span>
                <select name="package" required>
                    <option value="">Select a Package</option>
                    <?php
                    // Fetch package options from the database
                    $sql = "SELECT package_id, package_name, package_price FROM package";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $package_id = $row['package_id'];
                            $package_name = $row['package_name'];
                            $package_price = $row['package_price'];
                            echo "<option value='$package_id'>$package_name - $package_price</option>";
                        }
                    }
                    ?>
                </select>
            </div>
        </div>
    </div>
    <input type="submit" value="Proceed to checkup" class="submit-btn">  
</form>

        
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