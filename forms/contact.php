<?php
// Replace this with your actual email
$to = "evenezertadesse@gmail.com";  // ✅ UPDATE THIS

// Get form data
$name = htmlspecialchars($_POST['name'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$subject = htmlspecialchars($_POST['subject'] ?? '');
$message = htmlspecialchars($_POST['message'] ?? '');

// Basic validation
if (!$name || !$email || !$subject || !$message) {
  http_response_code(400);
  echo "Please fill in all fields.";
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(400);
  echo "Invalid email address.";
  exit;
}

// Prepare email
$headers = "From: $name <$email>\r\n";
$headers .= "Reply-To: $email\r\n";

$body = "You received a message:\n\n";
$body .= "Name: $name\n";
$body .= "Email: $email\n\n";
$body .= "Message:\n$message\n";

// Send email
if (mail($to, $subject, $body, $headers)) {
  echo "OK";
} else {
  http_response_code(500);
  echo "Failed to send message.";
}
?>
