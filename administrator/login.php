<?php
require_once 'classloader.php';
require_once 'core/handleForms.php';

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <title>Admin Login</title>
  </head>
  <body class="bg-light">
    <div class="container mt-5">
      <div class="row justify-content-center">
        <div class="col-md-5">
          <div class="card shadow">
            <div class="card-header bg-dark text-white text-center">
              <h3>Administrator Login</h3>
            </div>
            <div class="card-body">
             <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['status'] == "200" ? 'success' : 'danger'; ?>">
                  <?php echo $_SESSION['message']; ?>
                </div>
                <?php unset($_SESSION['message']); unset($_SESSION['status']); ?> 
              <?php endif; ?>
              <form action="" method="POST">
                <div class="form-group">
                  <label>Email</label>
                  <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                  <label>Password</label>
                  <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="loginAdminBtn" class="btn btn-dark btn-block">Login</button>
                <p class="mt-3 text-center">Not registered? <a href="register.php">Register here</a></p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
