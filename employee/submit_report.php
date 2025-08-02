<?php
// Include the database connection file
include '../includes/connection.php'; 
session_start();
// Check if employee is logged in, otherwise redirect to signin page
if (!isset($_SESSION['emp_id'])) {
    header("Location: signin.php");
    exit();
}

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve data sent via AJAX
    $userId = $_POST['userId'];
    $orderId = $_POST['orderId'];
    $dietPlan = $_POST['dietPlan'];
    $fitnessTraining = $_POST['fitnessTraining'];
    $nutritionalGuidelines = $_POST['nutritionalGuidelines'];
    $remarks = $_POST['remarks'];

    // Prepare and execute SQL statement to insert data into healthplan table
    $stmt = $db->prepare("INSERT INTO healthplan (User_ID, emp_id, payment_id, diet_plan, fitness_training, nutritional_guidelines, remarks) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiissss", $userId, $_SESSION['emp_id'], $orderId, $dietPlan, $fitnessTraining, $nutritionalGuidelines, $remarks);

    // Check if the insertion was successful
    if ($stmt->execute()) {
        // Update the order status to 'completed' in ordertable
        $updateStmt = $db->prepare("UPDATE payments SET order_status = 'Completed' WHERE payment_id = ?");
        $updateStmt->bind_param("i", $orderId);
        $updateStmt->execute();
        
        // Send a success response
        echo json_encode(["success" => true]);
        exit();
    } else {
        // Send an error response
        echo json_encode(["success" => false, "error" => "Failed to insert data into database"]);
        exit();
    }
} else {
    // Send an error response if request method is not POST
    echo json_encode(["success" => false, "error" => "Invalid request method"]);
    exit();
}
?>
