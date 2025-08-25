<?php
session_start();
include('config/config.php');
include('config/checklogin.php');
include('config/code-generator.php');

check_login();

// Add Customer
if (isset($_POST['addCustomer'])) {
  // Prevent Posting Blank Values
  if (empty($_POST["customer_phoneno"]) || empty($_POST["customer_name"]) || empty($_POST['customer_email']) || empty($_POST['customer_password']) || empty($_POST["address"])) {
    $err = "Sorry! Not Accepted";
  } else {
    $customer_name = $_POST['customer_name'];
    $customer_phoneno = $_POST['customer_phoneno'];
    $customer_email = $_POST['customer_email'];
    $address = $_POST['address'];
    $customer_password = sha1(md5($_POST['customer_password'])); // Hash This
    $customer_id = $_POST['customer_id'];

    // Check if the phone number already exists
    $checkQuery = "SELECT customer_id FROM cms_customers WHERE customer_phoneno = ?";
    $checkStmt = $mysqli->prepare($checkQuery);
    $checkStmt->bind_param('s', $customer_phoneno);
    $checkStmt->execute();
    $checkStmt->store_result();
    $count = $checkStmt->num_rows;
    $checkStmt->close();

    // Check if the email already exists
$checkEmailQuery = "SELECT customer_id FROM cms_customers WHERE customer_email = ?";
$checkEmailStmt = $mysqli->prepare($checkEmailQuery);
$checkEmailStmt->bind_param('s', $customer_email);
$checkEmailStmt->execute();
$checkEmailStmt->store_result();
$emailCount = $checkEmailStmt->num_rows;
$checkEmailStmt->close();


    if ($count > 0) {
      $err = "Phone number already exists";
    } 
else if ($emailCount > 0) {
  $err = "Email already exists";
} else {
  $postQuery = "INSERT INTO cms_customers (customer_id, customer_name, customer_phoneno, customer_email, customer_password, address) VALUES (?, ?, ?, ?, ?, ?)";
  $postStmt = $mysqli->prepare($postQuery);

  // Bind parameters
  $postStmt->bind_param('ssssss', $customer_id, $customer_name, $customer_phoneno, $customer_email, $customer_password, $address);
  $postStmt->execute();

  // Declare a variable which will be passed to alert function
  if ($postStmt) {
    $success = "Customer Added" && header("refresh:1; url=customes.php");
  } else {
    $err = "Please Try Again Or Try Later";
  }
}
}
}

require_once('partials/_head.php');
?>


<body>
  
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
                    <label>Customer Name</label>
                    <input type="text" name="customer_name" class="form-control">
                    <input type="hidden" name="customer_id" value="<?php echo $cus_id; ?>" class="form-control">
                  </div>
                  <div class="col-md-6">
                    <label>Customer Phone Number</label>
                    <input type="text" name="customer_phoneno" class="form-control" pattern="[0-9]{10}" title="10 numeric characters only" required>
                  </div>
                </div>
                <hr>
                <div class="form-row">
                  <div class="col-md-6">
                    <label>Customer Email</label>
                    <input type="email" name="customer_email" class="form-control" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" title="Enter a valid email address" required>
                  </div>
                  <div class="col-md-6">
                    <label>Customer Password</label>
                    <input type="password" name="customer_password" class="form-control" required>
                  </div>
                </div>
                <br>
                <hr>
                <div class="form-row">
                  <div class="col-md-6">
                    <label>Address</label>
                    <input type="address" name="address" class="form-control" required>
                  </div>
                </div>
                <br>

                <div class="form-row">
                  <div class="col-md-6">
                    <input type="submit" name="addCustomer" value="Add Customer" class="btn btn-success">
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
