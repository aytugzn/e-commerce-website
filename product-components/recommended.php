<div class='recommended-wrapper'>
  <label class='recommended-title'>Benzer Ürünler</label>
  <hr />
  <div class='products-container'>
    <?php
    if ($relatedItemsResult && mysqli_num_rows($relatedItemsResult) > 0) {

      while ($item = mysqli_fetch_assoc($relatedItemsResult)) {

        $rId = $item['id'];
        $rImage = $item['image_url'];
        $rTitle = $item['title'];
        $rStock = $item['stock'];
        $rPrice = $item['price'];

        echo "
        <div class='product-card'>
            <a href='product.php?id=$rId' class='product-link'>
                <img src='$rImage' class='product-image' loading='lazy'/>
                
                <div class='product-info'>
                    <h3 class='product-name'>$rTitle</h3>
                    <p class='product-stock'>$rStock adet</p>
                    <p class='product-price'>$rPrice ₺</p>
                </div>
            </a>
        </div>";
      }
    } else {
      echo "<label class='fallback'>Benzer türde ürün bulunamadı...</label>";
    }
    ?>
  </div>
</div>