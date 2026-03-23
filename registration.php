<?php
session_start();
include("./config.php");

if(isset($_POST['button'])){

    if($_POST['button'] == "register"){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $insert = $connection->query("INSERT INTO `users` (`name`, `email`, `password`) VALUES ('$name', '$email', '$password')");

        if($insert){
            header("Location: login.php");
            exit;
        }else{
            $error = "User registration failed";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <style>
        body{
            text-align: center;
        }
        input{
            padding: 12px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button{
            padding: 8px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover{
            background-color: #45a049;
        }

        h2{
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Registration</h2>
    <form action="" method="post">
        <input type="text" name="name" placeholder="Enter the name">
        <br>
        <br>
        <input type="email" name="email" placeholder="Enter the email">
        <br>
        <br>
        <input type="password" name="password" placeholder="Enter the password">
        <br>
        <br>
        <button name="button" value="register">Register</button>
    </form>

    <?php
    if(isset($error)){
        echo "<br>";
        echo $error;
    }
    ?>

    <br>
    <br>
    <p>Already have an account? <a href="login.php">Login here</a></p>

</body>
</html>