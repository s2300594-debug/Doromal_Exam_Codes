<?php
// Start a session to securely transfer the success message back to music.php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // 1. Capture and sanitize user inputs
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $item  = trim($_POST['item']);

    $fullName = $fname . " " . $lname;

    // 2. Format data using a pipe symbol delimiter
    $logEntry = $fullName . "|" . $email . "|" . $phone . "|" . $item . "\n";

    // 3. Append data into your text file database
    file_put_contents("orders.txt", $logEntry, FILE_APPEND);

    // 4. Store a friendly success message in the session variable
    $_SESSION['order_success'] = "Thank you, " . htmlspecialchars($fullName) . "! Your order for a " . htmlspecialchars($item) . " has been submitted successfully.";
    
    // FIX: Redirect straight back to music.php and open the 'orders' tab automatically
    header("Location: music.php?tab=orders");
    exit();
} else {
    // FIX: If someone tries to access contact.php directly, send them back to music.php
    header("Location: music.php");
    exit();
}
?>