<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

// Check User ID
$user_id = $_GET['user_id'] ?? '';

if(empty($user_id))
{
    response(false, "User ID Required");
}

// Fetch User Details
$query = mysqli_query($con, "
SELECT
user_id,
family_id,
name,
email,
mobile,
role,
status
FROM user
WHERE user_id='$user_id'
");

if(mysqli_num_rows($query) == 0)
{
    response(false, "User Not Found");
}

$user = mysqli_fetch_assoc($query);

// Return Response
response(true, "Profile Data", $user);

?>