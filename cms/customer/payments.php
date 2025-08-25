<?php
session_start();
include('config/config.php');
include('config/checklogin.php');
check_login();

// Cancel Order
if (isset($_GET['cancel'])) {
    $id = $_GET['cancel'];
    $adn = "DELETE FROM  cms_orders  WHERE  order_id = ?";
    $stmt = $mysqli->prepare($adn);
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $stmt->close();
    if ($stmt) {
        $success = "Deleted";
        header("refresh:1; url=payments.php");
    } else {
        $err = "Try Again Later";
    }
}
$id = uniqid();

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
        <div style="background-image: url(../admin/assets/img/theme/crusher.jpg); background-size: cover;" class="header  pb-8 pt-5 pt-md-8">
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
                            <a href="orders.php" class="btn btn-outline-success">
                                <i class="fas fa-plus"></i> Make A New Order
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">Code</th>
                                        <th scope="col">Customer</th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Total Price</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $customer_id = $_SESSION['customer_id'];
                                    $ret = "SELECT * FROM  cms_orders WHERE order_status ='' AND customer_id = '$customer_id'  ORDER BY `cms_orders`.`created_at` DESC  ";
                                    $stmt = $mysqli->prepare($ret);
                                    $stmt->execute();
                                    $res = $stmt->get_result();
                                    while ($order = $res->fetch_object()) {
                                        // Ensure that $order->prod_price and $order->prod_qty are numeric
                                        $prod_price = floatval($order->prod_price);
                                        $prod_qty = intval($order->prod_qty);

                                        // Check if the conversion to numeric values was successful
                                        if (is_numeric($prod_price) && is_numeric($prod_qty)) {
                                            $total = $prod_price * $prod_qty;
                                        } else {
                                            // Handle the case where the values are not numeric
                                            $total = 0; // or any other appropriate default value
                                        }
                                    ?>
                                        <tr>
                                            <th class="text-success" scope="row"><?php echo $order->order_code; ?></th>
                                            <td><?php echo $order->customer_name; ?></td>
                                            <td><?php echo $order->prod_name; ?></td>
                                            <td>Rs. <?php echo $total; ?></td>
                                            <td><?php echo date('d/M/Y g:i', strtotime($order->created_at)); ?></td>
                                            <td>
                                                <?php if ($order->order_status === 'Paid') { ?>
                                                    <span class="badge badge-success">Paid</span>
                                                <?php } else { ?>
                                                    <form action="https://uat.esewa.com.np/epay/main" method="POST">
                                                        <input value="<?php echo $total; ?>" name="tAmt" type="hidden">
                                                                                                            <input value="<?php echo $total; ?>" name="tAmt" type="hidden">
                                                    <input value="<?php echo $total; ?>" name="amt" type="hidden">
                                                    <input value="0" name="txAmt" type="hidden">
                                                    <input value="0" name="psc" type="hidden">
                                                    <input value="0" name="pdc" type="hidden">
                                                    <input value="epay_payment" name="scd" type="hidden">
                                                    <input value="<?php echo $id; ?>" name="pid" type="hidden">
                                                
                                                    <input value="http://localhost/myproject/cms/customer/esewa_payment_success.php?order_code=<?php echo $order->order_code;?>&customer_id=<?php echo $order->customer_id;?>&order_status=Paid" type="hidden" name="su">

                                                    <input value="http://localhost/myproject/cms/customer/esewa_payment_failed.php" type="hidden" name="fu">
                                                        <input type="image" src="assets/img/esewa.png">
                                                    </form>
                                                    <a href="payments.php?cancel=<?php echo $order->order_id; ?>">
                                                        <button class="btn btn-sm btn-danger">
                                                            <i class="fas fa-window-close"></i> Cancel Order
                                                        </button>
                                                    </a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer -->
            <?php
            require_once('partials/_footer.php');
            ?>
        </div>
    </div>
    <!-- Argon Scripts -->
    <?php
    require_once('partials/_scripts.php');
    ?>
</body>

</html>
