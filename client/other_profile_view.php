<?php require_once 'classloader.php'; ?>

<?php 
// Ensure the user is logged in
if (!$userObj->isLoggedIn()) {
  // If not logged in, redirect to login page
  header("Location: login.php");
}

// Ensure only admins can access this page
if (!$userObj->isAdmin()) {
  // Non-admins get redirected to the freelancer panel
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

    <?php 
    // Fetch user info from database based on user_id passed in the URL
    $userInfo = $userObj->getUsers($_GET['user_id']); 
    ?>

    <div class="container-fluid">
      <div class="display-4 text-center">Hello there and welcome! </div>

      <div class="row justify-content-center">
        <div class="col-md-12">
          <div class="card shadow mt-4 mb-4">
            <div class="card-body">
              <div class="row">
                
                <!-- Left column: user profile picture + basic info -->
                <div class="col-md-6">
                  <!-- Placeholder profile picture -->
                  <img src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png" class="img-fluid mt-4 mb-4" alt="">
                  
                  <!-- Display username, email, and phone number -->
                  <h3>Username: <?php echo $userInfo['username']; ?></h3>
                  <h3>Email: <?php echo $userInfo['email']; ?></h3>
                  <h3>Phone Number: <?php echo $userInfo['contact_number']; ?></h3>
                </div>

                <!-- Right column: detailed user info (disabled form for viewing only) -->
                <div class="col-md-6">
                  <form action="core/handleForms.php" method="POST">
                    <div class="card-body">
                      
                      <!-- Username (read-only) -->
                      <div class="form-group">
                        <label for="exampleInputEmail1">Username</label>
                        <input type="text" class="form-control" name="username" value="<?php echo $userInfo['username']; ?>" disabled>
                      </div>

                      <!-- Email (read-only) -->
                      <div class="form-group">
                        <label for="exampleInputEmail1">Email</label>
                        <input type="email" class="form-control" name="email" value="<?php echo $userInfo['email']; ?>" disabled>
                      </div>

                      <!-- Contact Number (read-only) -->
                      <div class="form-group">
                        <label for="exampleInputEmail1">Contact Number</label>
                        <input type="text" class="form-control" name="contact_number" value="<?php echo $userInfo['contact_number']; ?>" disabled>
                      </div>

                      <!-- Bio (read-only textarea) -->
                      <div class="form-group">
                        <label for="#">Bio</label>
                        <textarea name="bio_description" class="form-control" disabled><?php echo $userInfo['bio_description'];?></textarea>
                      </div>  

                    </div>
                  </form>
                </div>
                <!-- End right column -->

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
