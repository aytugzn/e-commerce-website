<?php
session_start();

include('index-components/navbar.php');
include 'database/db.php';
?>

<div class="shoppingcart-container">
    <?php
    if (empty($_SESSION['cart'])) {

        echo "<p style='text-align:center;'>Sepetinizde hiç ürün bulunmuyor.</p>";
    } else {

        $grandTotal = 0;

        echo "<table>";
        echo "<tr>
                <th><label>Ürün</label></th>
                <th><label>Ürün Adı</label></th>
                <th><label>Fiyat</label></th>
                <th><label>Miktar</label></th>
                <th><label>Ara Toplam</label></th>
              </tr>";

        // id(key) => quantity(value) seklinde sessiondaki itemlerin id ve adet bilgisini veriyi parcalayarak (destructure) yakaliyoruz
        foreach ($_SESSION['cart'] as $productId => $quantity) {

            $sql = "SELECT * FROM products WHERE id = " . $productId;

            $result = mysqli_query($dbConn, $sql);
            $product = mysqli_fetch_assoc($result);

            $title = $product['title'];
            $price = $product['price'];
            $imageUrl = $product['image_url'];

            $subTotal = $price * $quantity;

            $grandTotal = $grandTotal + $subTotal;

            echo "<tr class='shopping-product'>";

            echo "<td class='shopping-img-container'>
                    <a class='product-link shopping-link' href='product.php?id=" . $productId . "'> 
                        <img src='" . $imageUrl . "' class='shopping-img'/>
                    </a>
                  </td>";

            echo "<td class='shopping-title'>
                    <a class='product-link shopping-link' href='product.php?id=" . $productId . "'>" . $title . "</a>
                    <br>
                    <form method='post' style='display:inline;' action='handlers/shoppingcart-handler.php'>
                        <input type='hidden' name='product_id' value='" . $productId . "'>
                        <input type='hidden' name='action' value='remove'>
                        <button type='submit' class='shopping-remove'>Kaldır</button>
                    </form>
                  </td>";

            echo "<td>" . $price . " ₺</td>";

            echo "<td>
                    <div class='quantity-handler'>
                        
                        <form method='post' action='handlers/shoppingcart-handler.php'>
                            <input type='hidden' name='product_id' value='" . $productId . "'>
                            <input type='hidden' name='action' value='decrease'>
                            <button type='submit' class='btn'>-</button>
                        </form>

                        <span>" . $quantity . "</span>

                        <form method='post' action='handlers/shoppingcart-handler.php'>
                            <input type='hidden' name='product_id' value='" . $productId . "'>
                            <input type='hidden' name='action' value='increase'>
                            <button type='submit' class='btn'>+</button>
                        </form>
                    </div>
                  </td>";

            echo "<td>" . $subTotal . " ₺</td>";

            echo "</tr>";
        }

        echo "</table>";

        echo "<form method='POST' action='checkout.php' class='total'>";
        echo "<p class='product-price'>Genel Toplam: " . $grandTotal . " ₺</p>";
        echo "<button class='btn btn-checkout'><span>Sepeti Onayla</span></button>";
        echo "</form>";
    }
    ?>
</div>