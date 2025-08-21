<?php

    require_once "includes/config_session.inc.php";
    require_once 'includes/signup_view.inc.php';
    require_once 'includes/login_view.inc.php';


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp and Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="container">
    <?php output_username(); ?>

    <?php 
    if(!isset($_SESSION['user_id'])){ ?>
        <form action="includes/login.inc.php" method="post">
            <input type="text" name="username" placeholder="Username">
            <input type="password" name="pwd" placeholder="Password">
            <button type="submit" name="submit">Login</button>
        </form>
    <?php } ?>
    
    <?php
        check_login_errors();
    ?>

    <form action="includes/signup.inc.php" method="post">
        <?php
            signup_inputs();
        ?>
        <button>Signup</button>

    </form>

    <?php
        check_signup_errors();
    ?>

    <form action="includes/logout.inc.php" method="post"> 
        <br>       
        <button>Logout</button>

    </form>

</body>
</html>