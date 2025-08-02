<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Packages</title>

    <link rel="stylesheet" type="text/css" href="css/dashboard_style.css">
    <link rel="stylesheet" type="text/css" href="css/package.css">
    <link rel="stylesheet" type="text/css" href="../content/css/header_footer_style.css">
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
                <?php

            $con = new mysqli("localhost", "root", "", "dietplan_db");

            if($con->connect_error)
            {
                die("Connection failed".$con->connect_error);
            }

            if(isset($_POST['Submit'])){ 

                $package_name = $_POST["Name"];
                $package_price = $_POST["Price"];

                // Prepared statement to prevent SQL injection
                $sql = $con->prepare("INSERT INTO Package (package_name, package_price) VALUES (?, ?)");
                $sql->bind_param("ss", $package_name, $package_price); 

                if ($sql->execute())
                {
                    echo "<script>alert('Updated successfully'); window.location = 'package.php';</script>";
                }
                else
                {
                    echo "<script>alert('Error');</script>"; 
                }
                $con->close();
            }

            ?>


        <div>
        <div class="form-container">
    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <label>Package Name: </label>
        <input type="text" name="Name" placeholder="Plan Name" required>
        <br>

        <label>Package Price: </label>
        <input type="text" name="Price" placeholder="Plan Price" required>
        <br>
        
        <input type="submit" name="Submit" value="Submit">            
    </form>
</div>
        </div>
        <footer>
        <div class="container">
            <div class="left-content">
                <a href="#"><img src="../content/images/logo.png" alt="logo"></a>
                <p>Nutrinet is a comprehensive online wellness hub committed to empowering individuals to enhance their health and well-being through personalized diet plans and proactive health monitoring.</p>
            </div>
            <div class="center-content">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#products">Products</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                    <li><a href="#policy">Privacy Policy</a></li>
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
