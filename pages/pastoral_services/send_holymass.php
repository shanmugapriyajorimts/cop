<?php
/**
 * Holy Mass Intentions Form Mail Handler
 * Receives POST data from the Mass intentions form and sends an email.
 */

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Sanitize & validate inputs
$name      = isset($_POST['name']) ? trim(strip_tags($_POST['name'])) : '';
$email     = isset($_POST['email']) ? trim(strip_tags($_POST['email'])) : '';
$phone     = isset($_POST['phone']) ? trim(strip_tags($_POST['phone'])) : '';
$intention = isset($_POST['intention']) ? trim(strip_tags($_POST['intention'])) : '';

// Basic validation
if (empty($name) || empty($email) || empty($phone) || empty($intention)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

// --- Email Configuration ---
require_once __DIR__ . '/../../includes/mailer.php';

$to = 'shanmugapriya.jorimts@gmail.com,nirmalapaulraj@gmail.com,indianpassionists@gmail.com';
// $to = 'shanmugapriya.jorimts@gmail.com,nirmalapaulraj@gmail.com';
$emailSubject = '[CP Holy Mass Intention] Submission by ' . $name;

$emailBody = '
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <style>
    body { font-family: Arial, sans-serif; background: #f9f6f0; color: #1e1e1e; margin: 0; padding: 0; }
    .wrapper { max-width: 600px; margin: 30px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
    .header { background: linear-gradient(145deg, #b8943e, #e4c580); padding: 28px 32px; text-align: center; }
    .header h2 { color: #fff; margin: 0; font-size: 22px; letter-spacing: 1px; }
    .body { padding: 32px; }
    .field { margin-bottom: 18px; }
    .field-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #7c1a1a; margin-bottom: 4px; }
    .field-value { font-size: 15px; color: #2a1a14; line-height: 1.6; background: #f9f6f0; padding: 10px 14px; border-radius: 8px; border-left: 3px solid #7c1a1a; }
    .footer { background: #2a1a14; color: #fff; text-align: center; padding: 16px; font-size: 12px; letter-spacing: 0.5px; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="header">
      <h2> New Holy Mass Intention Submission</h2>
    </div>
    <div class="body">
      <div class="field">
        <div class="field-label">Full Name</div>
        <div class="field-value">' . htmlspecialchars($name) . '</div>
      </div>
      <div class="field">
        <div class="field-label">Email Address</div>
        <div class="field-value">' . htmlspecialchars($email) . '</div>
      </div>
      <div class="field">
        <div class="field-label">Phone Number</div>
        <div class="field-value">' . htmlspecialchars($phone) . '</div>
      </div>
      <div class="field">
        <div class="field-label">Mass Intention / Name of the Person</div>
        <div class="field-value" style="white-space: pre-line;">' . htmlspecialchars($intention) . '</div>
      </div>
    </div>
    <div class="footer">
      Passionist Congregation — Holy Mass Intentions
    </div>
  </div>
</body>
</html>
';
// Send the email using the SMTP helper
$result = send_smtp_mail($to, $emailSubject, $emailBody, $name, $email, $name);

if ($result['success']) {
    echo json_encode(['success' => true, 'message' => 'Your Mass Intention has been submitted successfully. We will remember your intention in our prayers.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Sorry, the intention could not be sent. Please try again. Error: ' . $result['message']]);
}
exit;
