<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

$user_id = $_GET['user_id'] ?? '';

if(empty($user_id))
{
    response(false,"User ID Required");
}

$user = mysqli_query($con,"SELECT * FROM user WHERE user_id='$user_id'");

if(mysqli_num_rows($user)==0)
{
    response(false,"User Not Found");
}

$user = mysqli_fetch_assoc($user);

$family_id = $user['family_id'];

$name = $user['name'];
$role = $user['role'];

$family_name = "";

if(!empty($family_id))
{
    $family = mysqli_query($con,"SELECT family_name FROM family WHERE family_id='$family_id'");

    if(mysqli_num_rows($family)>0)
    {
        $family = mysqli_fetch_assoc($family);
        $family_name = $family['family_name'];
    }
}

$member = mysqli_query($con,"
SELECT COUNT(*) AS total_members
FROM user
WHERE family_id='$family_id'
AND role='Member'
AND status='Active'
");

$member = mysqli_fetch_assoc($member);

$total_members = $member['total_members'];

$expense = mysqli_query($con,"
SELECT COUNT(*) AS total_expense
FROM expense
WHERE user_id='$user_id'
");

$expense = mysqli_fetch_assoc($expense);

$total_expense = $expense['total_expense'];

$data = [

    "name"=>$name,

    "role"=>$role,

    "family_name"=>$family_name,

    "total_members"=>$total_members,

    "total_expense"=>$total_expense

];

response(true,"Dashboard",$data);

?>