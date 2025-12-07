<?php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Lab_7";

$conn = new mysqli($servername, $username, $password, $dbname);

$error = "";  
$matric_error = "";
$password_error = "";

$matric_value = isset($_POST['matric']) ? $_POST['matric'] : "";
$password_value = isset($_POST['password']) ? $_POST['password'] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = $_POST['matric'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric = '$matric'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($pass, $user['password'])) {

            $_SESSION['matric'] = $matric;

            echo "<script>
                    alert('Login Successful!');
                    window.location.href = 'display_register.php';
                  </script>";
            exit();

        } else {
            // Wrong password
            $password_error = "❌ Invalid password.";
            $error = "Login failed. Please check your details.";
        }

    } else {
        // Matric not found
        $matric_error = "❌ Invalid matric.";
        $error = "Login failed. Please check your details.";
    }
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <style>
        body { 
            font-family: Arial; 
            margin: 40px; 
        }
        button { 
            padding: 10px; 
            width: 100%; margin-top: 15px; 
        }

        .submit-button {
            display: block; /* Required for margin auto to work */
            margin-left: auto;
            margin-right: auto;
            background-color: #04AA6D; /* A shade of green */
            color: white; /* Optional: set text color to white for contrast */
            border: none; /* Optional: remove default border */
            padding: 10px 24px; /* Optional: adjust padding */
            border-radius: 4px; /* Optional: add rounded corners */
        }
        .input-error {
            border: 2px solid red !important;
        }
        .error-text {
            color: red;
            font-size: 14px;
            text-align: left;
            margin-left: 10px;
        }


    </style>
</head>
<body>

<h2 style="text-align: center;" >Login Account</h2>

<!-- LOGIN FORM -->
<div style="
    width: 350px;
    margin: 0 auto;
    padding: 25px;
    border: 2px solid #000;
    border-radius: 10px;
    background: #f7f7f7;
    text-align: center;
">

    <form method="POST" action="">

    <!-- Matric -->
    <div style="text-align: left; margin-left: 10px;">
            <label><b>Matric</b></label>
        </div>
    <input type="text" name="matric"
           value="<?php echo htmlspecialchars($matric_value); ?>"
           class="<?php echo ($matric_error ? 'input-error' : ''); ?>"
           style="width: 90%; padding: 8px; margin-top:5px;"
           required>
    <div class="error-text"><?php echo $matric_error; ?></div>
    <br>

    <!-- Password -->
    <div style="text-align: left; margin-left: 10px;">
            <label><b>Password</b></label>
        </div>
    <input type="password" name="password"
           value="<?php echo htmlspecialchars($password_value); ?>"
           class="<?php echo ($password_error ? 'input-error' : ''); ?>"
           style="width: 90%; padding: 8px; margin-top:5px;"
           required>
    <div class="error-text"><?php echo $password_error; ?></div>
    <br>

    <button class="submit-button" type="submit">Login</button>

    <!-- Main error box -->
    <?php if ($error != "") { ?>
        <div style="
            margin-top:15px;
            padding:10px;
            border:1px solid red;
            color:red;
            background:#ffe8e8;
            border-radius:5px;
            ">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <br>
    <p>Don't have an account? 
        <a href="user_registration.php">Register here</a>
    </p>

</form>



</div>



</body>
</html>
