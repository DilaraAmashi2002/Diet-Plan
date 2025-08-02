<?php
session_start(); // Start the session to access session variables

// Check if the user is logged in and the user ID is set in the session
if(isset($_SESSION['userid'])) {
    $userid = $_SESSION['userid']; // Get the user ID from the session
} else {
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

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $age = $_POST['age'] ?? ''; // Get the value of age input
    $body_type = $_POST['cbt'] ?? ''; // Get the value of current body type select
    $health_condition = implode(', ', $_POST['health_condition'] ?? []); // Get the value(s) of health condition select
    $meals_per_day = $_POST['meals_per_day'] ?? ''; // Get the value of meals per day input
    $water_intake_per_day = $_POST['water_intake_per_day'] ?? ''; // Get the value of water intake per day input
    $bmi = $_POST['bmi'] ?? ''; // Get the BMI value

    // Insert data into the table
    $sql = "INSERT INTO medicaldetails (User_Id, age, body_type, health_condition, meals_per_day, water_intake_per_day, bmi)
            VALUES ('$userid', '$age', '$body_type', '$health_condition', '$meals_per_day', '$water_intake_per_day', '$bmi')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        echo '<script type="text/javascript">
                setTimeout(function(){
                    window.location.href = "payment.php";
                }, 2000); // 2000 milliseconds = 2 seconds
            </script>';
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Questionnaire</title>
        <link rel="stylesheet" type="text/css" href="css/header.css">
        <link rel="stylesheet" type="text/css" href="css/Questionnaire.css">
       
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
                <button class="nav-toggle" onclick="myFunction()">
                    <i class="fa fa-bars"></i>
                </button>

                <!--header-->
                <div class="nav-content">
                <a href="index.php" class="nav-item active">Home</a>
				<a href="about.html" class="nav-item">About</a>
				<a href="services.html" class="nav-item">Services</a>
				<a href="packages.html" class="nav-item">Packages</a>
				<a href="profile.php" class="nav-item">User Profile</a>
				<a href="faq.php" class="nav-item">FAQ</a>
				<a href="signin.php" class="nav-item nav-button">Sign-in &nbsp<i class="fa fa-sign-in"></i></a>
				<a href="registration.php" class="nav-item nav-button">Sign-up &nbsp<i class="fa fa-user-plus"></i></a>
                </div>
            </nav>
        </header>
      <main>
        <div class="cal">

           <!--form-->

                      <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form">
                        <ol>
                            <li>Your age: </li>
                            <input type="number" name="age" min="0" placeholder="Enter your age" required><br><br>

                            <li>Current body type:</li>
                            <select name="cbt" required>
                                <option value="" disabled selected>Select body type</option>
                                <option value="average">Average</option>
                                <option value="plump">Plump</option>
                                <option value="extra">Extra</option>
                            </select><br><br>

                            <li>Your health condition:</li>
                            <select name="health_condition[]" multiple required>
                                <option value="" disabled selected>Select health conditions</option>
                                <option value="Diabetese">Diabetese</option>
                                <option value="cholesterol">Cholesterol</option>
                                <option value="low_pressure">Low blood pressure</option>
                                <option value="high_pressure">High blood pressure</option>
                            </select><br><br>

                            <li>Meals per day:</li>
                            <input type="number" name="meals_per_day" min="0" placeholder="Enter meals per day" required><br><br>

                            <li>Water intake per day in Liters:</li>
                            <input type="number" name="water_intake_per_day" min="0" placeholder="Enter water intake per day" required><br><br>
                        </ol>
                    </div>
                    <input type="hidden" name="bmi" id="bmiInput">
                    <div>
                        <button class="submit" type="submit">Submit</button>
                    </div>
                </form>


         <!--BMI-->
        <div><div class="content">
            <h1>BMI Calculator</h1>
      
            <form class="calculator">
              <div>
                <label for="weight">Weight (kg)</label>
                <input type="number" id="weight" min="0" step="0.01" value="0" />
              </div>
      
              <div>
                <label for="height">Height (cm)</label>
                <input type="number" id="height" min="0" step="0.01" value="0" />
              </div>
      
              <div>
                <button type="reset">Reset</button>
                <button type="submit">Calculate</button>
              </div>
            
      
            <section class="output">
              <h3>Your BMI is</h3>
              <p id="bmi">0</p>
              <p id="desc">N/A</p>
            </section>
      
            <section class="bmi-scale">
              <div style="--color: var(--underweight)">
                <h4>Underweight</h4>
                <p>&lt; 18.5</p>
              </div>
      
              <div style="--color: var(--normal)">
                <h4>Normal</h4>
                <p>18.5 – 25</p>
              </div>
      
              <div style="--color: var(--overweight)">
                <h4>Overweight</h4>
                <p>25 – 30</p>
              </div>
      
              <div style="--color: var(--obese)">
                <h4>Obese</h4>
                <p>≥ 30</p>
                5
              </div>
            </section>
          </div></div>
    </div>

 <!--footer-->
<footer>
            <div class="container">
                <div class="left-content">
                    <a href="#"><img src="images/logo.png" alt="logo"></a>
                    <p>Nutrinet is a comprehensive online wellness hub committed to empowering individuals to enhance their health and well-being through personalized diet plans and proactive health monitoring.</p>
                </div>
                <div class="center-content">
                    <h3>Quick Links</h3>
                    <ul>
                    <li><a href="index.php">Home</a></li>
					<li><a href="about.html">About Us</a></li>
					<li><a href="services.html">Services</a></li>
					<li><a href="packages.html">Packages</a></li>
					<li><a href="profile.php">User Profile</a></li>
					<li><a href="faq.php">FAQ</a></li>
					<li><a href="signin.php">Sign-in &nbsp;<i class="fa fa-sign-in"></i></a></li>
					<li><a href="registration.php">Sign-up &nbsp;<i class="fa fa-user-plus"></i></a></li>
                    </ul>
                </div>
                <div class="right-content">
                    <h3>Follow us on</h3>
                    <ul class="social-icons">
                        <li><i class="fa fa-facebook"> Facebook</i></li>
                        <li><i class="fa fa-twitter"></i> Twitter</li>
                        <li><i class="fa fa-instagram"></i> Instagram</li>
                        <li><i class="fa fa-linkedin"></i> Linkedin</li>
                        <li><i class="fa fa-youtube"> Youtube</i></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                Nutrinet Health Checkup Center&copy;2024 All rights reserved | Designed by Methmi Pathirana</a>
            </div>
        </footer>
        
      </body>
      <script>
  // JavaScript for BMI Calculator
document.addEventListener('DOMContentLoaded', function() {
    const weightInput = document.getElementById('weight');
    const heightInput = document.getElementById('height');
    const bmiOutput = document.getElementById('bmi');
    const bmiInput = document.getElementById('bmiInput'); // Hidden input field for BMI

    // Function to calculate BMI
    function calculateBMI() {
        const weight = parseFloat(weightInput.value);
        const height = parseFloat(heightInput.value) / 100; // Convert height to meters
        const bmi = weight / (height * height);

        // Display BMI
        bmiOutput.textContent = bmi.toFixed(2);

        // Set the value of the hidden input field with the calculated BMI
        bmiInput.value = bmi.toFixed(2);

        // Provide BMI description
        if (bmi < 18.5) {
            bmiDescription.textContent = 'Underweight';
        } else if (bmi >= 18.5 && bmi < 25) {
            bmiDescription.textContent = 'Normal';
        } else if (bmi >= 25 && bmi < 30) {
            bmiDescription.textContent = 'Overweight';
        } else {
            bmiDescription.textContent = 'Obese';
        }
    }

    // Event listener for form submission
    const form = document.querySelector('.calculator');
    form.addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent form submission
        calculateBMI(); // Calculate BMI on form submission
    });

    // Event listener for reset button
    const resetButton = document.querySelector('.calculator button[type="reset"]');
    resetButton.addEventListener('click', function() {
        bmiOutput.textContent = '0';
        bmiDescription.textContent = 'N/A';
    });
});

</script>

    </body>
</html>