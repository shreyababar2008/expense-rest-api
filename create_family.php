<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

if($_SERVER['REQUEST_METHOD']!="POST")
{
    response(false,"Only POST Method Allowed");
}

$family_name = mysqli_real_escape_string($con,trim($_POST['family_name'] ?? ''));
$date = date("Y-m-d");

if(empty($family_name))
{
    response(false,"Family Name Required");
}

// Check duplicate family
$check = mysqli_query($con,"SELECT * FROM family WHERE family_name='$family_name'");

if(mysqli_num_rows($check)>0)
{
    response(false,"Family Already Exists");
}

$insert = mysqli_query($con,"INSERT INTO family(family_name,date)
VALUES('$family_name','$date')");

if($insert)
{
    $family_id = mysqli_insert_id($con);

    response(true,"Family Created Successfully",[
        "family_id"=>$family_id,
        "family_name"=>$family_name
    ]);
}
else
{
    response(false,mysqli_error($con));
}

?>