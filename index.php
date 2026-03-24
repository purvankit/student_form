<?php
include "db.php";

$errors = [];
$success = "";

// Default values (to retain input)
$name = $email = $mobile = $course = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $course = trim($_POST['course']);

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

    // If no errors → insert
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO students (name, email, mobile, course) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $mobile, $course);

        if ($stmt->execute()) {
            $success = "Registration successful!";
            // Clear form after success
            $name = $email = $mobile = $course = "";
        } else {
            $errors[] = "Database error occurred";
        }

        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
        }

        label {
            margin-top: 10px;
            display: block;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 6px;
        }

        .error {
            background: #ffe6e6;
            color: #cc0000;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
        }

        .success {
            background: #e6ffe6;
            color: #006600;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="form-container">
    <h2>Student Registration</h2>

    <!-- Error display -->
    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $e): ?>
                <?php echo $e . "<br>"; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Success message -->
    <?php if ($success): ?>
        <div class="success">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">

        <label>Email</label>
        <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">

        <label>Mobile</label>
        <input type="text" name="mobile" value="<?php echo htmlspecialchars($mobile); ?>">

        <label>Course</label>
        <input type="text" name="course" value="<?php echo htmlspecialchars($course); ?>">

        <button type="submit">Register</button>

    </form>
</div>

</body>
</html>