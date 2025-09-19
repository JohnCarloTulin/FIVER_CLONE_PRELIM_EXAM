<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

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
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body { font-family: "Arial"; }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <?php
  // Fetch categories & subcategories for dropdowns
  $categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
  $subcategories = $pdo->query("SELECT * FROM subcategories ORDER BY name ASC")->fetchAll();

  // Get proposals for current user
  $getProposalsByUserID = $proposalObj->getProposalsByUserID($_SESSION['user_id']);
  ?>

  <div class="container-fluid">
    <div class="display-4 text-center">Double click to edit!</div>
    <div class="text-center">
      <?php  
        if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
          echo "<h1 style='color: " . ($_SESSION['status'] == "200" ? "green" : "red") . ";'>{$_SESSION['message']}</h1>";
        }
        unset($_SESSION['message']);
        unset($_SESSION['status']);
      ?>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-6">
        <?php foreach ($getProposalsByUserID as $proposal) { ?>
          <div class="card proposalCard shadow mt-4 mb-4">
            <div class="card-body">
              <h2><a href="#"><?php echo htmlspecialchars($proposal['username']); ?></a></h2>
              <img src="<?php echo "../images/".$proposal['image']; ?>" class="img-fluid" alt="">
              <p class="mt-4"><i><?php echo $proposal['proposals_date_added']; ?></i></p>
              <p class="mt-2"><?php echo htmlspecialchars($proposal['description']); ?></p>
              <h4><i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']);?></i></h4>

              <p>
                <strong>Category:</strong> <?php echo htmlspecialchars($proposal['category_name'] ?? 'N/A'); ?> <br>
                <strong>Subcategory:</strong> <?php echo htmlspecialchars($proposal['subcategory_name'] ?? 'N/A'); ?>
              </p>

              <!-- Delete Form -->
              <form action="core/handleForms.php" method="POST">
                <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                <input type="hidden" name="image" value="<?php echo $proposal['image']; ?>">
                <input type="submit" name="deleteProposalBtn" class="btn btn-danger float-right" value="Delete">
              </form>

              <!-- Update Form -->
              <form action="core/handleForms.php" method="POST" class="updateProposalForm d-none mt-4">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Minimum Price</label>
                      <input type="number" class="form-control" name="min_price" value="<?php echo $proposal['min_price']; ?>">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Maximum Price</label>
                      <input type="number" class="form-control" name="max_price" value="<?php echo $proposal['max_price']; ?>">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Category</label>
                      <select name="category_id" class="form-control updateCategorySelect" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                          <option value="<?php echo $cat['category_id']; ?>" 
                            <?php echo $cat['category_id'] == $proposal['category_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Subcategory</label>
                      <select name="subcategory_id" class="form-control updateSubcategorySelect" required>
                        <option value="">-- Select Subcategory --</option>
                        <?php foreach ($subcategories as $sub): ?>
                          <option value="<?php echo $sub['subcategory_id']; ?>" 
                            <?php echo $sub['subcategory_id'] == $proposal['subcategory_id'] ? 'selected' : ''; ?> 
                            data-category="<?php echo $sub['category_id']; ?>">
                            <?php echo htmlspecialchars($sub['name']); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-12">
                    <div class="form-group">
                      <label>Description</label>
                      <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                      <textarea name="description" class="form-control"><?php echo htmlspecialchars($proposal['description']); ?></textarea>
                      <input type="submit" class="btn btn-primary form-control mt-2" name="updateProposalBtn">
                    </div>
                  </div>
                </div>
              </form>

            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <script>
    // Toggle update form
    $('.proposalCard').on('dblclick', function () {
      $(this).find('.updateProposalForm').toggleClass('d-none');
    });

    // Filter subcategories based on selected category
    $('.updateProposalForm').each(function() {
      const form = $(this);
      const categorySelect = form.find('.updateCategorySelect');
      const subSelect = form.find('.updateSubcategorySelect');

      categorySelect.on('change', function() {
        const selectedCat = $(this).val();
        subSelect.find('option').each(function() {
          if ($(this).val() === "") return; // keep placeholder
          $(this).toggle($(this).data('category') == selectedCat);
        });
        subSelect.val(""); // reset selection
      });

      // Trigger change on page load to show only relevant subcategories
      categorySelect.trigger('change');
    });
  </script>

</body>
</html>
