<?php
if(isset($_POST['submit'])){
	$servername = "localhost";
	$dbusername = "root";
	$dbpassword = "";
	$dbname = "dietplan_db";

	$conn = mysqli_connect($servername,$dbusername,$dbpassword,$dbname);

	if (!$conn) {
		die("Connection Failed : ".mysqli_connect_error());
	}

    date_default_timezone_set('Asia/Colombo');

    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $msg =  addslashes($_POST['message']);
    $date = date("Y-m-d");    


    $sql = "INSERT INTO inquiry(`name`, `email`, `subject`,`message`,`date`) VALUES ('$name', '$email', '$subject', '$msg','$date');";

    $result = mysqli_query($conn,$sql);
    
    if(!$result){
        echo "<script>alert(\"Error on sent message\");window.location='../index.php?notify=failed';</script>";
    }else{
         echo "<script>alert(\"Message Sent Successfully\");window.location='../index.php?notify=success';</script>";
    }
    mysqli_close($conn);
}
?>