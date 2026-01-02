<?php
session_start();
include('../database/db.php');

if (empty($_SESSION['cart'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_id = $_SESSION['user_id'];

    $full_name = $_POST['fullname'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $address = $_POST['address'];

    $full_address = "Alıcı: $full_name | Tel: $phone | Adres: $city - $address";

    $order_code = "ORD-" . rand(10000000000, 99999) . "-" . rand(100, 999);


    // session'daki tum ürünlerin key'lerini yakalamak icin (array_keys) kullandim 
    $product_ids = array_keys($_SESSION['cart']);
    $product_count = count($product_ids);

    $grand_total = 0;

    for ($i = 0; $i < $product_count; $i++) {

        // ürünler dizisinden $i'inci indexteki key'i yakaliyoruz ve bunu id degiskenine atiyoruz
        $id = $product_ids[$i];
        //artik id degiskeni session'daki key degerimiz oldugu icin key'i yazarak value'yu (adet miktarı) yakalayabiliriz
        $qty = $_SESSION['cart'][$id];

        $sql = "SELECT * FROM products WHERE id = $id";
        $result = mysqli_query($dbConn, $sql);
        $product = mysqli_fetch_assoc($result);

        $grand_total = $grand_total + ($product['price'] * $qty);
    }

    $sql = "INSERT INTO orders (user_id, order_code, total_amount, shipping_address, order_date) 
                   VALUES ('$user_id', '$order_code', '$grand_total', '$full_address', NOW())";

    $is_added = mysqli_query($dbConn, $sql);

    if ($is_added) {

        //son sorguda otomatik olusturulup arttırılan siparis id sini yakalıyoruz ve daha sonra order_items tablosunda kullanıyoruz (tabloları birbirine baglamak icin onemli)
        $new_order_id = mysqli_insert_id($dbConn);

        for ($i = 0; $i < $product_count; $i++) {

            $id = $product_ids[$i];
            $qty = $_SESSION['cart'][$id];

            $product_sql = "SELECT * FROM products WHERE id = $id";
            $product_result = mysqli_query($dbConn, $product_sql);
            $product = mysqli_fetch_assoc($product_result);

            $price = $product['price'];

            $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) 
                             VALUES ('$new_order_id', '$id', '$qty', '$price')";
            mysqli_query($dbConn, $item_sql);

            $stock_sql = "UPDATE products SET stock = stock - $qty WHERE id = $id";
            mysqli_query($dbConn, $stock_sql);
        }

        unset($_SESSION['cart']);
        header("Location: ../success.php?order_code=$order_code");
        exit;
    } else {
        echo "Sipariş Hatası";
    }
} else {
    header("Location: ../index.php");
    exit;
}
