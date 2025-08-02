<?php
include '../includes/connection.php'; 
session_start();

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Retrieve question and answer from the form
    $question = $_POST['question'];
    $answer = $_POST['answer'];

    $stmt = $db->prepare("INSERT INTO faq (question, answer) VALUES (?, ?)");
    $stmt->bind_param("ss", $question, $answer);
    if ($stmt->execute()) {
        // FAQ added successfully
        echo "success";
    } else {
        // Error occurred while adding FAQ
        echo "Error: " . $stmt->error;
    }

} else {
    echo "Invalid request.";
}
?>
