<?php
session_start();
include 'database/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: account.php?redirect=checkout");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$totalPrice = 0;

// id(key) => quantity(value) seklinde sessiondaki itemlerin id ve adet bilgisini veriyi parcalayarak (destructure) yakaliyoruz
foreach ($_SESSION['cart'] as $id => $quantity) {

    $sql = "SELECT price FROM products WHERE id = $id";
    $result = mysqli_query($dbConn, $sql);
    $product = mysqli_fetch_assoc($result);

    $totalPrice = $totalPrice + ($product['price'] * $quantity);
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="./assets/payment.png">
    <link rel='stylesheet' href="assets/checkout.css" />
    <title>Ödeme Sayfası</title>
</head>

<body>

    <div class="checkout-container">

        <div class="form-section">
            <h2>Teslimat ve Ödeme</h2>

            <form action="handlers/payment-handler.php" method="POST">

                <label>Ad Soyad</label>
                <input type="text" name="fullname" required placeholder="Örn: Ahmet Yılmaz">

                <div class="inputs">
                    <div class="input-items">
                        <label>Telefon</label>
                        <input type="text" name="phone" required placeholder="05XX XXX XX XX">
                    </div>
                    <div class="input-items">
                        <label>Şehir</label>
                        <input type="text" name="city" required placeholder="İstanbul">
                    </div>
                </div>

                <label>Açık Adres</label>
                <textarea name="address" required placeholder="Mahalle, sokak, kapı no..."></textarea>

                <br>
                <h2>Kart Bilgileri</h2>

                <label>Kart Üzerindeki İsim</label>
                <input type="text" placeholder="AD SOYAD">

                <label>Kart Numarası</label>
                <input type="text" placeholder="0000 0000 0000 0000" maxlength="19">

                <div class="inputs">
                    <div class="input-items">
                        <label>Son Kullanma</label>
                        <input type="text" placeholder="AA/YY" maxlength="5">
                    </div>
                    <div class="input-items">
                        <label>CVV</label>
                        <input type="text" placeholder="123" maxlength="3">
                    </div>
                </div>

                <button type="submit" class="btn-pay">
                    <?php echo $totalPrice; ?> TL Öde ve Bitir
                </button>
            </form>
        </div>

        <div class="summary-section">
            <h2>Sipariş Özeti</h2>
            <div class="items-scroll-box">
                <?php
                foreach ($_SESSION['cart'] as $id => $quantity) {

                    $sql = "SELECT * FROM products WHERE id = $id";
                    $result = mysqli_query($dbConn, $sql);
                    $product = mysqli_fetch_assoc($result);

                    $title = $product['title'];
                    $image = $product['image_url'];
                    $price = $product['price'];

                    $itemTotal = $price * $quantity;

                    echo "
                    <div class='summary-item'>
                        <img src='$image' alt='Ürün'>
                        <div class='item-info'>
                            <div class='item-name'>$title</div>
                            <div class='item-qty'>$quantity Adet</div>
                        </div>
                        <div class='item-price'>
                            $itemTotal ₺
                        </div>
                    </div>";
                }
                ?>
            </div>
            <div class="total-box">
                Toplam: <?php echo $totalPrice; ?> ₺
            </div>
        </div>

    </div>

</body>

</html>