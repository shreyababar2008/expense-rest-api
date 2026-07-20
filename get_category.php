<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

$family_id = $_GET['family_id'] ?? '';

if(empty($family_id))
{
    response(false,"Family ID Required");
}

$query = mysqli_query($con,"SELECT * FROM category WHERE family_id='$family_id' ORDER BY cat_name ASC");

$data=[];

while($row=mysqli_fetch_assoc($query))
{
    $data[]=$row;
}

response(true,"Category List",$data);

?>