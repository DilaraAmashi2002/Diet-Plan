<?php
session_start();
include '../includes/connection.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if email exists in the database
    $stmt = $db->prepare("SELECT emp_id, username, password FROM employee WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Email exists, verify password
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Password is correct, set emp_id and username as session variables
            $_SESSION['emp_id'] = $row['emp_id'];
            $_SESSION['username'] = $row['username'];
            // Redirect to a page after successful signin
            header("Location: health_plan_reports.php");
            exit();
        } else {
            // Incorrect password
            header("Location: signin.php?error=invalidpassword");
            exit();
        }
    } else {
        // Email does not exist
        header("Location: signin.php?error=invalidemail");
        exit();
    }

    // Close statement and connection
    $stmt->close();
    $db->close();
}
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Employee Sign in - Nutrinet Health Checkup Center</title>

	<link rel="stylesheet" type="text/css" href="../content/css/login_style.css">
	<link rel="stylesheet" type="text/css" href="../content/css/header_footer_style.css">
	<script src="../content/js/script.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>
	<header class="header">
		<div class="brand">
			<img src="../content/images/logo icon.png" alt="logo" class="brand-logo">
		</div>
		<nav class="navbar" id="navMenu">
			<button class="nav-toggle" onclick="myFunction()">
				<i class="fa fa-bars"></i>
			</button>
			<div class="nav-content">
			    <a href="../index.php" class="nav-item active">Home</a>
				<a href="../about.html" class="nav-item">About</a>
				<a href="../services.html" class="nav-item">Services</a>
				<a href="../packages.html" class="nav-item">Packages</a>
				<a href="../profile.php" class="nav-item">User Profile</a>
				<a href="../faq.php" class="nav-item">FAQ</a>
				<a href="../signin.php" class="nav-item nav-button">Sign-in &nbsp<i class="fa fa-sign-in"></i></a>
				<a href="../registration.php" class="nav-item nav-button">Sign-up &nbsp<i class="fa fa-user-plus"></i></a>
			</div>
		</nav>
	</header>
    <main>
		<div class="overlay">
			<section class="signin-form">
				<div class="form-container">
					<h2>Login to your Employee account</h2>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">   
						<div class="form-group">
							<i class="fa fa-user"></i>
							<label for="email">E-mail</label><br>
							<input type="text" class="form-item" id="email" name="email" placeholder="Email" >
						</div>
						<div class="form-group">
							<i class="fa fa-key"></i>
							<label for="password">Password:</label><br>
							<input type="password" class="form-item" id="password" name="password" placeholder="Password" >
							<a href="forgotpw.php" class="pw-forgot">Forgot Password?</a>
						</div>
						
						<div class="form-group">
							<input type="submit" class="form-submit-btn" name="submit" value="Submit">
						</div>
						<?php if (isset($_GET['error'])) {
                        if ($_GET['error'] == 'emptycredentials') {
                            echo '<div class="error"> Fill the all fields!! </div>';
                        }else if ($_GET['error'] == 'stmtfailed') {
                            echo '<div class="error"> Database Connection Lost. Try again later </div>';
                        }else if ($_GET['error'] == 'invalidusername') {
                            echo '<div class="error"> Invalid username, Please enter valid username</div>';
                        }else if ($_GET['error'] == 'invalidpassword') {
                            echo '<div class="error"> Invalid Password, Please enter correct password</div>';
                        }
                    } ?>
					</form>
					<hr>
				</div>
        	</section>
		</div>
    </main>
    <footer>
		<div class="container">
			<div class="left-content">
				<a href="#"><img src="../content/images/logo.png" alt="logo"></a>
				<p>Nutrinet is a comprehensive online wellness hub committed to empowering individuals to enhance their health and well-being through personalized diet plans and proactive health monitoring.</p>
			</div>
			<div class="center-content">
				<h3>Quick Links</h3>
				<ul>
				<li><a href="index.php">Home</a></li>
					<li><a href="../about.html">About Us</a></li>
					<li><a href="../services.html">Services</a></li>
					<li><a href="../packages.html">Packages</a></li>
					<li><a href="../profile.php">User Profile</a></li>
					<li><a href="../faq.php">FAQ</a></li>
					<li><a href="../signin.php">Sign-in &nbsp;<i class="fa fa-sign-in"></i></a></li>
					<li><a href="../registration.php">Sign-up &nbsp;<i class="fa fa-user-plus"></i></a></li>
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
			Nutrinet Health Checkup Center&copy;2024 All rights reserved | Design by Dilara Waidyarathne</a>
		</div>
	</footer>
    </body>
    </html>