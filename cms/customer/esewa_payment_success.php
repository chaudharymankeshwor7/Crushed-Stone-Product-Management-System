<?php
session_start();
include('config/config.php');
include('config/code-generator.php');
include('config/checklogin.php');

check_login(); // Ensure the user is logged in

if (isset($_REQUEST['oid']) && isset($_REQUEST['amt']) && isset($_REQUEST['refId'])) {
    // Fetch payment details from the request
    $order_id = $_REQUEST['oid'];
    $amount = $_REQUEST['amt'];
    $ref_id = $_REQUEST['refId'];

    // Retrieve the order code and customer ID from the URL
    $order_code = $_GET['order_code'];
    $customer_id = $_GET['customer_id'];
    $pay_code = $mpesaCode;

    // Prepare and execute the INSERT statement
    $sql = "INSERT INTO cms_payments (pay_id, pay_code, order_code, customer_id, pay_amt, pay_method, created_at)
        VALUES (?, ?, ?, ?, ?, 'eSewa', NOW())";

    $stmt = $mysqli->prepare($sql);

    if ($stmt) {
        $stmt->bind_param('ssssd', $pay_id, $pay_code, $order_code, $customer_id, $amount);
        $result = $stmt->execute();

        if ($result) {
            // Update the order status to 'Paid'
            $order_status = 'Paid';
            $upQry = "UPDATE cms_orders SET order_status = ? WHERE order_code = ?";
            $upStmt = $mysqli->prepare($upQry);
            //bind paramaters
            $rc = $upStmt->bind_param('ss', $order_status, $order_code);
            $upStmt->execute();

            // Redirect to a success page or display a success message
            header('Location: success.php');
        } else {
            echo "Error executing statement: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing statement: " . $mysqli->error;
    }
} else {
    // Invalid payment details
    header('Location: failure.php');
}
?>
