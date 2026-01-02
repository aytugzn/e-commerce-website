<?php
session_start();
include 'database/db.php';
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Gelen Siparişler</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Dancing+Script:wght@400..700&family=Karla:ital,wght@0,200..800;1,200..800&family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='./assets/main.css' />
    <link rel="icon" type="image/png" href="./assets/logo.png">

</head>

<body>

    <div class='logo logo-admin'>
        <a href='/php_e-commerce/admin.php' draggable="false">
            <img class='logo-img' src='./assets/logo.png' />
        </a>
        <h1>Gelen Siparişler</h1>
    </div>

    <div class="admin-nav">
        <a href="index.php" class="btn btn-user btn-admin"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-return-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M14.5 1.5a.5.5 0 0 1 .5.5v4.8a2.5 2.5 0 0 1-2.5 2.5H2.707l3.347 3.346a.5.5 0 0 1-.708.708l-4.2-4.2a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 8.3H12.5A1.5 1.5 0 0 0 14 6.8V2a.5.5 0 0 1 .5-.5" />
            </svg><span class="navbar-text">Siteye Dön</span></a>
        <a href="admin.php" class="btn btn-search btn-admin">Ürünler & Kategoriler</a>
        <a href="orders.php" class="btn btn-search btn-admin">Gelen Siparişler</a>
    </div>


    <table class="orders-table">
        <tr>
            <th>Sipariş Kodu</th>
            <th>Tarih</th>
            <th>Teslimat Bilgileri</th>
            <th>Satın Alınan Ürünler</th>
            <th>Toplam Tutar</th>
        </tr>

        <?php
        $sql = "SELECT * FROM orders ORDER BY id DESC";
        $result = mysqli_query($dbConn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {

            while ($order = mysqli_fetch_assoc($result)) {

                $orderId = $order['id'];
                $orderCode = $order['order_code'];
                $totalAmount = $order['total_amount'];
                $date = $order['order_date'];

                $shippingRaw = $order['shipping_address'];
                $shippingFormatted = str_replace("|", "<br>", $shippingRaw);

                echo "<tr>";
                echo "<td><strong>$orderCode</strong></td>";
                echo "<td>$date</td>";
                echo "<td>$shippingFormatted</td>";


                echo "<td><div class='product-list'>";

                $itemSql = "SELECT * FROM order_items WHERE order_id = $orderId";
                $itemResult = mysqli_query($dbConn, $itemSql);

                while ($item = mysqli_fetch_assoc($itemResult)) {
                    $productId = $item['product_id'];
                    $quantity = $item['quantity'];

                    $prodSql = "SELECT title FROM products WHERE id = $productId";
                    $prodResult = mysqli_query($dbConn, $prodSql);
                    $productData = mysqli_fetch_assoc($prodResult);

                    if ($productData) {
                        $productName = $productData['title'];
                    } else {
                        $productName = "Silinmiş Ürün";
                    }

                    echo "<div class='product-item'>• $productName (x$quantity)</div>";
                }

                echo "</div></td>";

                echo "<td><strong style='color:green; font-size:1.1em;'>$totalAmount ₺</strong></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>Henüz sipariş yok.</td></tr>";
        }
        ?>
    </table>

</body>

</html>