<?php
include "db.php";

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$mobile = trim($_POST['mobile']);
$course = trim($_POST['course']);

$errors = [];

// Validation
if (empty($name)) {
    $errors[] = "Name is required";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email";
}

if (!preg_match("/^[0-9]{10}$/", $mobile)) {
    $errors[] = "Mobile must be 10 digits";
}

if (empty($course)) {
    $errors[] = "Course is required";
}

// Show errors
if (!empty($errors)) {
    foreach ($errors as $e) {
        echo $e . "<br>";
    }
    exit();
}

// Insert into database
$stmt = $conn->prepare("INSERT INTO students (name, email, mobile, course) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $mobile, $course);

if ($stmt->execute()) {
    echo "Registration successful";
} else {
    echo "Error occurred";
}

$stmt->close();
$conn->close();
?>