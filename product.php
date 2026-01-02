<?php
session_start();

include('index-components/navbar.php');
include('database/db.php');

$product = null;
$relatedItemsResult = null;
$errorMessage = null;

if (isset($_GET['id'])) {

    $id = $_GET['id'];
    $sql = "SELECT products.*, categories.name AS category_name 
            FROM products 
            JOIN categories ON products.category_id = categories.id 
            WHERE products.id = $id";

    $result = mysqli_query($dbConn, $sql);

    $product = mysqli_fetch_assoc($result);

    if ($product) {

        $categoryId = $product['category_id'];

        $sqlRelated = "SELECT * FROM products 
                       WHERE category_id = $categoryId 
                       AND id != $id ";

        $relatedItemsResult = mysqli_query($dbConn, $sqlRelated);
    } else {
        $errorMessage = "Aradığınız ürün bulunamadı.";
    }
} else {
    $errorMessage = "Bir ürün ID'si belirtilmedi.";
}
?>

<?php
if ($product) {
    echo "<div class='productinfo-php'>";

    include('product-components/productinfo.php');
    include('product-components/recommended.php');

    echo "</div>";
} else {
    echo "<div class='fallback'>
            <label>
                <h3>Bir Hata Oluştu</h3>
                <p>" . $errorMessage . "</p>
            </label>
          </div>";
}
?>