<?php
include '../includes/connection.php'; 
session_start();
// Check if employee is logged in, otherwise redirect to signin page
if (!isset($_SESSION['emp_id'])) {
    header("Location: signin.php");
    exit();
}

// Fetch order details from the database
$stmt = $db->prepare("SELECT p.*, pkg.package_name 
                      FROM payments p 
                      INNER JOIN package pkg ON p.package_id = pkg.package_id");
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Health Plan Reports - Nutrinet Health Checkup Center</title>

	<link rel="stylesheet" type="text/css" href="../content/css/login_style.css">
	<link rel="stylesheet" type="text/css" href="../content/css/header_footer_style.css">
    <link rel="stylesheet" type="text/css" href="../css/report_faq_style.css">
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
        <section class="reports-table">
            <br>
                <div class="table-container">
                <h2>Health Plan Reports</h2>
                    <table class="table">
                    <thead>
                        <tr>
                            <th>Payment ID</th>
                            <th>User ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Country</th>
                            <th>Zip Code</th>                           
                            <th>Package Name</th>
                            <th>Payment Date</th>
                            <th>Order Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $result->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?php echo $row['payment_id']; ?></td>
                                <td><?php echo $row['User_ID']; ?></td>
                                <td><?php echo $row['full_name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['address']; ?></td>
                                <td><?php echo $row['country']; ?></td>
                                <td><?php echo $row['zip_code']; ?></td>                              
                                <td><?php echo $row['package_name']; ?></td>
                                <td><?php echo $row['payment_date']; ?></td>
                                <td><?php echo $row['order_status']; ?></td>
                                <td>
                                    <button class="report-btn" data-user-id="<?php echo $row['User_ID']; ?>" data-order-id="<?php echo $row['payment_id']; ?>">Generate Report</button>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
                </div>
            </section>
		</div>
    </main>
<!-- Modal -->
<div id="reportModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Health Plan Report</h2>
        
        <!-- Form for submitting report -->
        <form id="reportForm" method="POST">
            <!-- Container to display medical details -->
            <div id="medicalDetailsContainer">
                <!-- Medical details fetched from the database will be displayed here -->
            </div>
            
            <!-- Hidden inputs to store user ID and order ID -->
            <input type="hidden" id="userIdInput" name="userIdInput">
            <input type="hidden" id="orderIdInput" name="orderIdInput">
            
            <!-- Input fields for additional details -->
            <div class="additional-details">
                <label for="dietPlan">Diet Plan:</label>
                <input type="text" id="dietPlan" name="dietPlan" placeholder="Enter diet plan">
                
                <label for="fitnessTraining">Fitness Training:</label>
                <input type="text" id="fitnessTraining" name="fitnessTraining" placeholder="Enter fitness training">
                
                <label for="nutritionalGuidelines">Nutritional Guidelines:</label>
                <input type="text" id="nutritionalGuidelines" name="nutritionalGuidelines" placeholder="Enter nutritional guidelines">
                
                <label for="remarks">Remarks:</label>
                <input type="text" id="remarks" name="remarks" placeholder="Enter remarks">
                
                <!-- Button to generate the report -->
                <button type="button" id="generateReportBtn" class="report2-btn">Generate Report</button>
            </div>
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
			Nutrinet Health Checkup Center&copy;2024 All rights reserved | Design by Kavindu Vijayarathne</a>
		</div>
	</footer>
    <script>
// Get the modal
var modal = document.getElementById("reportModal");

// Get the button that opens the modal
var btns = document.getElementsByClassName("report-btn");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on the button, open the modal
for (var i = 0; i < btns.length; i++) {
    btns[i].onclick = function() {
        modal.style.display = "block";
        // Fetch medical details based on user ID and display them in the modal
        var userId = this.getAttribute("data-user-id");
        var orderId = this.getAttribute("data-order-id");
        document.getElementById('userIdInput').value = userId;
        document.getElementById('orderIdInput').value = orderId;
        fetchMedicalDetails(userId);
    }
}

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
    modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

// Function to fetch medical details and display them in the modal
function fetchMedicalDetails(userId) {
    // Perform AJAX request to fetch medical details based on user ID
    fetch('fetch_medical_details.php?user_id=' + userId)
        .then(response => response.text())
        .then(data => {
           
            document.getElementById('medicalDetailsContainer').innerHTML = data;
        })
        .catch(error => {
            console.error('Error:', error);
        });
}
document.getElementById("generateReportBtn").addEventListener("click", function(event) {
    event.preventDefault(); // Prevent default form submission behavior

    // Fetch data from input fields
    var userId = document.getElementById("userIdInput").value;
    var orderId = document.getElementById("orderIdInput").value;
    var dietPlan = document.getElementById("dietPlan").value;
    var fitnessTraining = document.getElementById("fitnessTraining").value;
    var nutritionalGuidelines = document.getElementById("nutritionalGuidelines").value;
    var remarks = document.getElementById("remarks").value;

    // Create FormData object to store form data
    var formData = new FormData();
    formData.append("userId", userId);
    formData.append("orderId", orderId);
    formData.append("dietPlan", dietPlan);
    formData.append("fitnessTraining", fitnessTraining);
    formData.append("nutritionalGuidelines", nutritionalGuidelines);
    formData.append("remarks", remarks);

    // AJAX request to submit form data
    fetch("submit_report.php", {
        method: "POST",
        body: formData,
    })
    .then(response => response.json())
    .then(data => {
        // For example, redirect to same page
        window.location.href = "health_plan_reports.php";
    })
    .catch(error => {
        console.error("Error:", error);
    });
});


    </script>
    </body>
    </html>