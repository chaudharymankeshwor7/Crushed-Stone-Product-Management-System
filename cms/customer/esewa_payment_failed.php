<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eSewa Payment Failed</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .container {
            text-align: center;
            margin-top: 100px;
        }

        .error-icon {
            font-size: 80px;
            color: #dc3545;
        }

        .error-message {
            font-size: 24px;
            color: #dc3545;
        }

        .try-again {
            margin-top: 20px;
            font-size: 18px;
            color: #343a40;
        }

        .try-again a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="error-icon">
            <i class="fas fa-exclamation-circle"></i>
        </div>
        <div class="error-message">
            <h1>Payment Failed</h1>
        </div>
        <div class="try-again">
           <h3> Please <a href="payments.php">try again</a> later. </h3>
        </div>
    </div>
</body>

</html>
