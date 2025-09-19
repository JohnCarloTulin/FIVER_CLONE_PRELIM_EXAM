<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'fiverr_administrator') {
    header("Location: ../login.php");
    exit;
}

require_once 'classloader.php';

// Navigation bar
include "navbar.php";
?>

<div class="container mt-5">

  <!-- Administration panel -->
  <h2>Administrator Panel</h2>

  <!-- Add category input form -->
  <h3>Add Category</h3>
  <form method="POST" action="manage_categories.php">
    <input type="text" name="category_name" class="form-control mb-2" placeholder="Category name" required>
    <button class="btn btn-primary" type="submit" name="addCategoryBtn">Add Category</button>
  </form>

  <!-- Add subcategory input form -->
  <h3 class="mt-4">Add Subcategory</h3>
  <form method="POST" action="manage_categories.php">
    <select name="category_id" class="form-control mb-2">
      <?php
      $stmt = $pdo->query("SELECT * FROM categories");
      while ($row = $stmt->fetch()) {
          echo "<option value='{$row['category_id']}'>{$row['name']}</option>";
      }
      ?>
    </select>
    <input type="text" name="subcategory_name" class="form-control mb-2" placeholder="Subcategory name" required>
    <button class="btn btn-success" type="submit" name="addSubcategoryBtn">Add Subcategory</button>
  </form>
</div>
