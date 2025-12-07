<?php

session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

// STEP 1: Connect to database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Lab_7";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// STEP 2: Check if matric is provided
if (!isset($_GET['matric'])) {
    header("Location: display_register.php");
    exit;
}

$matric = $_GET['matric'];

// STEP 3: Retrieve existing user data
$sql = "SELECT * FROM users WHERE matric='$matric'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "User not found.";
    exit;
}

$user = $result->fetch_assoc();
$message = "";

// STEP 4: Handle form submission (NO PASSWORD UPDATE)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql_update = "UPDATE users 
                   SET name='$name', role='$role'
                   WHERE matric='$matric'";

    if ($conn->query($sql_update) === TRUE) {
        header("Location: display_register.php");
        exit;
    } else {
        $message = "<p style='color:red; text-align:center;'>Error updating user: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .form-box {
            width: 350px;
            margin: 0 auto;
            padding: 25px;
            border: 2px solid #000;
            border-radius: 10px;
            background: #f7f7f7;
            text-align: center;
        }
        label {
            display: block;
            text-align: left;
            margin-left: 10px;
            font-weight: bold;
        }
        input, select {
            width: 90%;
            padding: 8px;
            margin-top: 5px;
        }
        .btn {
            padding: 10px 20px;
            margin-top: 15px;
            width: 45%;
            cursor: pointer;
            border: none;
            border-radius: 5px;
        }
        .update-btn { 
            background-color: #04AA6D; 
            color: white; 
        }
        .cancel-btn { 
            background-color: #d9534f; 
            color: white; 
        }
        h2 { 
            text-align: center; 
        }
        .btn-box { 
            display: flex; 
            justify-content: space-between; 
            gap: 10px;
            margin-top: 15px;
        }
        .btn-link {
            text-decoration: none;
            display: inline-block;
            text-align: center;
            padding: 10px 20px;
            width: 45%;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h2>Update User</h2>

<?php echo $message; ?>

<div class="form-box">
<form method="POST" action="">
    <label>Matric Number</label>
    <input type="text" value="<?php echo $user['matric']; ?>" disabled>

    <label>Name</label>
    <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

    <label>Access Level</label>
    <select name="role" required>
        <option value="student" <?php if($user['role']=='student') echo 'selected'; ?>>Student</option>
        <option value="lecturer" <?php if($user['role']=='lecturer') echo 'selected'; ?>>Lecturer</option>
    </select>

    <div class="btn-box">
    <button class="btn update-btn" type="submit">Update</button>

    <a href="display_register.php" class="btn cancel-btn btn-link">Cancel</a>
</div>

</form>
</div>

</body>
</html>

<?php
$conn->close();
?>
