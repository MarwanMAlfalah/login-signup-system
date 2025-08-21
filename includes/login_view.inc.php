<?php

declare(strict_types=1);

function output_username() {
    if(isset($_SESSION['user_id'])){
        echo '<div class="welcome">Welcome, <span class="username-highlight">' . 
        htmlspecialchars($_SESSION["user_username"]) . '</span>!</div>';
    } else {
        echo '<div style="color:red;margin-top:10px">You are not logged in!</div>';
    }
}

function check_login_errors() {
    if(isset($_SESSION['errors_login'])) {
        echo '<div class="message error">';
        $errors = $_SESSION['errors_login'];

        echo "<br>";

        foreach ($errors as $error) {
            echo htmlspecialchars($error) . "<br>";
        }
        echo '</div>';
        unset($_SESSION['errors_login']);
    } else if (isset($_GET["login"]) && $_GET["login"] === "success")
    {
        echo '<div class="message success">Login Successful!</div>';
    }
}