<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

if($_SERVER["REQUEST_METHOD"]!="POST")
{
    response(false,"Only POST Method Allowed");
}

$family_id = mysqli_real_escape_string($con,$_POST['family_id'] ?? '');
$name      = mysqli_real_escape_string($con,$_POST['name'] ?? '');
$email     = mysqli_real_escape_string($con,$_POST['email'] ?? '');
$mobile    = mysqli_real_escape_string($con,$_POST['mobile'] ?? '');
$password  = mysqli_real_escape_string($con,$_POST['password'] ?? '');

if(empty($family_id) || empty($name) || empty($email) || empty($mobile) || empty($password))
{
    response(false,"All Fields Are Required");
}

// Check Email

$check=mysqli_query($con,"SELECT * FROM user WHERE email='$email'");

if(mysqli_num_rows($check)>0)
{
    response(false,"Email Already Exists");
}

// MD5 Password

$password=md5($password);

$query=mysqli_query($con,"INSERT INTO user
(family_id,name,email,password,mobile,role,status)
VALUES
('$family_id','$name','$email','$password','$mobile','Member','Active')");

if($query)
{
    response(true,"Member Added Successfully");
}
else
{
    response(false,mysqli_error($con));
}

?>