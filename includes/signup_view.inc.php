<?php
declare(strict_types=1);

function signup_inputs() {
    $data   = $_SESSION['signup_data']    ?? [];
    $errors = $_SESSION['errors_signup']  ?? [];

    $username = isset($data['username']) && empty($errors['username_taken'])
              ? htmlspecialchars($data['username']) : '';

    $email    = isset($data['email']) &&
                empty($errors['email_taken']) &&
                empty($errors['invalid_email'])
              ? htmlspecialchars($data['email']) : '';

    echo '<input type="text" name="username" placeholder="Username" value="'.$username.'">';
    echo '<input type="password" name="pwd" placeholder="Password">';
    echo '<input type="email" name="email" placeholder="Email" value="'.$email.'">';
}

/**function signup_inputs() {
    if(isset($_SESSION["signup_data"]["username"]) && !isset
    ($_SESSION["errors_signup"]["username_taken"])) {
        echo '<input type="text" name="username" placeholder="Username" 
        value="' . $_SESSION["signup_data"]["username"] . '">';
    } else {
        echo '<input type="text" name="username" placeholder="Username">';
    }
    echo '<input type="password" name="pwd" placeholder="Password">';

    if(isset($_SESSION["signup_data"]["email"]) && !isset($_SESSION
    ["errors_signup"]["email_used"]) && !isset($_SESSION
    ["errors_signup"]["invalid_email"])) {
        echo '<input type="email" name="email" placeholder="Email" 
        value="' . $_SESSION["signup_data"]["email"] . '">';
    } else {
        echo '<input type="email" name="email" placeholder="Email">';
    }
}**/

function check_signup_errors() {
    if (!empty($_SESSION['errors_signup'])) {
        echo '<div class="message error">';
        foreach ($_SESSION['errors_signup'] as $error) {
            echo htmlspecialchars($error) . '<br>';
        }
        echo '</div>';
        unset($_SESSION['errors_signup']);
    } elseif (isset($_GET['signup']) && $_GET['signup'] === 'success') {
        echo '<div class="message success">Signup Successful!</div>';
    }
}