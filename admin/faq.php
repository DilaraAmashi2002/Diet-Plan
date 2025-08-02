<?php
include '../includes/connection.php'; 
session_start();

// Read FAQs
$stmt = $db->prepare("SELECT * FROM faq");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | FAQ - Nutrinet Health Checkup Center</title>

	<link rel="stylesheet" type="text/css" href="../content/css/login_style.css">
	<link rel="stylesheet" type="text/css" href="../content/css/header_footer_style.css">
    <link rel="stylesheet" type="text/css" href="css/report_faq_style.css">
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
                <h2>FAQ</h2>
                <button class="btn add-faq-btn" onclick="toggleFaqModal();">Add FAQ</button>
               <br>
                <table class="table">
                    <thead>
                    <tr>
            <th>FAQ ID</th>
            <th>Question</th>
            <th>Answer</th>
            <th>Action</th>
             </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['question']; ?></td>
                <td><?php echo $row['answer']; ?></td>
                <td>
                <button class="btn" onclick="populateUpdateModal(<?php echo $row['id']; ?>, '<?php echo $row['question']; ?>', '<?php echo $row['answer']; ?>')">Update</button>
                <button class="btn btn-danger" onclick="deleteFAQ(<?php echo $row['id']; ?>)">Delete</button>
                </td>
            </tr>
        <?php endwhile; ?>
                    </tbody>
                </table>
                </div>
            </section>
		</div>
    </main>

    <div id="addFAQ" class="faqmodal">
                <div class="faqmodal-content">
                    <!-- Modal content -->
                    <span class="close" onclick="window.location.reload();">&times;</span>
                    <h2>Add FAQ</h2>
                    <form id="addFaqForm" method="post">
                        <div class="form-group">
                            <label for="question">Question:</label>
                            <input type="text" id="question" name="question" required>
                        </div>
                        <div class="form-group">
                            <label for="answer">Answer:</label>
                            <textarea id="answer" name="answer" rows="4" required></textarea>
                        </div>
                        <input type="submit" value="Submit">
                    </form>
                </div>
    </div>
<div id="updateFAQ" class="faqmodal">
    <div class="faqmodal-content">
        <!-- Modal content -->
        <span class="close" onclick="toggleUpdateModal();">&times;</span>
        <h2>Edit FAQ</h2>
        <form id="updateFaqForm" method="post">
            <input type="hidden" id="faqIdToUpdate" name="faqId">
            <div class="form-group">
                <label for="updateQuestion">Question:</label>
                <input type="text" id="updateQuestion" name="question" required>
            </div>
            <div class="form-group">
                <label for="updateAnswer">Answer:</label>
                <textarea id="updateAnswer" name="answer" rows="4" required></textarea>
            </div>
            <input type="submit" value="Update">
        </form>
    </div>
</div>
     <!-- Custom Alert -->
     <div id="customAlert" class="custom-alert"></div>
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
    <script>
// Function to toggle the FAQ modal
function toggleFaqModal() {
    var modal = document.getElementById("addFAQ");
    if (modal.style.display === "block") {
        modal.style.display = "none";
    } else {
        modal.style.display = "block";
    }
}

// Function to display custom alert
function showCustomAlert(message) {
    var alertDiv = document.getElementById("customAlert");
    alertDiv.innerHTML = "<p>" + message + "</p>";
    alertDiv.style.display = "block";

    // Remove the alert after 3 seconds
    setTimeout(function() {
        alertDiv.style.display = "none";
    }, 3000);
}

// Function to handle form submission
document.getElementById("addFaqForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent default form submission

    // Gather question and answer from modal inputs
    var question = document.getElementById("question").value;
    var answer = document.getElementById("answer").value;

    // Create a FormData object to send form data
    var formData = new FormData();
    formData.append('question', question);
    formData.append('answer', answer);

    // Submit the form using fetch API
    fetch("add_faq.php", {
        method: "POST",
        body: formData
    })
    .then(response => {
        console.log("Response status:", response.status);
        return response.text();
    })
    .then(data => {
    console.log("Response data:", data);
    // Handle success
    if (data === 'success') {
        showCustomAlert("FAQ added successfully.", "success");
        toggleFaqModal(); 
        // Reload the page after successful submission
        setTimeout(function() {
            window.location.reload();
        }, 3000);
    } else {
        throw new Error(data);
    }
    })
    .catch(error => {
        // Handle error
        console.error(error);
        // Display error message to the user
        showCustomAlert("Error: " + error.message);
    });
});
function deleteFAQ(faqId) {
    if (confirm("Are you sure you want to delete this FAQ?")) {
        fetch("delete_faq.php?id=" + faqId, {
            method: "DELETE"
        })
        .then(response => {
            if (response.ok) {
                return response.text();
            } else {
                throw new Error("Failed to delete FAQ");
            }
        })
        .then(data => {
            // Reload the page after successful deletion
            window.location.reload();
        })
        .catch(error => {
            console.error(error);
            // Display error message to the user
            showCustomAlert("Error: " + error.message);
        });
    }
}
// Function to toggle the Update FAQ modal
function toggleUpdateModal() {
    var modal = document.getElementById("updateFAQ");
    if (modal.style.display === "block") {
        modal.style.display = "none";
    } else {
        modal.style.display = "block";
    }
}

// Function to populate the Update FAQ modal with FAQ details for editing
function populateUpdateModal(faqId, question, answer) {
    document.getElementById("faqIdToUpdate").value = faqId;
    document.getElementById("updateQuestion").value = question;
    document.getElementById("updateAnswer").value = answer;
    toggleUpdateModal(); // Show the modal
}

// Function to handle form submission for updating FAQ
document.getElementById("updateFaqForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent default form submission

    // Gather updated question and answer from modal inputs
    var faqId = document.getElementById("faqIdToUpdate").value;
    var question = document.getElementById("updateQuestion").value;
    var answer = document.getElementById("updateAnswer").value;

    // Create a FormData object to send form data
    var formData = new FormData();
    formData.append('faqId', faqId);
    formData.append('question', question);
    formData.append('answer', answer);

    // Submit the form using fetch API
    fetch("update_faq.php", {
        method: "POST",
        body: formData
    })
    .then(response => {
        if (response.ok) {
            return response.text();
        } else {
            throw new Error("Failed to update FAQ");
        }
    })
    .then(data => {
        // Reload the page after successful update
        window.location.reload();
    })
    .catch(error => {
        console.error(error);
        // Display error message to the user
        showCustomAlert("Error: " + error.message);
    });
});


    </script>
    </body>
    </html>