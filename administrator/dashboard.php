<?php
require_once 'classloader.php';

// Check if the user is logged in
if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Ensure only administrators can access
if (!$userObj->isAdmin()) {
    header("Location: ../index.php");
    exit();
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    body {
      font-family: "Arial";
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <!-- Welcome message -->
  <div class="container mt-5">
    <h1 class="display-4">Welcome, Administrator <span class="text-success"><?php echo $_SESSION['username']; ?></span></h1>
    <p class="lead">This is your administrator dashboard.</p>

    <div class="row">

      <!-- Manage categories -->
      <div class="col-md-6">
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <h3>Manage Categories</h3>
            <p>Add, edit, and delete categories and subcategories.</p>
            <a href="manage_categories.php" class="btn btn-primary">Go</a>
          </div>
        </div>
      </div>
      
      <!-- Go to client panel -->
      <div class="col-md-6">
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <h3>View as Client</h3>
            <p>Switch to client mode to post offers on proposals.</p>
            <a href="../client/index.php" class="btn btn-secondary">Go to Client Panel</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
