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

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// STEP 2: Retrieve matric, name, role
$sql = "SELECT matric, name, role FROM users ORDER BY matric ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Users</title>
    <style>
        body { 
            font-family: Arial; 
            margin: 40px; 
        }
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 30px auto;
            text-align: center;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            font-size: 18px;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        td {
            text-align: left;
        }
        a.action-link {
            text-decoration: none;
            margin-right: 10px;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
        }
        a.update { background-color: #04AA6D; } /* green */
        a.delete { background-color: #f44336; } /* red */
    </style>
    <script>
        function confirmDelete(matric) {
            return confirm("Are you sure you want to delete user " + matric + "?");
        }
    </script>
</head>
<body>

<h2 style="text-align: center;">Registered Users</h2>

<table>
    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Level</th>
        <th>Action</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

            echo "<tr>
                    <td>{$row['matric']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['role']}</td>
                    <td>
                        <a class='action-link update' href='update_user.php?matric={$row['matric']}'>Update</a>
                        <a class='action-link delete' href='delete_user.php?matric={$row['matric']}' onclick='return confirmDelete(\"{$row['matric']}\");'>Delete</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4' style='text-align:center;'>No users found.</td></tr>";
    }
    ?>
</table>

</body>
</html>

<?php
$conn->close();
?>
