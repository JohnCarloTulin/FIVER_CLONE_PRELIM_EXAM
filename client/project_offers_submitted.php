<?php require_once 'classloader.php'; ?>

<?php 
// Redirect to login if the user is not logged in
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

// Redirect to freelancer dashboard if the user is not an admin
if (!$userObj->isAdmin()) {
  header("Location: ../freelancer/index.php");
} 
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: "Arial";
      }
    </style>
  </head>
  <body>
    <!-- Navigation bar -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Main content -->
    <div class="container-fluid">
      <div class="display-4 text-center">
        Hello there and welcome! Here are all the submitted project offers!
      </div>
      <div class="row justify-content-center">
        <div class="col-md-12">
          <!-- Content placeholder (projects list will go here) -->
        </div>
      </div>
    </div>
  </body>
</html>
