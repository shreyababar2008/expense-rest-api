<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

if($_SERVER['REQUEST_METHOD']!="POST")
{
    response(false,"Only POST Method Allowed");
}

$family_id = trim($_POST['family_id'] ?? '');
$cat_name  = trim($_POST['cat_name'] ?? '');

if(empty($family_id) || empty($cat_name))
{
    response(false,"All fields are required");
}

$check = mysqli_query($con,"SELECT * FROM category WHERE family_id='$family_id' AND cat_name='$cat_name'");

if(mysqli_num_rows($check)>0)
{
    response(false,"Category Already Exists");
}

$insert = mysqli_query($con,"INSERT INTO category(family_id,cat_name)
VALUES('$family_id','$cat_name')");

if($insert)
{
    response(true,"Category Added Successfully");
}
else
{
    response(false,mysqli_error($con));
}

?>