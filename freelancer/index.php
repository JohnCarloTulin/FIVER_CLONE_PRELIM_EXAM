<?php require_once 'classloader.php'; ?> 
<?php 
// Redirect user if not logged in
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

// If the user is an admin, send them to the client index (admins shouldn’t add proposals)
if ($userObj->isAdmin()) {
  header("Location: ../client/index.php");
} 
?>
<!doctype html>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body {
      font-family: "Arial";
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?> <!-- Navbar included for navigation -->

  <div class="container-fluid">
    <div class="display-4 text-center">
      Hello there and welcome! 
      <span class="text-success"><?php echo $_SESSION['username']; ?></span>. 
      Add Proposal Here!
    </div>

    <div class="row">
      <div class="col-md-5">
        <div class="card mt-4 mb-4">
          <div class="card-body">
            <!-- Form for creating a new proposal -->
            <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
              <div class="card-body">

                <?php  
                // Display feedback message if available in session
                if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                  if ($_SESSION['status'] == "200") {
                    echo "<h5 style='color: green;'>{$_SESSION['message']}</h5>";
                  } else {
                    echo "<h5 style='color: red;'>{$_SESSION['message']}</h5>"; 
                  }
                }
                // Clear messages after displaying
                unset($_SESSION['message']);
                unset($_SESSION['status']);
                ?>

                <h1 class="mb-4 mt-4">Add Proposal Here!</h1>

                <!-- Proposal description -->
                <div class="form-group">
                  <label>Description</label>
                  <input type="text" class="form-control" name="description" required>
                </div>

                <!-- Proposal minimum price -->
                <div class="form-group">
                  <label>Minimum Price</label>
                  <input type="number" class="form-control" name="min_price" required>
                </div>

                <!-- Proposal maximum price -->
                <div class="form-group">
                  <label>Max Price</label>
                  <input type="number" class="form-control" name="max_price" required>
                </div>

                <!-- Category dropdown list -->
                <div class="form-group">
                  <label>Category</label>
                  <select name="category_id" id="categorySelect" class="form-control" required>
                      <option value="">-- Select Category --</option>
                      <?php
                      // Fetch and list all categories
                      $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
                      while ($row = $stmt->fetch()) {
                          echo "<option value='{$row['category_id']}'>{$row['name']}</option>";
                      }
                      ?>
                  </select>
                </div>

                <!-- Subcategory dropdown list (filtered by chosen category via JS) -->
                <div class="form-group">
                  <label>Subcategory</label>
                  <select name="subcategory_id" id="subcategorySelect" class="form-control" required>
                      <option value="">-- Select Subcategory --</option>
                      <?php
                      // Fetch all subcategories and store their parent category in data attribute
                      $stmt = $pdo->query("SELECT * FROM subcategories ORDER BY name ASC");
                      while ($row = $stmt->fetch()) {
                          echo "<option value='{$row['subcategory_id']}' data-category='{$row['category_id']}'>{$row['name']}</option>";
                      }
                      ?>
                  </select>
                </div>

                <!-- Proposal image upload -->
                <div class="form-group">
                  <label>Image</label>
                  <input type="file" class="form-control" name="image" required>
                </div>

                <!-- Submit button -->
                <input type="submit" class="btn btn-primary float-right mt-4" name="insertNewProposalBtn" value="Submit Proposal">
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Right side: display submitted proposals -->
      <div class="col-md-7">
        <?php 
        // Get proposals along with user, category, and subcategory details
        $getProposals = $pdo->prepare("
            SELECT p.*, 
                  u.username, 
                  c.name AS category_name, 
                  s.name AS subcategory_name,
                  p.date_added AS proposals_date_added
            FROM proposals p
            JOIN fiverr_clone_users u ON p.user_id = u.user_id
            LEFT JOIN categories c ON p.category_id = c.category_id
            LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
            ORDER BY p.date_added DESC
        ");

        $getProposals->execute();

        // Loop through proposals and display each one
        foreach ($getProposals as $proposal) { ?>
          <div class="card shadow mt-4 mb-4">
            <div class="card-body">
              <!-- Username links to their profile -->
              <h2>
                <a href="other_profile_view.php?user_id=<?php echo $proposal['user_id']; ?>">
                  <?php echo $proposal['username']; ?>
                </a>
              </h2>

              <!-- Proposal image -->
              <img src="<?php echo '../images/' . $proposal['image']; ?>" alt="" style="max-width:100%; height:auto;">

              <!-- Proposal date -->
              <p class="mt-4"><i><?php echo $proposal['proposals_date_added']; ?></i></p>

              <!-- Proposal description -->
              <p class="mt-2"><?php echo htmlspecialchars($proposal['description']); ?></p>

              <!-- Price range -->
              <h4>
                <i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP</i>
              </h4>

              <!-- Category and subcategory -->
              <p><strong>Category:</strong> <?php echo $proposal['category_name'] ?? 'N/A'; ?> <br>
                 <strong>Subcategory:</strong> <?php echo $proposal['subcategory_name'] ?? 'N/A'; ?></p>

              <div class="float-right">
                <a href="#">Check out services</a>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

<!-- JavaScript to filter subcategories based on selected category -->
<script>
  document.getElementById('categorySelect').addEventListener('change', function() {
      let catId = this.value;
      let subSelect = document.getElementById('subcategorySelect');
      
      // Loop through subcategory options and hide/show based on category match
      for (let i = 0; i < subSelect.options.length; i++) {
          let option = subSelect.options[i];
          if (option.value === "") continue; // keep placeholder
          option.style.display = option.getAttribute('data-category') === catId ? 'block' : 'none';
      }
      
      // Reset selected subcategory after category change
      subSelect.value = "";
  });
</script>

</body>
</html>
