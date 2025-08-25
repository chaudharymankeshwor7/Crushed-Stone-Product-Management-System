<?php
session_start();
include('config/config.php');
include('config/checklogin.php');
include('config/code-generator.php');

check_login();

// Add Customer
if (isset($_POST['updateSupplier'])) {
  // Prevent Posting Blank Values
  if (empty($_POST["supplier_phoneno"]) || empty($_POST["supplier_name"]) || empty($_POST['supplier_email']) || empty($_POST['supplier_address'])) {
    $err = "Blank Values Not Accepted";
  } else {
    $supplier_name = $_POST['supplier_name'];
    $supplier_address = $_POST['supplier_address'];
    $supplier_phoneno = $_POST['supplier_phoneno'];
    $supplier_email = $_POST['supplier_email']; 
    $update = $_GET['update'];

    // Check if the email or phone number already exists
    $checkQuery = "SELECT * FROM cms_suppliers WHERE (supplier_email = ? OR supplier_phoneno = ?) AND supplier_id != ?";
    $checkStmt = $mysqli->prepare($checkQuery);
    $checkStmt->bind_param('sss', $supplier_email, $supplier_phoneno, $update);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
      $err = "Duplicate email or phone number found";
    } else {
      // Update the customer information
      $postQuery = "UPDATE cms_suppliers SET supplier_name = ?, supplier_address = ?, supplier_phoneno = ?, supplier_email = ? WHERE supplier_id = ?";
      $postStmt = $mysqli->prepare($postQuery);
      // Bind parameters
      $rc = $postStmt->bind_param('sssss', $supplier_name, $supplier_address, $supplier_phoneno, $supplier_email, $update);
      $postStmt->execute();
      
      if ($postStmt) {
        $success = "Supplier Updated" && header("refresh:1; url=suppliers.php");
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
    $update = $_GET['update'];
    $ret = "SELECT * FROM cms_suppliers WHERE supplier_id = '$update'";
    $stmt = $mysqli->prepare($ret);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($sup = $res->fetch_object()) {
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
                      <input type="text" name="supplier_name" value="<?php echo $sup->supplier_name; ?>" class="form-control">
                    </div>
                    <div class="col-md-6">
                      <label>Supplier Address</label>
                      <input type="text" name="supplier_address" value="<?php echo $sup->supplier_address; ?>" class="form-control">
                    </div>

                                      </div>
                  <hr>
                  <div class="form-row">
                    <div class="col-md-6">
                      <label>Supplier Phone Number</label>
                      <input type="text" name="supplier_phoneno" value="<?php echo $sup->supplier_phoneno; ?>" class="form-control" pattern="[0-9]{10}" title="10 numeric characters only" required>
                    </div>

                    <div class="col-md-6">
                      <label>Supplier Email</label>
                      <input type="email" name="supplier_email" value="<?php echo $sup->supplier_email; ?>" class="form-control" class="form-control" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" title="Enter a valid email address" required>
                    </div>
                  </div>
                  <br>
                  <div class="form-row">
                    <div class="col-md-6">
                      <input type="submit" name="updateSupplier" value="Update Supplier" class="btn btn-success" value="">
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- Footer -->
      <?php
      require_once('partials/_footer.php');
    }
      ?>
      </div>
  </div>
  <!-- Argon Scripts -->
  <?php
  require_once('partials/_scripts.php');
  ?>
</body>

</html>
