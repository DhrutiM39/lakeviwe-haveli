<?php
// Success/Error message variable
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $name     = htmlspecialchars(trim($_POST['name']));
    $email    = htmlspecialchars(trim($_POST['email']));
    $checkin  = htmlspecialchars(trim($_POST['checkin']));
    $checkout = htmlspecialchars(trim($_POST['checkout']));
    $roomtype = htmlspecialchars(trim($_POST['roomtype']));

    // Validation
    if (!empty($name) && !empty($email) && !empty($checkin) && !empty($checkout) && !empty($roomtype)) {
        // Store data in a text file
        $data = "Name: $name | Email: $email | Check-in: $checkin | Check-out: $checkout | Room: $roomtype\n";
        file_put_contents("bookings.txt", $data, FILE_APPEND);

        // Success message
        $message = "<p style='color: green;'>✅ Your booking has been successfully placed!</p>";
    } else {
        // Error message
        $message = "<p style='color: red;'>❌ Please fill all fields properly.</p>";
    }
    
    // Redirect to success page
    header("Location: home.html");
    exit;
} else {
    echo "Form not submitted properly!";
}


