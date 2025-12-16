<?php

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirmpassword"] ?? "";

if ($name == "" || $email == "" || $password == "" || $confirmPassword == "") {
    header("Location: registration.php?error=All fields are required");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: registration.php?error=Invalid email format");
    exit;
}

if (strlen($password) < 6) {
    header("Location: registration.php?error=Password must be at least 6 characters");
    exit;
}

if ($password !== $confirmPassword) {
    header("Location: registration.php?error=Passwords do not match");
    exit;
}

$jsonFile = "users.json";

if (!file_exists($jsonFile)) {
    file_put_contents($jsonFile, "[]");
}

$data = json_decode(file_get_contents($jsonFile), true);

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$newUser = [
    "name" => $name,
    "email" => $email,
    "password" => $hashedPassword
];

$data[] = $newUser;

file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT));

header("Location: registration.php?success=1");
exit;
?>
