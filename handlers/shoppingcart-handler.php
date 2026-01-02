<?php
session_start();

include '../database/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {

    $product_id = $_POST['product_id'];
    $action = $_POST['action'];

    if ($action == 'remove') {
        unset($_SESSION['cart'][$product_id]);
    } elseif ($action == 'increase') {
        $stock_query = mysqli_query($dbConn, "SELECT stock FROM products WHERE id = $product_id");
        $product_stock = mysqli_fetch_assoc($stock_query);
        $current_db_stock = $product_stock['stock'];

        if (isset($_SESSION['cart'][$product_id]) && $_SESSION['cart'][$product_id] < $current_db_stock) {
            $_SESSION['cart'][$product_id]++;
        }
    } elseif ($action == 'decrease') {
        if ($_SESSION['cart'][$product_id] > 1) {
            $_SESSION['cart'][$product_id]--;
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
    }

    header("Location: ../shoppingcart.php");
    exit;
}
