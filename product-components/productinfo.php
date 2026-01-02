<div class='productinfo-wrapper'>
    <?php
    if ($product) {

        $id = $product['id'];
        $title = $product['title'];
        $category = $product['category_name'];
        $stock = $product['stock'];
        $price = $product['price'];
        $image = $product['image_url'];

        echo "
        <div class='productinfo-img'>
            <img src='$image'/>
        </div>
        
        <div class='productinfo-content'>
            <div class='content-wrapper'>
                <p class='product-title'>$title</p>
                <label class='productinfo-category'>$category</label>
                <label class='product-stock'>$stock adet</label>
                <p class='product-price'>$price ₺</p>
            </div>";
    ?>

        <div class='status-btn-container'>
            <?php
            if (isset($_GET['error']) && $_GET['error'] == 'nostock') {
                echo "<div class='nostock'>
                            ❌ Stok yetersiz! Ürün sepete eklenemedi.
                          </div>";
            }

            if (isset($_GET['status']) && $_GET['status'] == 'added') {
                echo "<div class='added'>
                            ✅ Ürün başarıyla sepete eklendi.
                          </div>";
            }
            ?>

            <div class='button-wrapper'>

                <form action='handlers/addtocart-handler.php' method='POST' class='addcart-form'>
                    <input type='hidden' name='product_id' value='<?php echo $id; ?>'>
                    <input type='hidden' name='return_url' value='../product.php?id=<?php echo $id; ?>'>
                    <input type='hidden' name='checkout' value='1'> <button type='submit' class='btn btn-checkout'>
                        <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-bag-check' viewBox='0 0 16 16'>
                            <path fill-rule='evenodd' d='M10.854 8.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708 0' />
                            <path d='M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z' />
                        </svg>
                        <span>Şimdi Al</span>
                    </button>
                </form>

                <form action='handlers/addtocart-handler.php' method='POST' class='addcart-form'>
                    <input type='hidden' name='product_id' value='<?php echo $id; ?>'>
                    <input type='hidden' name='return_url' value='../product.php?id=<?php echo $id; ?>'>

                    <button type='submit' class='btn btn-addcart'>
                        <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-bag-check' viewBox='0 0 16 16'>
                            <path fill-rule='evenodd' d='M10.854 8.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708 0' />
                            <path d='M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z' />
                        </svg>
                        <span>Sepete Ekle</span>
                    </button>
                </form>

            </div>
        </div>
</div>
<?php
    } else {
        echo "<label class='fallback'>Ürün bulunamadı..</label>";
    }
?>
</div>