<?php

include("db.php");
include("response.php");

$user_id = $_POST['user_id'];
$status  = $_POST['status'];

$sql = "UPDATE user SET status='$status' WHERE user_id='$user_id'";

if(mysqli_query($con,$sql))
{
    response(true,"Status Updated");
}
else
{
    response(false,"Update Failed");
}

?>