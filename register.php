<?php
function clean_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = clean_input($_POST["name"]);
    $email = clean_input($_POST["email"]);
    $mobile = clean_input($_POST["mobile"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Save to file
    $file = fopen("registrations.txt", "a");
    fwrite($file, "Name: $name | Email: $email | Mobile: $mobile | Password: $password\n");
    fclose($file);

    // Redirect to success page
    header("Location: login.html");
    exit;
} else {
    echo "Form not submitted properly!";
}
?>
