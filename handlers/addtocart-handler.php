<?php
session_start();

include('../database/db.php');

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {

    $product_id = $_POST['product_id'];

    if (isset($_POST['return_url'])) {
        $return_url = $_POST['return_url'];
    } else {
        $return_url = '../index.php';
    }

    if ($product_id > 0) {

        $sql = "SELECT stock FROM products WHERE id = $product_id";
        $result = mysqli_query($dbConn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $product_stock = mysqli_fetch_assoc($result);
            $db_stock = $product_stock['stock'];

            if (isset($_SESSION['cart'][$product_id])) {
                $current_cart_qty = $_SESSION['cart'][$product_id];
            } else {
                $current_cart_qty = 0;
            }

            if (($current_cart_qty + 1) <= $db_stock) {

                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id]++;
                } else {
                    $_SESSION['cart'][$product_id] = 1;
                }

                if (isset($_POST['checkout'])) {
                    header('Location: ../checkout.php');
                } else if ($return_url == '../index.php') {
                    header('Location: ../index.php');
                } else {
                    header('Location: ' . $return_url . '&status=added');
                }
            } else {
                if ($return_url == '../index.php') {
                    header('Location: ../index.php');
                } else {
                    header('Location: ' . $return_url . '&error=nostock');
                }
            }
        } else {
            header('Location: ../index.php');
        }
        exit;
    } else {
        header('Location: ../index.php');
        exit;
    }
}
