    <section class='side-bar'>
      <div class='category-wrapper'>
        <label class='category-header'>Kategoriler</label>
        <hr />
        <ul class='category-list'>
          <?php
          include('database/db.php');
          $categories = mysqli_query($dbConn, 'SELECT * FROM categories');
          while ($category = mysqli_fetch_assoc($categories)) {
            if (isset($_GET['page'])) {
              $page = $_GET['page'];
              if ($page == ($category['id'])) {
                echo '<li class="category-item"><a href="?page=' . $category['id'] . '" id="selected-category" class="btn-category">' . $category['name'] . '</a></li>';
              } else {
                echo '<li class="category-item"><a href="?page=' . $category['id'] . '" class="btn-category">' . $category['name'] . '</a></li>';
              }
            } else {
              echo '<li class="category-item"><a href="?page=' . $category['id'] . '" class="btn-category">' . $category['name'] . '</a></li>';
            }
          }
          ?>
        </ul>
      </div>
    </section>