<?php

$con = new mysqli("localhost", "root", "", "dietplan_db");

if($con->connect_error)
{
    die("Connection failed".$con->connect_error);
}
    // Check if the package ID is provided in the URL
    if(isset($_GET['id'])) {
        $id = $_GET['id'];

        // Prepared statement to delete package from the database
        $sql = $con->prepare("DELETE FROM Package WHERE package_id = ?");
        $sql->bind_param("i", $id);

        // Execute the delete query
        if ($sql->execute()) {
            echo "<script>alert('Package deleted successfully'); window.location = 'package.php';</script>";
        } else {
            echo "<script>alert('Error deleting package');</script>"; 
        }
        $con->close();
    } else {
        echo "<script>alert('Package ID not provided');</script>"; 
    }
?>
