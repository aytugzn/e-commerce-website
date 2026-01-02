<?php
session_start();
include 'database/db.php';
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Admin Paneli</title>
    <link rel="stylesheet" href="./assets/main.css" />
    <link rel="icon" type="image/png" href="./assets/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Dancing+Script:wght@400..700&family=Karla:ital,wght@0,200..800;1,200..800&family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
</head>

<body>
    <div class='logo logo-admin'>
        <a href='/php_e-commerce/admin.php' draggable="false">
            <img class='logo-img' src='./assets/logo.png' />
        </a>
        <h1><span class='yok-admin'>YOK!</span> Yönetim Paneli</h1>
    </div>

    <div class="admin-nav">
        <a href="index.php" class="btn btn-user btn-admin"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-return-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M14.5 1.5a.5.5 0 0 1 .5.5v4.8a2.5 2.5 0 0 1-2.5 2.5H2.707l3.347 3.346a.5.5 0 0 1-.708.708l-4.2-4.2a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 8.3H12.5A1.5 1.5 0 0 0 14 6.8V2a.5.5 0 0 1 .5-.5" />
            </svg><span class="navbar-text">Siteye Dön</span></a>
        <a href="admin.php" class="btn btn-search btn-admin">Ürünler & Kategoriler</a>
        <a href="orders.php" class="btn btn-search btn-admin">Gelen Siparişler</a>
    </div>

    <?php
    if (isset($_GET['edit_product'])) {
        $editId = $_GET['edit_product'];
        $sql = "SELECT * FROM products WHERE id = $editId";
        $result = mysqli_query($dbConn, $sql);
        $productToEdit = mysqli_fetch_assoc($result); 
        ?>

        <div class="edit-product">
            <h2>Ürün Güncelle</h2>
            <form class='edit-product-form' method="POST" action="admin-handlers/admin-handler.php" enctype="multipart/form-data">
                <input class='input' type="hidden" name="action" value="update_product">
                <input class='input' type="hidden" name="product_id" value="<?php echo $productToEdit['id']; ?>">

                <label>Ürün Adı</label>
                <input class='input' type="text" name="title" value="<?php echo $productToEdit['title']; ?>">

                <label>Kategori</label>
                <select class='input' name="category_id">
                    
                    <?php

                    $categoryResult = mysqli_query($dbConn, "SELECT * FROM categories");
                    while ($category = mysqli_fetch_assoc($categoryResult)) {
                        if ($category['id'] == $productToEdit['category_id']) {
                            $selected = 'selected';
                        } else {
                            $selected = '';
                        }
                        echo "<option value='" . $cat['id'] . "' $selected>" . $cat['name'] . "</option>";
                    }
                    ?>
                </select>

                <label>Stok</label>
                <input class='input' type="text" name="stock" value="<?php echo $productToEdit['stock']; ?>">
                <label>Fiyat</label>
                <input class='input' type="text" name="price" value="<?php echo $productToEdit['price']; ?>">

                <label>Mevcut Resim:</label><br>
                <img src="<?php echo $productToEdit['image_url']; ?>" width="60"><br>
                <label>Yeni Resim:</label>
                <input class='input' type="file" name="image">

                <div class='edit-btn-wrapper'>
                    <button type="submit" class="btn btn-checkout">Kaydet</button>
                    <button formaction="admin.php" class="btn btn-addcart">İptal</button>
                </div>
            </form>
        </div>

    <?php } else { ?>

        <div class="admin-container">

            <div class="admin-categories-container">
                <label class='category-header'>Kategoriler</label>
                <form method="POST" action="admin-handlers/admin-handler.php" class='admin-category-add'>
                    <input type="hidden" name="action" value="add_category">
                    <input class='input' type="text" name="category_name" placeholder="Kategori Adı" required>
                    <button type="submit" class="btn btn-checkout">Ekle</button>
                </form>


                <div class='admin-categories'>
                    <b>ID</b>
                    <b>İsim</b>
                    <b>Sil</b>
                </div>

                <?php
                $sql = "SELECT * FROM categories";
                $result = mysqli_query($dbConn, $sql);
                while ($category = mysqli_fetch_assoc($result)) {
                    echo '<div  class="admin-categories">
                        <span>' . $category['id'] . '</span>
                        <span>' . $category['name'] . '</span>
                        <span><a href="admin-handlers/admin-handler.php?delete_category=' . $category['id'] . '" class="btn btn-user"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
  <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/>
</svg></a></span>
                      </div>';
                }
                ?>
            </div>

            <div class="admin-products-container">
                <label class='category-header'>Ürünler</label>

                <form class='addproduct-container' method="POST" action="admin-handlers/admin-handler.php" enctype="multipart/form-data">
                    <h3 class='addproduct-header'>Hızlı Ürün Ekle</h3>
                    <input type="hidden" name="action" value="add_product">
                    <div class='add-product'>
                        <div class='addproduct-inputs'>
                            <input class='input' type="text" name="title" placeholder="Ürün Adı" required>

                            <input class='input' type="text" name="stock" placeholder="Stok">
                            <input class='input' type="text" name="price" placeholder="Fiyat">
                            <select class='input' name="category_id">
                                <option value="">Kategori</option>
                                <?php
                                $categoryResult2 = mysqli_query($dbConn, "SELECT * FROM categories");
                                while ($category = mysqli_fetch_assoc($categoryResult2)) {
                                    echo "<option value='" . $category['id'] . "'>" . $category['name'] . "</option>";
                                }
                                ?>
                            </select>
                            <input class='input' type="file" name="image" required>

                        </div>
                        <div class='addproduct-btn'>
                            <button type="submit" class="btn btn-checkout">Ekle</button>
                        </div>
                    </div>
                </form>

                <br>

                <form class='search-product' method="GET" action="admin.php">
                    <div class='search-input-wrapper'>
                        <label class='search-label'>Ürün Ara:</label>
                        <input class='input' type="text" name="search" placeholder="Ürün ismi girin...">
                    </div>
                    <div class='search-btn-wrapper'>
                        <button type="submit" class="btn btn-search btn-admin"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                            </svg></button>

                        <?php if (isset($_GET['search'])) {
                            echo '<a href="admin.php" class="btn btn-addcart"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
  <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
</svg></a>';
                        } ?>
                    </div>
                </form>

                <table>
                    <tr>
                        <th>Resim</th>
                        <th>Ad</th>
                        <th>Fiyat</th>
                        <th>Stok</th>
                        <th>İşlem</th>
                    </tr>
                    <?php
                    if (isset($_GET['search'])) {
                        $search = $_GET['search'];
                        $sql = "SELECT * FROM products WHERE title LIKE '%$search%' ORDER BY id DESC";
                    } else {
                        $sql = "SELECT * FROM products ORDER BY id DESC";
                    }

                    $result = mysqli_query($dbConn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($product = mysqli_fetch_assoc($result)) {
                            echo "<tr class='products-admin'>";
                            echo "<td><img class='shopping-img' src='" . $product['image_url'] . "' class='admin-img'></td>";
                            echo "<td><b>" . $product['title'] . "</b></td>";
                            echo "<td style='color: #e90c0c;'>" . $product['price'] . " ₺</td>";
                            echo "<td>" . $product['stock'] . "</td>";
                            echo "<td>
                            <a href='admin.php?edit_product=" . $product['id'] . "' class='btn btn-checkout'>Düzenle</a>
                            <a href='admin-handlers/admin-handler.php?delete_product=" . $product['id'] . "' class='btn btn-addcart'>Sil</a>
                          </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>Ürün bulunamadı.</td></tr>";
                    }
                    ?>
                </table>
            </div>
        </div>
    <?php } ?>
</body>

</html>