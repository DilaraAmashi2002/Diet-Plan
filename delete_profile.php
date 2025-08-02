<?php
session_start(); // Start the session to access session variables

// Check if the user is logged in and the user ID is set in the session
if (!isset($_SESSION['userid'])) {
    // Redirect the user to the sign-in page if not logged in
    header("Location: signin.php");
    exit();
}

// Establish connection to your database
$servername = "localhost";
$username = "root";
$password = ""; // No password for root
$dbname = "dietplan_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare and execute the SQL statement to delete the user account
$sql = "DELETE FROM user WHERE User_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['userid']);
$stmt->execute();

// Close the statement and connection
$stmt->close();
$conn->close();

// Destroy the session
session_unset();
session_destroy();

// Redirect the user to the sign-in page or any other page you desire
header("Location: signin.php");
exit();
?>
