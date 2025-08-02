<?php
include '../includes/connection.php'; 
session_start();

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Retrieve FAQ details from the form
    $faqId = $_POST['faqId'];
    $question = $_POST['question'];
    $answer = $_POST['answer'];

    // Prepare and execute SQL statement to update the FAQ
    $stmt = $db->prepare("UPDATE faq SET question = ?, answer = ? WHERE id = ?");
    $stmt->bind_param("ssi", $question, $answer, $faqId);
    
    if ($stmt->execute()) {
        // FAQ updated successfully
        echo "success";
    } else {
        // Error occurred while updating FAQ
        echo "Error: " . $stmt->error;
    }
} else {
    echo "Invalid request.";
}
?>
