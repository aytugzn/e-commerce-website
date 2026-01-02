<?php
session_start();
include('../database/db.php');

unset($_SESSION['login_error']);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, password, role FROM users WHERE email = '$email' AND password = '$password'";

    $result = mysqli_query($dbConn, $sql);

    $user = mysqli_fetch_assoc($result);

    if ($user) {

        $_SESSION['loggedin'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];

        if (isset($_POST['redirect']) && $_POST['redirect'] == 'checkout') {
            header("Location: ../checkout.php");
        } else if ($user['role'] === 'admin') {
            header("Location: ../admin.php");
        } else {
            header("Location: ../index.php");
        }
        exit();
    } else {
        $_SESSION['login_error'] = "Hatalı Giriş";

        header("Location: ../account.php");
        exit();
    }
} else {
    header("Location: ../index.php");
    exit();
}
