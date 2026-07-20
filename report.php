<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

$user_id = $_GET['user_id'] ?? '';
$role = $_GET['role'] ?? '';

if(empty($user_id) || empty($role))
{
    response(false,"Required Data Missing");
}

// Get Family ID
$user = mysqli_query($con,"SELECT family_id FROM user WHERE user_id='$user_id'");

if(mysqli_num_rows($user)==0)
{
    response(false,"User Not Found");
}

$user = mysqli_fetch_assoc($user);

$family_id = $user['family_id'];

if($role=="Admin")
{
    $query = mysqli_query($con,"
    SELECT e.*,u.name
    FROM expense e
    INNER JOIN user u
    ON e.user_id=u.user_id
    WHERE u.family_id='$family_id'
    ORDER BY e.ex_date DESC
    ");
}
else
{
    $query = mysqli_query($con,"
    SELECT e.*,u.name
    FROM expense e
    INNER JOIN user u
    ON e.user_id=u.user_id
    WHERE e.user_id='$user_id'
    ORDER BY e.ex_date DESC
    ");
}

$data=[];

$total=0;

while($row=mysqli_fetch_assoc($query))
{
    $total += $row['amount'];
    $data[]=$row;
}

response(true,"Report",[
    "total"=>$total,
    "expenses"=>$data
]);

?>