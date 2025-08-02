<?php
include '../includes/connection.php'; 
session_start();
// Check if employee is logged in, otherwise redirect to signin page
if (!isset($_SESSION['emp_id'])) {
    header("Location: signin.php");
    exit();
}
// Fetch medical details from the database based on the user ID passed in the URL
if(isset($_GET['user_id'])) {
    $userId = $_GET['user_id'];

    $stmt = $db->prepare("SELECT * FROM medicaldetails WHERE User_ID = ? ORDER BY created_date DESC LIMIT 1");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    

    // Check if any medical details exist for the user
    if ($result->num_rows > 0) {
        // Display medical details in HTML format
        echo "<div class='user-details'>";
        while ($row = $result->fetch_assoc()) {
            echo "<p><strong>Medical Details ID:</strong> " . $row['medical_details_id'] . "</p>";
            echo "<p><strong>User Name:</strong> " . getUserFullName($userId) . "</p>";
            echo "<p><strong>Meals Per Day:</strong> " . $row['meals_per_day'] . "</p>";
            echo "<p><strong>Water Intake:</strong> " . $row['water_intake_per_day'] . " ml</p>";            
            echo "<p><strong>Body Type:</strong> " . $row['body_type'] . "</p>";
            echo "<p><strong>Health Condition:</strong> " . $row['health_condition'] . "</p>";
            echo "<p><strong>Age:</strong> " . $row['age'] . "</p>";
            echo "<p><strong>BMI:</strong> " . $row['bmi'] . "</p>";
        }
        echo "</div>";
    } else {
        // If no medical details found, display a message
        echo "No medical details found.";
    }

    // Close statement and database connection
    $stmt->close();
    $db->close();
} else {
    echo "User ID not provided.";
}

// Function to get user's full name based on user ID
function getUserFullName($userId) {
    global $db;
    $stmt = $db->prepare("SELECT First_name, Last_name FROM user WHERE User_ID = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['First_name'] . " " . $row['Last_name'];
}
?>
