<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/src/Exception.php';
require __DIR__ . '/src/PHPMailer.php';
require __DIR__ . '/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: contact.php');
  exit;
}

// works if button has name="submit" (your old style)
if (!isset($_POST['submit'])) {
  // still allow POST without submit, but you can keep this if you want strict check
  // header('Location: contact.php'); exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $phone === '' || $message === '') {
  $_SESSION['status'] = "Please fill all required fields.";
  $_SESSION['status_type'] = "error";
  header("Location: contact.php");
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $_SESSION['status'] = "Please enter a valid email address.";
  $_SESSION['status_type'] = "error";
  header("Location: contact.php");
  exit;
}

$mail = new PHPMailer(true);

try {
  // SMTP config
  $mail->isSMTP();
  $mail->Host       = 'smtp.gmail.com';
  $mail->SMTPAuth   = true;

  // IMPORTANT: use the same gmail here and in setFrom
  $mail->Username   = 'sagar.sarna.458907@gmail.com';
  $mail->Password   = 'blze pqsd mvqv lotp'; // <-- CHANGE THIS (you exposed it)
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
  $mail->Port       = 587;

  // Sender (should match Username for Gmail)
  $mail->setFrom('sagar.sarna.458907@gmail.com', 'Portfolioz Contact Form');

  // Receiver (your personal mail)
  $mail->addAddress('sagar.sarna.458907@gmail.com', 'Sagar Sarna');

  // Optional: Reply-to user
  $mail->addReplyTo($email, $name);

  $mail->isHTML(true);
  $mail->Subject = "[Portfolioz] New Contact Form Message";

  $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
  $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
  $safePhone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
  $safeMsg = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

  $mail->Body = "
    <h3>New contact form message</h3>
    <p><strong>Name:</strong> {$safeName}</p>
    <p><strong>Email:</strong> {$safeEmail}</p>
    <p><strong>Phone:</strong> {$safePhone}</p>
    <p><strong>Message:</strong><br>{$safeMsg}</p>
  ";

  $mail->AltBody = "New contact form message\n\n"
    . "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\n\nMessage:\n{$message}";

  $mail->send();

  $_SESSION['status'] = "Thank you for contacting me. I will reply soon!";
  $_SESSION['status_type'] = "success";
  header("Location: contact.php");
  exit;

} catch (Exception $e) {
  $_SESSION['status'] = "Mailer Error: " . $mail->ErrorInfo;
  $_SESSION['status_type'] = "error";
  header("Location: contact.php");
  exit;
}
