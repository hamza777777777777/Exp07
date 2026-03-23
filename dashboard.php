<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$email = $_SESSION['email'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body{
            text-align: center;
        }
        h2{
            text-align: center;
        }
        button{
            padding: 8px 20px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover{
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <h2>Dashboard</h2>

    <p>Welcome, <?php echo $user; ?></p>
    <p>Email: <?php echo $email; ?></p>

    <?php
    if(isset($_COOKIE['user'])){
        echo "<p>Cookie: " . $_COOKIE['user'] . "</p>";
    }
    ?>

    <br>
    <a href="logout.php"><button>Logout</button></a>

</body>
</html>