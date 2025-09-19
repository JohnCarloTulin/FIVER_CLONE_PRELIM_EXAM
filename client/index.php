<?php require_once 'classloader.php'; ?> <!-- Load all required classes, database connections, and objects -->

<?php 
// Check if user is logged in
if (!$userObj->isLoggedIn()) {
  // If not logged in, redirect to login page
  header("Location: login.php");
}

// Check if the logged-in user is an admin
if (!$userObj->isAdmin()) {
  // If not an admin, redirect to the freelancer's page
  header("Location: ../freelancer/index.php");
}
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Basic meta settings for responsiveness and character encoding -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Load Bootstrap CSS for styling and layout -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <!-- Load jQuery for handling dynamic actions (like toggling forms) -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <!-- Custom CSS styling -->
    <style>
      body {
        font-family: "Arial";
      }
    </style>
  </head>
  <body>

    <!-- Navigation bar (reusable code from includes/navbar.php) -->
    <?php include 'includes/navbar.php'; ?>

    <div class="container-fluid">
      <!-- Welcome message with the logged-in user's username -->
      <div class="display-4 text-center">
        Hello there and welcome! 
        <span class="text-success"><?php echo $_SESSION['username']; ?>. </span> 
        Double click to edit your offers and then press enter to save!
      </div>

      <!-- Display session-based feedback messages (success or error) -->
      <div class="text-center">
        <?php  
          if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
            if ($_SESSION['status'] == "200") {
              // Green success message
              echo "<h1 style='color: green;'>{$_SESSION['message']}</h1>";
            } else {
              // Red error message
              echo "<h1 style='color: red;'>{$_SESSION['message']}</h1>"; 
            }
          }
          // Clear the message and status after displaying once
          unset($_SESSION['message']);
          unset($_SESSION['status']);
        ?>
      </div>

      <div class="row justify-content-center">
        <div class="col-md-12">
          <?php 
          // Fetch all proposals posted by freelancers
          $getProposals = $proposalObj->getProposals(); 
          ?>

          <?php foreach ($getProposals as $proposal) { ?>
          <div class="card shadow mt-4 mb-4">
            <div class="card-body">
              <div class="row">
                <!-- Proposal details section -->
                <div class="col-md-6">
                  <!-- Freelancer username linked to their profile -->
                  <h2><a href="other_profile_view.php?user_id=<?php echo $proposal['user_id'] ?>">
                    <?php echo $proposal['username']; ?>
                  </a></h2>

                  <!-- Proposal image -->
                  <img src="<?php echo '../images/'.$proposal['image']; ?>" class="img-fluid" alt="">

                  <!-- Proposal description -->
                  <p class="mt-4 mb-4"><?php echo $proposal['description']; ?></p>

                  <!-- Price range -->
                  <h4><i>
                    <?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']);?> PHP
                  </i></h4>
                </div>

                <!-- Offers section -->
                <div class="col-md-6">
                  <div class="card" style="height: 600px;">
                    <div class="card-header"><h2>All Offers</h2></div>
                    <div class="card-body overflow-auto">

                      <?php 
                      // Fetch all offers related to this proposal
                      $getOffersByProposalID = $offerObj->getOffersByProposalID($proposal['proposal_id']); 
                      ?>

                      <?php foreach ($getOffersByProposalID as $offer) { ?>
                      <div class="offer">
                        <!-- Offer owner name + contact -->
                        <h4>
                          <?php echo $offer['username']; ?> 
                          <span class="text-primary">( <?php echo $offer['contact_number']; ?> )</span>
                        </h4>

                        <!-- Date when offer was added -->
                        <small><i><?php echo $offer['offer_date_added']; ?></i></small>

                        <!-- Offer description -->
                        <p><?php echo $offer['description']; ?></p>

                        <?php if ($offer['user_id'] == $_SESSION['user_id']) { ?>
                          <!-- If the logged-in user is the one who made this offer, allow editing -->

                          <!-- Delete offer form -->
                          <form action="core/handleForms.php" method="POST">
                            <div class="form-group">
                              <input type="hidden" value="<?php echo $offer['offer_id']; ?>" name="offer_id">
                              <input type="submit" class="btn btn-danger" value="Delete" name="deleteOfferBtn">
                            </div>
                          </form>

                          <!-- Update offer form (hidden by default, toggled via double-click) -->
                          <form action="core/handleForms.php" method="POST" class="updateOfferForm d-none">
                            <div class="form-group">
                              <label for="#">Description</label>
                              <input type="text" class="form-control" value="<?php echo $offer['description']; ?>" name="description">
                              <input type="hidden" value="<?php echo $offer['offer_id']; ?>" name="offer_id">
                              <input type="submit" class="btn btn-primary form-control" name="updateOfferBtn">
                            </div>
                          </form>
                        <?php } ?>
                        <hr>
                      </div>
                      <?php } ?>
                    </div>

                    <!-- Add new offer form -->
                    <div class="card-footer">
                      <form action="core/handleForms.php" method="POST">
                        <div class="form-group">
                          <label for="#">Description</label>
                          <input type="text" class="form-control" name="description">
                          <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                          <input type="submit" class="btn btn-primary float-right mt-4" name="insertOfferBtn"> 
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
                <!-- End offers section -->
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>

    <!-- JavaScript to allow double-click editing of offers -->
    <script>
       $('.offer').on('dblclick', function (event) {
          var updateOfferForm = $(this).find('.updateOfferForm');
          updateOfferForm.toggleClass('d-none'); // Show or hide the update form on double-click
        });
    </script>
  </body>
</html>
