<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars(trim($_POST["name"]));
    $email   = htmlspecialchars(trim($_POST["email"]));
    $phone   = htmlspecialchars(trim($_POST["phone"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    $to      = "veromaxstore@gmail.com";
    $subject = "New Contact Message from Veromax Website";
    $body    = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";
    $headers = "From: no-reply@veromaxtechnologies.com";

    if (mail($to, $subject, $body, $headers)) {
        echo "Thank you, $name! We’ll get back to you shortly.";
    } else {
        echo "Sorry, your message could not be sent.";
    }
} else {
    echo "Invalid request.";
}
?>
