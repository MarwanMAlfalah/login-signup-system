<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
$pwd      = isset($_POST['pwd'])      ? trim((string)$_POST['pwd'])      : '';
$email    = isset($_POST['email'])    ? trim((string)$_POST['email'])    : '';

try {
    require_once __DIR__ . '/dbh.inc.php';
    require_once __DIR__ . '/signup_model.inc.php';
    require_once __DIR__ . '/signup_contr.inc.php';
    require_once __DIR__ . '/config_session.inc.php';

    // ========= #ERROR HANDLERS =========
    $errors = [];

    // 1) حقول فارغة
    if (is_input_empty($username, $pwd, $email)) {
        $errors['empty_input'] = 'Input fields cannot be empty!';
    }

    if ($email !== '' && is_email_invalid($email)) {
        $errors['invalid_email'] = 'Invalid email format!';
    }

    if ($username !== '' && is_username_taken($pdo, $username)) {
        $errors['username_taken'] = 'Username already taken!';
    }

    if ($email !== '' && !is_email_invalid($email) && is_email_registered($pdo, $email)) {
        $errors['email_taken'] = 'Email already registered!';
    }
    // ========= /ERROR HANDLERS =========

    if ($errors) {
        $_SESSION['errors_signup'] = $errors;
        $_SESSION['signup_data'] = [
            'username' => $username,
            'email'    => $email
        ];
        header('Location: ../index.php#signup');
        exit;
    }

    create_user($pdo, $username, $pwd, $email);
    $pdo = null;

    header('Location: ../index.php?signup=success#signup');
    exit;

} catch (PDOException $e) {
    die('Query failed: ' . $e->getMessage());
}
