<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "dietplan_db";

$conn = mysqli_connect($servername, $dbusername, $dbpassword, $dbname);

if (!$conn) {
    die("Connection failed");
}

$sql = mysqli_query($conn,"SELECT * FROM inquiry;");
$rowcount = mysqli_num_rows($sql);

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Diet Planning And Health Checkup System</title>

	<link rel="stylesheet" type="text/css" href="css/contact_styles.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>
	<header class="header">
		<div class="brand">
			<img src="images/logo icon.png" alt="logo" class="brand-logo">
		</div>
		<nav class="navbar" id="navMenu">
			
			<div class="nav-content">
				<a href="../index.php" class="nav-item">Home</a>
				<a href="#" class="nav-item">About</a>
				<a href="#" class="nav-item">Services</a>
				<a href="../contacts.php" class="nav-item">Contacts</a>
				<a href="#" class="nav-item nav-button">Sign-out &nbsp<i class="fa fa-sign-out"></i></a>
			</div>
		</nav>
	</header>
    <main>
        <div class="container">
            <div class="side-nav">
                <h2>Admin Dashboard</h2>
                <ul class="side-nav-bar">
                    <a href="index.php" class="side-nav-link"><li class="side-nav-item ">Dashboard</li></a>
                    <a href="contact.php" class="side-nav-link"><li class="side-nav-item ">Manage Contacts</li></a>
                    <a href="inquiry.php" class="side-nav-link"><li class="side-nav-item sub-active">Manage Inquiries</li></a>
                    <a href="#" class="side-nav-link"><li class="side-nav-item">Orders Details</li></a>
                    <a href="#" class="side-nav-link"><li class="side-nav-item">My Account</li></a>
                    <a href="#" class="side-nav-link"><li class="side-nav-item side-nav-logout">Logout &nbsp<i class="fa fa-sign-out"></i></li></a>
                </ul>
            </div>
            <div class="content">
                <div class="top">
                    <div class="account">
                        <img src="images/avatar.png" alt="user avatar">
                        <h3>Admin</h3>
                    </div>
                    <div class="icons">
                        <i class="fa fa-bell"></i>
                        <i class="fa fa-cogs"></i>
                    </div>
                </div>
                <div class="middle">
                    <div class="box">
                        <span class="box-title">Ongoing Orders : </span>
                        <span class="box-count">05</span>
                    </div>
                    <div class="box">
                        <span class="box-title">Completed Orders : </span>
                        <span class="box-count">04</span>
                    </div>
                    <div class="box">
                        <span class="box-title">Total Fee : </span>
                        <span class="box-count">LKR 55,000.00</span>
                    </div>
                </div>
                <div class="bottom">
                    <div class="contact-forms">
                        <div class="forms-table">
                            <table class="contact_table">
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                <?php
                                if ($rowcount > 0) {
                                    while($row = mysqli_fetch_assoc($sql)) {
                                        echo "<tr>
                                                <td id='id'>".$row["id"]."</td>
                                                <td>".$row["name"]."</td>
                                                <td>".$row["subject"]."</td>
                                                <td id='status'>";  
                                                if($row['status'] == 0){
                                                    echo 'Not replied';
                                                }else{
                                                    echo 'Replied';
                                                } 
                                            echo"</td>
                                                <td><div class='action_btn'>
                                                        <a href='viewinquiry.php?id=".$row["id"]."'><i class='fa fa-eye'></i></a>
                                                        <a href='replyinquiry.php?id=".$row["id"]."'><i class='fa fa-reply'></i></a>
                                                        <a href='inquiry.inc.php?id=".$row["id"]."&move=true'  id='tick'><i class='fa fa-check'></i></a>
                                                        <a href='inquiry.inc.php?id=".$row["id"]."&delete=true' id='delete'><i class='fa fa-trash'></i></a>
                                                    </div>
                                                </td>
                                            </tr>";
                                    }
                                }else {
                                    echo "<div class='notify'>0 results found.</div>";
                                }
                                ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>                         
        </div>
    </main>
    <footer>

    </footer>
</body>
</html>