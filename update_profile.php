<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

// Allow only POST method
if($_SERVER['REQUEST_METHOD']!="POST")
{
    response(false,"Only POST Method Allowed");
}

$user_id = mysqli_real_escape_string($con, trim($_POST['user_id'] ?? ''));
$name    = mysqli_real_escape_string($con, trim($_POST['name'] ?? ''));
$email   = mysqli_real_escape_string($con, trim($_POST['email'] ?? ''));
$mobile  = mysqli_real_escape_string($con, trim($_POST['mobile'] ?? ''));

if(empty($user_id) || empty($name) || empty($email) || empty($mobile))
{
    response(false,"All Fields Are Required");
}

// Check email already used by another user
$check = mysqli_query($con,"SELECT * FROM user WHERE email='$email' AND user_id!='$user_id'");

if(mysqli_num_rows($check)>0)
{
    response(false,"Email Already Exists");
}

// Update Profile
$update = mysqli_query($con,"UPDATE user SET
name='$name',
email='$email',
mobile='$mobile'
WHERE user_id='$user_id'");

if($update)
{
    response(true,"Profile Updated Successfully");
}
else
{
    response(false,mysqli_error($con));
}

?>