<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

$user_id = $_GET['user_id'] ?? '';

if(empty($user_id))
{
    response(false,"User ID Required");
}

// Get logged-in user's family_id
$user = mysqli_query($con,"SELECT family_id FROM user WHERE user_id='$user_id'");

if(mysqli_num_rows($user)==0)
{
    response(false,"User Not Found");
}

$user = mysqli_fetch_assoc($user);

$family_id = $user['family_id'];
$query = mysqli_query($con,"
SELECT user_id,name,email,mobile,role,status
FROM user
WHERE family_id='$family_id'
AND role='Member'
ORDER BY name ASC
");
$data=[];

while($row=mysqli_fetch_assoc($query))
{
    $data[]=$row;
}

response(true,"Member List",$data);

?>