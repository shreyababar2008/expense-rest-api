<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "expense_tracker";   // Change this if your database name is different

$con = mysqli_connect($host, $username, $password, $database);

if (!$con) {
    die(json_encode([
        "status" => false,
        "message" => "Database connection failed: " . mysqli_connect_error()
    ]));
}

mysqli_set_charset($con, "utf8");

?>