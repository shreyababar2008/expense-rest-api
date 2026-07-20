<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

if($_SERVER['REQUEST_METHOD']!="POST")
{
    response(false,"Only POST Method Allowed");
}

$cat_id = $_POST['cat_id'] ?? '';

if(empty($cat_id))
{
    response(false,"Category ID Required");
}

$check = mysqli_query($con,"SELECT * FROM category WHERE cat_id='$cat_id'");

if(mysqli_num_rows($check)==0)
{
    response(false,"Category Not Found");
}

$delete = mysqli_query($con,"DELETE FROM category WHERE cat_id='$cat_id'");

if($delete)
{
    response(true,"Category Deleted Successfully");
}
else
{
    response(false,mysqli_error($con));
}

?>