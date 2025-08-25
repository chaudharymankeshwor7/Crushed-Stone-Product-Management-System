<?php
session_start();
include('config/config.php');
include('config/checklogin.php');

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];

    // Fetch payment history for the specific order
    $payment_history_query = "SELECT * FROM payment_history WHERE order_id = ? ORDER BY payment_date DESC";
    $payment_history_stmt = $mysqli->prepare($payment_history_query);
    $payment_history_stmt->bind_param('s', $order_id);
    $payment_history_stmt->execute();
    $payment_history_res = $payment_history_stmt->get_result();
}

require_once('partials/_head.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
</head>

<body>
    <!-- Sidenav -->
    <?php require_once('partials/_sidebar.php'); ?>

    <!-- Main content -->
    <div class="main-content">
        <!-- Top navbar -->
        <?php require_once('partials/_topnav.php'); ?>

        <!-- Header -->
        <div style="background-image: url(assets/img/theme/crusher.jpg); background-size: cover;"
            class="header pb-8 pt-5 pt-md-8">
            <span class="mask bg-gradient-dark opacity-8"></span>
            <div class="container-fluid">
                <div class="header-body">
                </div>
            </div>
        </div>

        <!-- Page content -->
        <div class="container-fluid mt--8">
            <div class="row">
                <div class="col">
                    <div class="card shadow">
                        <div class="card-header border-0">
                            <h3 class="mb-0">Payment History for Order <?php echo $order_id; ?></h3>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($payment = $payment_history_res->fetch_object()) {
                                    ?>
                                    <tr>
                                        <td><?php echo date('d/M/Y g:i', strtotime($payment->payment_date)); ?></td>
                                        <td>Rs. <?php echo $payment->amount; ?></td>
                                    </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php require_once('partials/_footer.php'); ?>
    </div>
</body>

</html>
