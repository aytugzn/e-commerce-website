<?php session_start(); ?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Sipariş Başarılı</title>
    <link rel='stylesheet' href='assets/success.css' />
    <link rel='icon' type="image/png" href="./assets/green_checkmark_icon.png">
</head>

<body>

    <div class="card">
        <img src='./assets/green_checkmark_icon.png' />
        <h1>Siparişiniz Alındı!</h1>
        <p>Sipariş Kodunuz:</p>
        <h2><?php echo $_GET['order_code']; ?></h2>

        <p>Siparişiniz hazırlanıp kargoya verilecektir.</p>

        <a href="index.php" class="btn">Alışverişe Devam Et</a>
    </div>

</body>

</html>