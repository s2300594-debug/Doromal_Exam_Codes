<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // Collect and clean inputs
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $item  = trim($_POST['item']);

    $fullName = $fname . " " . $lname;

    // Structure data using a pipe delimiter
    $logEntry = $fullName . "|" . $email . "|" . $phone . "|" . $item . "\n";

    // Append data into local text file database
    file_put_contents("orders.txt", $logEntry, FILE_APPEND);
} else {
    // Redirect if page is accessed directly without submitting form
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed | JB Collection</title>
    <style>
        body {
            font-family: Georgia, serif;
            background: #d8dbfb;
            color: rgb(22, 21, 21);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .receipt-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        h1 {
            color: rgb(86, 45, 67);
            margin-bottom: 10px;
        }
        .success-msg {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .details {
            text-align: left;
            background: #f3f4f6;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .details p {
            margin: 8px 0;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 4px;
        }
        .back-btn {
            display: inline-block;
            background: #321831;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: bold;
            transition: background 0.2s;
        }
        .back-btn:hover {
            background: #db63ed;
        }
    </style>
</head>
<body>

    <div class="receipt-card">
        <h1>Thank You!</h1>
        <div class="success-msg">Your order has been submitted successfully.</div>
        
        <div class="details">
            <p><strong>Customer:</strong> <?php echo htmlspecialchars($fullName); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
            <p><strong>Item:</strong> <?php echo htmlspecialchars($item); ?></p>
        </div>

        <a href="index.php" class="back-btn">Return to Store</a>
    </div>

</body>
</html>