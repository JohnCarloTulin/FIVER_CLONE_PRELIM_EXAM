<?php require_once 'classloader.php'; ?> <!-- Load necessary classes, database connection, and session -->

<?php 
// Ensure the user is logged in
if (!$userObj->isLoggedIn()) {
  header("Location: login.php"); // Redirect if not logged in
}

// Ensure the logged-in user is an admin
if (!$userObj->isAdmin()) {
  header("Location: ../freelancer/index.php"); // Redirect non-admins to freelancer dashboard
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
    <?php include 'includes/navbar.php'; ?>

    <?php 
    // Fetch user info of the currently logged-in admin from database
    $userInfo = $userObj->getUsers($_SESSION['user_id']); 
    ?>

    <div class="container-fluid">
      <!-- Page greeting -->
      <div class="display-4 text-center">Hello there and welcome! </div>

      <div class="row justify-content-center">
        <div class="col-md-12">
          <div class="card shadow mt-4 mb-4">
            <div class="card-body">
              <div class="row">
                
                <!-- LEFT COLUMN: Static profile details -->
                <div class="col-md-6">
                  <h1>Your Profile</h1>
                  <!-- Placeholder profile picture -->
                  <img src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png" class="img-fluid mt-4 mb-4" alt="">

                  <!-- Display key info (read-only here) -->
                  <h3>Username: <?php echo $userInfo['username']; ?></h3>
                  <h3>Email: <?php echo $userInfo['email']; ?></h3>
                  <h3>Phone Number: <?php echo $userInfo['contact_number']; ?></h3>
                </div>

                <!-- RIGHT COLUMN: Editable profile form -->
                <div class="col-md-6">
                  <!-- Form to update profile details -->
                  <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                    <div class="card-body">

                      <!-- Username (read-only / disabled) -->
                      <div class="form-group">
                        <label for="exampleInputEmail1">Username</label>
                        <input type="text" class="form-control" name="username" value="<?php echo $userInfo['username']; ?>" disabled>
                      </div>

                      <!-- Email (read-only / disabled) -->
                      <div class="form-group">
                        <label for="exampleInputEmail1">Email</label>
                        <input type="email" class="form-control" name="email" value="<?php echo $userInfo['email']; ?>" disabled>
                      </div>

                      <!-- Contact number (editable) -->
                      <div class="form-group">
                        <label for="exampleInputEmail1">Contact Number</label>
                        <input type="text" class="form-control" name="contact_number" value="<?php echo $userInfo['contact_number']; ?>" required>
                      </div>

                      <!-- Bio (editable textarea) -->
                      <div class="form-group">
                        <label for="#">Bio</label>
                        <textarea name="bio_description" class="form-control"><?php echo $userInfo['bio_description']; ?></textarea>
                      </div>

                      <!-- Profile picture upload -->
                      <div class="form-group">
                        <label for="#">Display Picture</label>
                        <input type="file" class="form-control" name="display_picture">

                        <!-- Submit button -->
                        <input type="submit" class="mt-4 btn btn-primary float-right" name="updateUserBtn" required>
                      </div>  

                    </div>
                  </form>
                </div>
                <!-- END RIGHT COLUMN -->

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
