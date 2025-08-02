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

	$username = $_POST['username'];
	$password = $_POST['password'];

	function uidExists($conn,$username){
		$sql = "SELECT * FROM user WHERE username = ? OR email= ?;";
		$stmt = mysqli_stmt_init($conn);
		if (!mysqli_stmt_prepare($stmt,$sql)) {
			header("Location:../signin.php?error=stmtfailed");
		}

		mysqli_stmt_bind_param($stmt, "ss", $username,$username);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);

		if ($row = mysqli_fetch_assoc($result)) {
			return $row;
		}else{
			return false;
		}
	}

	function emptyInputs($username,$password){
		$result;
		if (empty($username) || empty($password)) {
			$result = true;
		}else{
			$result = false;
		}
		return $result;
	}

	function loginUser($conn,$username, $password){
		$uidExists = uidExists($conn, $username);
		if ($uidExists === false) {
			header("Location:../signin.php?error=invalidusername");
			exit();
		}
		if ($password == $uidExists['Password']) {
			$checkpw = TRUE ;
		}else{
			$checkpw = FALSE;
		}

		if ($checkpw === FALSE) {
			header("Location:../signin.php?error=invalidpassword");
			exit();
		}else if( $checkpw === TRUE){

			session_start();
			$_SESSION['userid'] = $uidExists["User_ID"];
			$_SESSION['username'] = $uidExists["Username"];
			$_SESSION['email'] = $uidExists["Email"];
			header("Location:../index.php");
			exit();
		}
	}

	if (emptyInputs($username,$password) !== false) {
		header("Location:../signin.php?error=emptycredentials");
		exit();
	}

	loginUser($conn,$username,$password);

}
else{
	header('Location:../signin.php');
}
?>