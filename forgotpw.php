<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Forgot Password - Nutrinet Health Checkup Center</title>

	<link rel="stylesheet" type="text/css" href="content/css/login_style.css">
	<link rel="stylesheet" type="text/css" href="content/css/header_footer_style.css">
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
			<a href="about.html" class="nav-item">About</a>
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
		<div class="overlay">
			<section class="signin-form">
				<div class="form-container">
					<h2>Forgot Password</h2>
					<form action="#" method="post">   
						<div class="form-group">
							<i class="fa fa-user"></i>
							<label for="email">E-mail</label><br>
							<input type="email" class="form-item" id="email" name="email" placeholder="Email" required>
						</div>
                        <div class="form-group">
							<i class="fa fa-key"></i>
							<label for="newpassword">New Password</label><br>
							<input type="password" class="form-item" id="newpassword" name="newpassword" placeholder="New Password" required>
						</div>
                        <div class="form-group">
							<i class="fa fa-key"></i>
							<label for="repassword">Re enter Password</label><br>
							<input type="password" class="form-item" id="repassword" name="repassword" placeholder="Re-enter Password" required>
						</div>
											
						<div class="form-group">
							<input type="submit" name = "submit" class="form-submit-btn" value="Continue">
						</div>
						</form>
						<?php 
							

    $con = new mysqli("localhost","root","","dietplan_db");

    if($con->connect_error)
    {
        die("Connection failed".$con->connect_error );
    }

        if(isset($_POST['submit']))
        {
            
            $email = $_POST["email"];
            $npassword = $_POST["newpassword"];
			$rpassword = $_POST["repassword"];

{
            $sql = "UPDATE user set Password = '$npassword' WHERE Email = '$email';";
            
}
            if($con->query($sql))
            {
                echo '<script>alert("Updated successfully!"); window.location = "questionnaire.html";</script>';
            }
            else
            {
                echo '<script>alert("Error! Not Updated."); </script>';
            }

			$con->close();
        
        }
						?>
					
					
				</div>
        	</section>
		</div>
    </main>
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
			Nutrinet Health Checkup Center&copy;2024 All rights reserved | Design by Dilara Waidyarathne</a>
		</div>
	</footer>
    </body>
    </html>