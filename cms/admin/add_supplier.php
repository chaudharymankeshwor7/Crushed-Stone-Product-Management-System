<?php
session_start();
include('config/config.php');
include('config/checklogin.php');

check_login();

if (isset($_POST['addSupplier'])) {
    // Prevent Posting Blank Values
    if (empty($_POST["supplier_phoneno"]) || empty($_POST["supplier_name"]) || empty($_POST['supplier_email']) || empty($_POST['supplier_address'])) {
        $err = "Sorry! Not Accepted";
    } else {
        $supplier_name = $_POST['supplier_name'];
        $supplier_address = $_POST['supplier_address'];
        $supplier_phoneno = $_POST['supplier_phoneno'];
        $supplier_email = $_POST['supplier_email'];

    $checkQuery = "SELECT supplier_id FROM cms_suppliers WHERE supplier_phoneno = ?";
    $checkStmt = $mysqli->prepare($checkQuery);
    $checkStmt->bind_param('s', $supplier_phoneno);
    $checkStmt->execute();
    $checkStmt->store_result();
    $count = $checkStmt->num_rows;
    $checkStmt->close();

    // Check if the email already exists
$checkEmailQuery = "SELECT supplier_id FROM cms_suppliers WHERE supplier_email = ?";
$checkEmailStmt = $mysqli->prepare($checkEmailQuery);
$checkEmailStmt->bind_param('s', $supplier_email);
$checkEmailStmt->execute();
$checkEmailStmt->store_result();
$emailCount = $checkEmailStmt->num_rows;
$checkEmailStmt->close();

        if ($count > 0) {
            $err = "Phone number already exists";
        } else if ($emailCount > 0) {
            $err = "Email already exists";
        } else {
    
            $postQuery = "INSERT INTO cms_suppliers (supplier_name, supplier_address, supplier_phoneno, supplier_email) VALUES (?, ?, ?, ?)";
            $postStmt = $mysqli->prepare($postQuery);

            // Bind parameters
            $postStmt->bind_param('ssss', $supplier_name, $supplier_address, $supplier_phoneno, $supplier_email);
            $postStmt->execute();

            // Declare a variable which will be passed to alert function
            if ($postStmt) {
                $success = "Supplier Added" && header("refresh:1; url=suppliers.php");
            } else {
                $err = "Please Try Again Or Try Later";
            }
        }
    }
}

require_once('partials/_head.php');
?>


<body>
  <!-- Sidenav -->
  <?php
  require_once('partials/_sidebar.php');
  ?>

  <!-- Main content -->
  <div class="main-content">
    <!-- Top navbar -->
    <?php
    require_once('partials/_topnav.php');
    ?>

    <!-- Header -->
    <div style="background-image: url(assets/img/theme/crusher.jpg); background-size: cover;" class="header  pb-8 pt-5 pt-md-8">
      <span class="mask bg-gradient-dark opacity-8"></span>
      <div class="container-fluid">
        <div class="header-body">
        </div>
      </div>
    </div>

    <!-- Page content -->
    <div class="container-fluid mt--8">
      <!-- Table -->
      <div class="row">
        <div class="col">
          <div class="card shadow">
            <div class="card-header border-0">
              <h3>Please Fill All Fields</h3>
            </div>
            <div class="card-body">
              <form method="POST">
                <div class="form-row">
                  <div class="col-md-6">
                    <label>Supplier Name</label>
                    <input type="text" name="supplier_name" class="form-control">
                    <input type="hidden" name="supplier_id" value="<?php echo $sup_id; ?>" class="form-control">
                  </div>
                  <div class="col-md-6">
                    <label>Supplier Address</label>
                    <input type="text" name="supplier_address" class="form-control" required>
                  </div>
                  </div>
                <hr>
                <div class="form-row">
                  <div class="col-md-6">
                    <label>Supplier Phone Number</label>
                    <input type="text" name="supplier_phoneno" class="form-control" pattern="[0-9]{10}" title="10 numeric characters only" required>
                  </div>

                  <div class="col-md-6">
                    <label>Supplier Email</label>
                    <input type="email" name="supplier_email" class="form-control" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" title="Enter a valid email address" required>
                  </div>
                </div>
                <br>
                <div class="form-row">
                  <div class="col-md-6">
                    <input type="submit" name="addSupplier" value="Add Supplier" class="btn btn-success">
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer 
      <?php
      require_once('partials/_footer.php');
      ?> -->
    </div>
  </div>
  <!-- Argon Scripts -->
  <?php
  require_once('partials/_scripts.php');
  ?>
</body>

</html>
