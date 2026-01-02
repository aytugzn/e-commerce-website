<?php
include '../database/db.php';


if (isset($_POST['action']) && $_POST['action'] == 'add_category') {
    $name = $_POST['category_name'];

    $sql = "INSERT INTO categories (name) VALUES ('$name')";
    mysqli_query($dbConn, $sql);

    header("Location: ../admin.php");
}

if (isset($_GET['delete_category'])) {
    $id = $_GET['delete_category'];

    $sql = "DELETE FROM categories WHERE id = $id";
    mysqli_query($dbConn, $sql);

    header("Location: ../admin.php");
}


if (isset($_POST['action']) && $_POST['action'] == 'add_product') {
    $title = $_POST['title'];
    $categoryId = $_POST['category_id'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    $targetFilePath = "../assets/uploads/" . $_FILES["image"]["name"];
    $dbPath = "./assets/uploads/" . $_FILES["image"]["name"];

    move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath);

    $sql = "INSERT INTO products (category_id, title, stock, price, image_url) 
            VALUES ('$categoryId', '$title', '$stock', '$price', '$dbPath')";

    mysqli_query($dbConn, $sql);

    header("Location: ../admin.php");
}

if (isset($_GET['delete_product'])) {
    $id = $_GET['delete_product'];

    $sql = "DELETE FROM products WHERE id = $id";
    mysqli_query($dbConn, $sql);

    header("Location: ../admin.php");
}

if (isset($_POST['action']) && $_POST['action'] == 'update_product') {
    $id = $_POST['product_id'];
    $title = $_POST['title'];
    $categoryId = $_POST['category_id'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    if (!empty($_FILES["image"]["name"])) {
        $targetFilePath = "../assets/uploads/" . $_FILES["image"]["name"];
        $dbPath = "./assets/uploads/" . $_FILES["image"]["name"];

        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath);

        $sql = "UPDATE products SET 
                title = '$title', 
                category_id = '$categoryId', 
                stock = '$stock', 
                price = '$price',
                image_url = '$dbPath'
                WHERE id = $id";
    } else {
        $sql = "UPDATE products SET 
                title = '$title', 
                category_id = '$categoryId', 
                stock = '$stock', 
                price = '$price'
                WHERE id = $id";
    }

    mysqli_query($dbConn, $sql);
    header("Location: ../admin.php");
}
