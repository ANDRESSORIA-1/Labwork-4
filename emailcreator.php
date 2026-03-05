<?php

// Get form data
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$dob = $_POST['dob'];
$department = $_POST['department'];

// Input validation
if(empty($firstname) || empty($lastname) || empty($dob) || empty($department)){
    echo "All fields are required.";
    exit();
}

// Get admission year
$year = date("Y");
$lastTwo = substr($year, -2);

// Take first 4 letters
$firstPart = substr($firstname,0,4);
$lastPart = substr($lastname,0,4);

// Convert to lowercase
$firstPart = strtolower($firstPart);
$lastPart = strtolower($lastPart);

// Generate email
$email = $department . "_" . $firstPart . $lastPart . $lastTwo . "@jbu.edu";

?>

<!DOCTYPE html>
<html>
<head>

<title>Generated Email</title>

<style>

body{
    font-family: Arial;
    background:#f4f6f9;
    text-align:center;
    margin-top:120px;
}

.box{
    background:white;
    padding:30px;
    width:400px;
    margin:auto;
    border-radius:8px;
    box-shadow:0px 4px 10px rgba(0,0,0,0.1);
}

.email{
    font-size:22px;
    color:#0077cc;
    margin-top:15px;
}

</style>

</head>

<body>

<div class="box">

<h2>Student Email Generated</h2>

<p><strong>Name:</strong> <?php echo $firstname . " " . $lastname; ?></p>

<p><strong>Department:</strong> <?php echo strtoupper($department); ?></p>

<p class="email"><?php echo $email; ?></p>

</div>

</body>
</html>