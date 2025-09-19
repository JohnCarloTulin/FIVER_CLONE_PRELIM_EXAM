<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'fiverr_administrator') {
    header("Location: login.php");
    exit;
}

require_once 'classloader.php';
require_once 'classes/Categories.php';

// Instantiate the Categories class
$categoryObj = new Categories();

// Fetch categories & subcategories using the class
$categories = $categoryObj->getAllCategories();
$subcategories = $categoryObj->getAllSubcategories();

include "includes/navbar.php";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Manage Categories</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h1 class="mb-4">Manage Categories & Subcategories</h1>

  
  <div class="row">
    <!-- Categories Table -->
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-header bg-dark text-white">Categories</div>
        <div class="card-body">

          <!-- Add category form -->
          <form method="POST" action="core/handleForms.php" class="mb-3">
            <div class="input-group">
              <input type="text" name="category_name" class="form-control" placeholder="New category name" required>
              <div class="input-group-append">
                <button type="submit" name="addCategoryBtn" class="btn btn-dark">Add</button>
              </div>
            </div>
          </form>

          <!-- Categories table -->
          <table class="table table-bordered table-striped">
            <thead class="thead-dark">
              <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($categories as $cat): ?>
                <tr>
                  <form method="POST" action="core/handleForms.php">
                    <td><?php echo $cat['category_id']; ?></td>
                    <td>
                      <input type="hidden" name="category_id" value="<?php echo $cat['category_id']; ?>">
                      <input type="text" name="category_name" value="<?php echo htmlspecialchars($cat['name']); ?>" class="form-control">
                    </td>
                    <td class="d-flex">
                      <button type="submit" name="editCategoryBtn" class="btn btn-sm btn-primary mr-2">Update</button>
                      <button type="submit" name="deleteCategoryBtn" class="btn btn-sm btn-danger">Delete</button>
                    </td>
                  </form>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Subcategories Table -->
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-header bg-dark text-white">Subcategories</div>
        <div class="card-body">

          <!-- Add subcategory form -->
          <form method="POST" action="core/handleForms.php" class="mb-3">
            <div class="form-row">
              <div class="col">
                <select name="category_id" class="form-control" required>
                  <option value="">Select Category</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col">
                <input type="text" name="subcategory_name" class="form-control" placeholder="New subcategory name" required>
              </div>
              <div class="col-auto">
                <button type="submit" name="addSubcategoryBtn" class="btn btn-dark">Add</button>
              </div>
            </div>
          </form>

          <!-- Subcategories table -->
          <table class="table table-bordered table-striped">
            <thead class="thead-dark">
              <tr>
                <th>ID</th>
                <th>Subcategory Name</th>
                <th>Category</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php 
                $editId = isset($_GET['editSubcategory']) ? $_GET['editSubcategory'] : null;
                foreach ($subcategories as $sub): 
                ?>
                  <form method="POST" action="core/handleForms.php">
                    <tr>
                      <td><?php echo $sub['subcategory_id']; ?></td>

                      <td>
                        <input type="hidden" name="subcategory_id" value="<?php echo $sub['subcategory_id']; ?>">
                        <input type="text" 
                              name="subcategory_name" 
                              value="<?php echo htmlspecialchars($sub['name']); ?>" 
                              class="form-control">
                      </td>

                      <td>
                        <select name="category_id" class="form-control">
                          <?php foreach ($categories as $cat): 
                            $selected = ($sub['category_id'] == $cat['category_id']) ? 'selected' : '';
                          ?>
                            <option value="<?php echo $cat['category_id']; ?>" <?php echo $selected; ?>>
                              <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </td>

                      <td class="d-flex gap-2">
                        <button type="submit" name="editSubcategoryBtn" class="btn btn-primary btn-sm mr-2">Update</button>
                        <button type="submit" name="deleteSubcategoryBtn" class="btn btn-sm btn-danger">Delete</button>
                      </td>
                    </tr>
                  </form>
              <?php endforeach; ?>


            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
