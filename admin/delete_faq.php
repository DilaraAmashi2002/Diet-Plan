<?php
include '../includes/connection.php'; 
session_start();

// Check if the FAQ ID is provided in the request
if(isset($_GET['id']) && !empty($_GET['id'])) {
    // Sanitize the input
    $faqId = $_GET['id'];

    // Prepare a delete statement
    $stmt = $db->prepare("DELETE FROM faq WHERE id = ?");
    $stmt->bind_param("i", $faqId);

    // Execute the delete statement
    if ($stmt->execute()) {
        // FAQ deleted successfully
        echo "success";
    } else {
        // Error occurred while deleting FAQ
        echo "Error: " . $stmt->error;
    }
} else {
    echo "Invalid request.";
}
?>
