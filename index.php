<?php
session_start();

include('index-components/navbar.php');
?>

<div class='main-content'>
  <?php
  include('index-components/sidebar.php');
  include('database/db.php');

  if (isset($_GET['page'])) {

    $categoryId = $_GET['page'];

    $sql = "SELECT * FROM products WHERE category_id = $categoryId";

    $products = mysqli_query($dbConn, $sql);
  } else if (isset($_GET['searchInput'])) {

    $searchText = $_GET['searchInput'];

    $sql = "SELECT * FROM products WHERE title LIKE '%$searchText%'";

    $products = mysqli_query($dbConn, $sql);
  } else {

    $sql = "SELECT * FROM products";
    $products = mysqli_query($dbConn, $sql);
  }

  include('index-components/products.php');
  ?>
</div>

</body>

</html>