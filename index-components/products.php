<main class="products-container">
  <?php
  if ($products && mysqli_num_rows($products) > 0) {
    while ($product = mysqli_fetch_array($products)) {

      echo '<a href="product.php?id=' . $product['id'] . '" class="product-link">
                <div class="product-card">
                <form action="handlers/addtocart-handler.php" method="POST" style="display: inline;">
                <input type="hidden" name="return_url" value="../index.php">
                <input type="hidden" name="product_id" value="' . $product['id'] . '" />
                  <button class="cart-button" data-id="' . $product['id'] . '" type="submit">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="16"
                      height="16"
                      fill="currentColor"
                      class="bi bi-cart4"
                      viewBox="0 0 16 16"
                    >
                      <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l.5 2H5V5zM6 5v2h2V5zm3 0v2h2V5zm3 0v2h1.36l.5-2zm1.11 3H12v2h.61zM11 8H9v2h2zM8 8H6v2h2zM5 8H3.89l.5 2H5zm0 5a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0" />
                    </svg>
                  </button>
                  </form>
                  <img src="' . $product['image_url'] . '" class="product-image" loading="lazy"/>
                  <div class="product-info">
                    <h3 class="product-name">' . $product['title'] . '</h3>
                    <p class="product-stock">' . $product['stock'] . ' adet</p>
                    <p class="product-price">
                      ' . $product['price'] . '₺
                      
                    </p>
                  </div>
                </div>
              </a>';
    }
  } else {
    echo "<label class='fallback'>Ürün Bulunamadı..</label>";
  }
  ?>
</main>