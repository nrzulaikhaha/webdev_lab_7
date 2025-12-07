<?php
// Connect to database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Lab_7";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$matric_value = isset($_POST['matric']) ? $_POST['matric'] : "";
$name_value = isset($_POST['name']) ? $_POST['name'] : "";
$role_value = isset($_POST['role']) ? $_POST['role'] : "";

$password_error = "";
$confirm_error = "";
$general_error = "";

// Form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $pass = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $role = $_POST['role'];

    // CHECK: Account already exists
    $check_sql = "SELECT * FROM users WHERE matric='$matric'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        echo "<script>alert('Account already exists! ❌ '); window.location.href='user_registration.php';</script>";
        exit;
    }

    // CHECK: Password not matching (NO POPUP)
    if ($pass !== $confirm) {
        $password_error = "❌ Passwords do not match.";
        $confirm_error = "❌ Passwords do not match.";
    }

    // If errors exist, DO NOT insert
    if ($password_error !== "" || $confirm_error !== "") {
        $general_error = "Please fix the errors below.";
    } else {

        // Hash password
        $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

        // Insert query
        $sql = "INSERT INTO users (matric, name, password, role)
                VALUES ('$matric', '$name', '$hashedPassword', '$role')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Registration successful! Please login.'); window.location.href='login.php';</script>";
            exit;
        } else {
            echo "<script>alert('Error: " . $conn->error . "'); window.location.href='user_registration.php';</script>";
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
<title>User Registration</title>
<style>
    body { font-family: Arial; margin: 40px; }

    input, select { width: 100%; padding: 10px; margin-top: 10px; }

    .submit-button {
        display: block;
        margin-left: auto;
        margin-right: auto;
        background-color: #04AA6D;
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 4px;
    }

    label { text-align: left; display: block; }

    .input-error {
        border: 2px solid red !important;
    }

    .error-text {
        color: red;
        font-size: 14px;
        text-align: left;
        margin-left: 5px;
        margin-top: 5px;
    }
</style>
</head>

<body>

<h2 style="text-align: center;">User Registration</h2>

<div style="
    width: 350px;
    margin: 0 auto;
    padding: 25px;
    border: 2px solid #000;
    border-radius: 10px;
    background: #f7f7f7;
    text-align: center;
">

<form action="user_registration.php" method="POST">

    <!-- Matric -->
    <div style="text-align: left; margin-left: 10px;">
            <label><b>Matric</b></label>
        </div>
    <input type="text" name="matric"
           value="<?= htmlspecialchars($matric_value) ?>"
           required style="width: 90%; padding: 8px; margin-top:5px;">
    <br><br>

    <!-- Name -->
    <div style="text-align: left; margin-left: 10px;">
            <label><b>Name</b></label>
        </div>
    <input type="text" name="name"
           value="<?= htmlspecialchars($name_value) ?>"
           required style="width: 90%; padding: 8px; margin-top:5px;">
    <br><br>

    <!-- Password -->
    <div style="text-align: left; margin-left: 10px;">
            <label><b>Password</b></label>
        </div>
    <input type="password" name="password"
           class="<?= $password_error ? 'input-error' : '' ?>"
           required style="width: 90%; padding: 8px; margin-top:5px;">
    <div class="error-text"><?= $password_error ?></div>
    <br>

    <!-- Confirm Password -->
    <div style="text-align: left; margin-left: 10px;">
            <label><b>Confirm Password</b></label>
        </div>
    <input type="password" name="confirm_password"
           class="<?= $confirm_error ? 'input-error' : '' ?>"
           required style="width: 90%; padding: 8px; margin-top:5px;">
    <div class="error-text"><?= $confirm_error ?></div>
    <br>

    <!-- Role -->
    <div style="text-align: left; margin-left: 10px;">
            <label><b>Role</b></label>
        </div>
    <select name="role" required>
        <option value="">-- Select Role --</option>
        <option value="student" <?= $role_value == "student" ? "selected" : "" ?>>Student</option>
        <option value="lecturer" <?= $role_value == "lecturer" ? "selected" : "" ?>>Lecturer</option>
    </select>
    <br><br>

    <button class="submit-button" type="submit">Register</button>
    <br><br>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</form>

</div>

</body>
</html>
