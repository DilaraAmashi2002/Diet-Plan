<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Registration - Nutrinet Health Checkup Center</title>

	<link rel="stylesheet" type="text/css" href="css/header.css">
  <link rel="stylesheet" type="text/css" href="css/register.css">
  <script src="js/register.js"></script>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	<link rel="stylesheet" type="text/css" href=""D:\SLIIT\Second sem\IWT\Assignment\Website\css\header_footer_style.css"">
	<script src="content/js/script.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
	<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>

<?php 

$con = new mysqli("localhost","root","","dietplan_db");

if($con->connect_error)
{
    die("Connection failed".$con->connect_error );
}

if(isset($_POST['submit'])){
    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];
    $email = $_POST["email"];
    $contact = $_POST["contact"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];
	  $gender = $_POST["gender"];

    $sql = "INSERT INTO user (First_name, Last_name, Email, Contact_no, Username, Password, confirm_password, Gender) VALUES ('$firstname', '$lastname', '$email', '$contact', '$username', '$password', '$confirmPassword', '$gender');";

    if ($con->query($sql))
    {
        echo "<script>alert('Updated Successfully'); window.location = 'signin.php';</script>";
    }
    else
    {
        echo "<script>alert('Error');".$con_error;
    }

    $con->close();
}

?>


  <header class="header">
		<div class="brand">
			<img src="images/logo icon.png" alt="logo" class="brand-logo">
		</div>
		<nav class="navbar" id="navMenu">
			<button class="nav-toggle" onclick="myFunction()">
				<i class="fa fa-bars"></i>
			</button>
			<div class="nav-content">
      <a href="index.php" class="nav-item">Home</a>
      <a href="index.php" class="nav-item">Home</a>
				<a href="about.html" class="nav-item">About</a>
				<a href="services.html" class="nav-item">Services</a>
				<a href="packages.html" class="nav-item">Packages</a>
				<a href="profile.php" class="nav-item">User Profile</a>
				<a href="faq.php" class="nav-item">FAQ</a>
				<a href="signin.php" class="nav-item nav-button">Sign-in &nbsp<i class="fa fa-sign-in"></i></a>
				<a href="registration.php" class="nav-item nav-button active">Sign-up &nbsp<i class="fa fa-user-plus"></i></a>
			</div>
		</nav>
	</header>
  <main>
  
  
  
    <div class="contain">

    <form action="#" method="post" class= "reg-form">
      <h2>Sign up</h2>

      <div class="content">
        <div class="input-box">
          <label for="name">First Name</label>
          <input type="text" id="firstname" name = "firstname" placeholder="John" required>
          
        </div>
          
        <div class="input-box">
          <label for="name">Last Name</label>
          <input type="text" id="lastname"  name = "lastname" placeholder="Clarke" required>
          
        </div>

        <div class="input-box">
          <label for="email">E-mail</label>
          <input type="email" id="email" name = "email" placeholder="JohnClarke@gmail.com" required>
          
        </div>

        <div class="input-box">
          <label for="tel">Contact No.</label>
          <input type="text" id="contact" name = "contact" placeholder="+94 xxx xxx xxx" required>
          
        </div>

		<div class="input-box">
          <label for="username">Username</label>
          <input type="text" id="username" name = "username" placeholder="Type Here" required>
          
        </div>

        <div class="input-box">
          <label for="password">Password</label>
          <input type="password" id="password" name = "password" placeholder="Type Here" required>
          
        </div>

        <div class="input-box">
          <label for="confirm_password">Confirm password</label>
          <input type="password" id="confirmPassword" name = "confirmPassword" placeholder="Type Here" required>
          
        </div>

              <div class="input-box">
        <label for="gender">Gender</label>
        <select id="gender" name="gender" required>
          <option value="">Select Gender</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
        </select>
      </div>
     </div>
     <div class="alert">
      <input type="checkbox"> I hereby agree with the terms & conditions
     </div>
      
     <div class="button-container">
      <button type="submit" name = "submit">Register</button>
     </div>
     
     
  </div>
</form>





  </main>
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
    

