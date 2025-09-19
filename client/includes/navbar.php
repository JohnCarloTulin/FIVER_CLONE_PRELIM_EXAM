<?php
require_once __DIR__ . '/../classes/Database.php';

$db = new Database();
$pdo = $db->getConnection();

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$subcategories = $pdo->query("SELECT * FROM subcategories ORDER BY name ASC")->fetchAll();
?>

<style>
/* Show main dropdown on hover */
.dropdown:hover > .dropdown-menu {
    display: block;
    margin-top: 0;
}

/* Style for submenu items */
.dropdown-submenu {
    position: relative;
}

/* Hide all submenus by default */
.dropdown-submenu .dropdown-menu {
    display: none !important;
    position: absolute;
    top: 0;
    left: 100%;
    margin-top: -6px;
    margin-left: -1px;
    border-radius: 0 6px 6px 6px;
}

/* Only show submenu when hovering over the specific category */
.dropdown-submenu:hover > .dropdown-menu {
    display: block !important;
}
</style>


<nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #023E8A;">
  <a class="navbar-brand" href="index.php">Client Panel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="project_offers_submitted.php">Project Offers Submitted </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile</a>
      </li>

      <!-- Categories Dropdown ADDED -->
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button">
              Categories
          </a>
          <div class="dropdown-menu" aria-labelledby="categoriesDropdown">
              <?php foreach ($categories as $cat): ?>
                  <?php 
                  // Check if this category has any subcategories
                  $hasSubcategories = false;
                  foreach ($subcategories as $sub) {
                      if ($sub['category_id'] == $cat['category_id']) {
                          $hasSubcategories = true;
                      }
                  }
                  ?>
                  
                  <?php if ($hasSubcategories): ?>
                      <!-- Category with subcategories - show as submenu -->
                      <div class="dropdown-submenu">
                          <a class="dropdown-item" href="#">
                              <?php echo htmlspecialchars($cat['name']); ?>
                          </a>
                          <div class="dropdown-menu">
                              <?php foreach ($subcategories as $sub): ?>
                                  <?php if ($sub['category_id'] == $cat['category_id']): ?>
                                      <a class="dropdown-item" href="#"><?php echo htmlspecialchars($sub['name']); ?></a>
                                  <?php endif; ?>
                              <?php endforeach; ?>
                          </div>
                      </div>
                  <?php else: ?>
                      <!-- Category without subcategories - show as regular link -->
                      <a class="dropdown-item" href="#">
                          <?php echo htmlspecialchars($cat['name']); ?>
                      </a>
                  <?php endif; ?>
              <?php endforeach; ?>
          </div>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="core/handleForms.php?logoutUserBtn=1">Logout</a>
      </li>
    </ul>
  </div>
</nav>
