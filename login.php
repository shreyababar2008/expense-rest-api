<?php

header("Content-Type: application/json");

include("db.php");
include("response.php");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    response(false, "Only POST method is allowed.");
}

$email = mysqli_real_escape_string($con, trim($_POST['email'] ?? ""));
$password = trim($_POST['password'] ?? "");

if (empty($email) || empty($password)) {
    response(false, "Email and Password are required.");
}

$query = mysqli_query($con, "SELECT * FROM user WHERE email='$email'");

if (mysqli_num_rows($query) == 0) {
    response(false, "Invalid Email or Password.");
}

$user = mysqli_fetch_assoc($query);

// MD5 Password Verification
if (md5($password) != $user['password']) {
    response(false, "Invalid Email or Password.");
}

// Check account status
if ($user['status'] != "Active") {
    response(false, "Your account has been deactivated by the Admin.");
}

unset($user['password']);

response(true, "Login Successful.", $user);
?>