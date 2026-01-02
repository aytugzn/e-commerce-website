<?php
session_start();
include('../database/db.php');

unset($_SESSION['password_error']);
unset($_SESSION['phone_error']);
unset($_SESSION['register_error']);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $has_error = false;

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone_number'];

    $password = $_POST['password_reg'];
    $password_repeat = $_POST['password_regre'];

    if ($password !== $password_repeat) {
        $_SESSION['password_error'] = "Şifreler Eşleşmiyor";
        $has_error = true;
    }

    if (strlen($phone) !== 11) {
        $_SESSION['phone_error'] = "Telefon 11 Haneli Olmalı";
        $has_error = true;
    }

    if ($has_error) {
        header("Location: ../account.php?form=register");
        exit();
    }

    $sql = "INSERT INTO users (first_name, last_name, email, password, phone_number) 
            VALUES ('$first_name', '$last_name', '$email', '$password', '$phone')";

    $is_added = mysqli_query($dbConn, $sql);

    if ($is_added) {
        header("Location: ../account.php?form=login");
        exit();
    } else {
        $_SESSION['register_error'] = "Kayıt Başarısız";
        header("Location: ../account.php?form=register");
        exit();
    }
} else {
    header("Location: ../index.php");
    exit();
}
