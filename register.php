<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

// Only POST Method
if($_SERVER["REQUEST_METHOD"]!="POST")
{
    response(false,"Only POST Method Allowed");
}

// Get Form Data
$name        = trim($_POST['name'] ?? '');
$family_name = trim($_POST['family_name'] ?? '');
$email       = trim($_POST['email'] ?? '');
$password    = trim($_POST['password'] ?? '');
$mobile      = trim($_POST['mobile'] ?? '');
$role        = "Admin";
$status      = "Active";

// Validation
if(empty($name) || empty($family_name) || empty($email) || empty($password) || empty($mobile))
{
    response(false,"All Fields Are Required");
}

// Check Email
$check = mysqli_query($con,"SELECT * FROM user WHERE email='$email'");

if(mysqli_num_rows($check)>0)
{
    response(false,"Email Already Exists");
}

// Create Family
$date = date("Y-m-d");

$family = mysqli_query($con,"
INSERT INTO family(family_name,date)
VALUES('$family_name','$date')
");

if(!$family)
{
    response(false,mysqli_error($con));
}

// Get New Family ID
$family_id = mysqli_insert_id($con);

// Encrypt Password (MD5)
$password = md5($password);

// Register Admin
$insert = mysqli_query($con,"
INSERT INTO user
(family_id,name,email,password,mobile,role,status)
VALUES
('$family_id','$name','$email','$password','$mobile','$role','$status')
");

if($insert)
{
    response(true,"Registration Successful");
}
else
{
    response(false,mysqli_error($con));
}

?>