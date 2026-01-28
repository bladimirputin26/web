<?php
// POST request handle
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Form fields getting and sanitization
    $name = strip_tags(trim($_POST["name"]));
    $name = str_replace(array("\r", "\n"), array(" ", " "), $name);

    $lastName = strip_tags(trim($_POST["lastName"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone = trim($_POST["number"]);
    $subject = trim($_POST["select"]);
    $message = trim($_POST["massage"]);

    // Validation
    if (empty($name) || empty($lastName) || empty($phone) || empty($subject) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Please complete the form and try again.";
        exit;
    }

    // Recipient email (change this to your email)
    $recipient = "founder@stthemes.com";

    // Email subject
    $email_subject = "New contact from $name $lastName";

    // Email body
    $email_content = "/// Webze Template \\\\\n\n";
    $email_content .= "Name: $name $lastName\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Phone: $phone\n";
    $email_content .= "Service: $subject\n\n";
    $email_content .= "Message:\n$message\n";

    // Email headers
    $email_headers = "From: $name $lastName <$email>";

    // Send the email
    if (mail($recipient, $email_subject, $email_content, $email_headers)) {
        http_response_code(200);
        echo "Thank You! Your message has been sent.";
    } else {
        http_response_code(500);
        echo "Oops! Something went wrong and we couldn't send your message.";
    }
} else {
    // Not POST
    http_response_code(403);
    echo "There was a problem with your submission, please try again.";
}
?>