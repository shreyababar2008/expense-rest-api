<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

if($_SERVER["REQUEST_METHOD"]!="POST")
{
    response(false,"Only POST Method Allowed");
}

$user_id  = mysqli_real_escape_string($con,$_POST['user_id'] ?? '');
$cat_name = mysqli_real_escape_string($con,$_POST['cat_name'] ?? '');
$ex_date  = mysqli_real_escape_string($con,$_POST['ex_date'] ?? '');
$reason   = mysqli_real_escape_string($con,$_POST['reason'] ?? '');
$amount   = mysqli_real_escape_string($con,$_POST['amount'] ?? '');
$type     = mysqli_real_escape_string($con,$_POST['type'] ?? '');

if(empty($user_id) || empty($cat_name) || empty($ex_date) || empty($reason) || empty($amount) || empty($type))
{
    response(false,"All Fields Are Required");
}

$insert=mysqli_query($con,"INSERT INTO expense(user_id,cat_name,ex_date,reason,amount,type)
VALUES('$user_id','$cat_name','$ex_date','$reason','$amount','$type')");

if($insert)
{
    response(true,"Expense Added Successfully");
}
else
{
    response(false,mysqli_error($con));
}

?>