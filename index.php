<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Nutrinet Health Checkup Center</title>

	<link rel="stylesheet" type="text/css" href="content/css/home_style.css">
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
        <section class="hero">
            <div class="container">
				<h2 class="hero-text-1">Eat Healthy</h2>
				<h2 class="hero-text-2">All Week Long</h2>
				<a href="questionnaire.php" class="hero-btn">Start Diet Plan <i class="fa fa-calendar-check-o"></i></a>
			</div>
        </section>
		<section class="home-services">
			<div class="title">
				<h3>How it <span>Works</span></h3>
				<img src="content/images/underline.svg"  alt="line">
			</div>
			<div class="container">
				<div class="service-card">
					<img src="content/images/diet-planner.jpg" alt="nutritionist" class="service-image">
					<h3 class="service-name">Start Diet Plan</h3>
					<p class="service-desc">Embark on a transformative journey towards better health with our comprehensive diet plans. Our nutritionists will curate a personalized plan tailored to your unique dietary needs and goals. From balanced meals to smart snacking options, we'll guide you every step of the way, empowering you to make healthier choices and achieve lasting results.</p>
					<a href="#"><button class="service-btn">Learn More &nbsp<i class="fa fa-arrow-right"></i></button></a>
				</div>
				<div class="service-card">
					<img src="content/images/schedule.jpg" alt="meal plan" class="service-image">
					<h3 class="service-name">Get Best Schedule</h3>
					<p class="service-desc">Optimize your fitness journey with our expertly designed schedules. Our trainers will create a personalized plan tailored to your needs, ensuring every workout and meal fits seamlessly into your day. Stay motivated, accountable, and on track to reach your goals with our efficient and effective schedules.</p>
					<a href="#"><button class="service-btn">Learn More &nbsp<i class="fa fa-arrow-right"></i></button></a>
				</div>
				<div class="service-card">
					<img src="content/images/enjoy-life.jpg" alt="meal plan" class="service-image">
					<h3 class="service-name">Enjoy Your Life</h3>
					<p class="service-desc">Embrace balanced living with our holistic wellness approach. Our coaches will guide you in incorporating mindfulness, stress management, and self-care practices into your routine, fostering a happier, healthier lifestyle. Say goodbye to strict regimens and hello to a life filled with joy, balance, and fulfillment.</p>
					<a href="#"><button class="service-btn">Learn More &nbsp<i class="fa fa-arrow-right"></i></button></a>
				</div>								
			</div>
		</section>
		<section class="home-about">
			<div id="about" class="about-containter">
				<img src="content/images/home-about.jpg" alt="medical checkup">
				<div class="about-info">
					<h2>Who We Are</h2>
					<p>Nutrinet is not just a platform; it's a lifestyle revolution. At Nutrinet, we believe that true wellness extends beyond physical fitness to encompass mental and emotional well-being. Our team of experts is dedicated to providing holistic support to our community members, guiding them towards a balanced and fulfilling life. Whether you're looking to improve your fitness, manage stress, cultivate mindfulness, or enhance your nutrition, Nutrinet is here to support you every step of the way.
						<br><br>
						We pride ourselves on offering personalized experiences tailored to each individual's unique needs and goals. Through our innovative tools and resources, we empower users to take control of their health journey and make sustainable changes that last a lifetime. From personalized workout plans and meal recommendations to mindfulness practices and stress-management techniques, Nutrinet offers a comprehensive approach to wellness that prioritizes your overall well-being.
						<br><br>
						At Nutrinet, we understand that achieving optimal health is not just about reaching a specific weight or fitting into a certain dress size—it's about feeling confident, vibrant, and empowered in every aspect of your life. That's why we're committed to providing you with the tools, support, and inspiration you need to thrive, both inside and out. Join the Nutrinet community today and embark on a journey towards a happier, healthier you.</p>
				</div>				
			</div>
		</section>
		<?php
		if(isset($_GET['notify'])){
			if($_GET['notify'] == 'success'){
				echo '<div class="notify"> Successfully Sent a Consultation Form!! </div>';
			}
		}else if (!isset($_GET['notify']) OR isset($_GET['notify']) AND $_GET['notify'] =='failed' ) {
			?>
			<section class="consultant">
				<div class="left-consultant">
					<img src="content/images/gym1.jpg">
				</div>
				<div class="center-consultant">
					<h1>Free Consultation</h1>
					<p>Call us at +94 70 3999 709 or fill out the form  below to get started.</p>
					<form action="includes/consultant.inc.php" method="POST">
						<div class="form-group">
							<label for="full_name"><i class="fa fa-user"></i> Full Name</label><br>
							<input type="text" name="full_name" placeholder="John Doe" class="form-item" required>
						</div>
						<div class="form-group">
							<label for="email"><i class="fa fa-envelope"></i> E-mail</label><br>
							<input type="email" name="email" placeholder="john@example.com" class="form-item" required>
						</div>
						<div class="form-group">
							<label for="subject"><i class="fa fa-folder"></i> Subject</label><br>
							<input type="text" name="subject" placeholder="Regarding about consultation" class="form-item" required>
						</div>
						<div class="form-group">
							<label for="message"><i class="fa fa-send"></i> Message</label><br>
							<textarea name="message" class="form-item textarea" placeholder="Your message...." required></textarea>
						</div>
						<div class="form-group">
							<input type="submit" class="form-submit-btn" name="submit">
						</div>
					</form>
				</div>
				<div class="right-consultant">
					<img src="content/images/gym2.jpg">
				</div>
			</section>
		<?php } ?>
		<section class="home-bottom">
			<img src="content/images/meals-week.jpg" alt="Meals of the Week">
		</section>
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