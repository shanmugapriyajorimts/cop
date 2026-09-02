<?php
/**
 * Donate Form Mail Handler
 * Uses the shared send_smtp_mail() helper from includes/mailer.php.
 */

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Sanitize & validate inputs
$donor_name     = isset($_POST['donor_name'])     ? trim(strip_tags($_POST['donor_name']))     : '';
$donor_email    = isset($_POST['donor_email'])    ? trim(strip_tags($_POST['donor_email']))    : '';
$donor_phone    = isset($_POST['donor_phone'])    ? trim(strip_tags($_POST['donor_phone']))    : '';
$donation_cause = isset($_POST['donation_cause']) ? trim(strip_tags($_POST['donation_cause'])) : '';
$transaction_id = isset($_POST['transaction_id']) ? trim(strip_tags($_POST['transaction_id'])) : '';
$donor_message  = isset($_POST['donor_message'])  ? trim(strip_tags($_POST['donor_message']))  : '';

// Basic validation
if (empty($donor_name) || empty($donor_email) || empty($donor_phone) || empty($donation_cause) || empty($transaction_id)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

if (!filter_var($donor_email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

$clean_phone = preg_replace('/[^0-9]/', '', $donor_phone);
if (strlen($clean_phone) !== 10) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid 10-digit mobile number.']);
    exit;
}

// Cause label map
$cause_labels = [
    'education' => 'Education for Underprivileged Children',
    'priests'   => 'Formation of Future Priests',
    'school'    => 'Build a School',
    'music'     => 'Music Ministry & Studio Development',
    'outreach'  => 'Social Outreach Programs',
];
$cause_label = $cause_labels[$donation_cause] ?? htmlspecialchars($donation_cause);

// Load shared SMTP mailer
require_once __DIR__ . '/../../includes/mailer.php';

$to           = 'shanmugapriya.jorimts@gmail.com';
$emailSubject = '[Donation Verification] ' . $cause_label . ' by ' . $donor_name;

$emailBody = '
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <style>
    body { font-family: Arial, sans-serif; background: #f9f6f0; color: #1e1e1e; margin: 0; padding: 0; }
    .wrapper { max-width: 600px; margin: 30px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
    .header { background: linear-gradient(145deg, #2c1810, #4a2c1e); padding: 28px 32px; text-align: center; border-bottom: 3px solid #b88626; }
    .header h2 { color: #e8d5a8; margin: 0; font-size: 22px; letter-spacing: 1px; }
    .body { padding: 32px; }
    .section-title { font-size: 15px; font-weight: 700; color: #2c1810; border-bottom: 2px solid #e8d5a8; padding-bottom: 6px; margin-top: 22px; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
    .field { margin-bottom: 14px; }
    .field-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #b88626; margin-bottom: 4px; }
    .field-value { font-size: 14px; color: #2a1a14; line-height: 1.5; background: #fcfaf7; padding: 8px 12px; border-radius: 6px; border-left: 3px solid #b88626; }
    .footer { background: #2c1810; color: #e8d5a8; text-align: center; padding: 16px; font-size: 12px; letter-spacing: 0.5px; border-top: 1px solid #b88626; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="header">
      <h2>✝ New Donation Verification</h2>
    </div>
    <div class="body">

      <div class="section-title" style="margin-top:0;">Donor Information</div>
      <table style="width:100%;border-collapse:collapse;">
        <tr>
          <td style="width:50%;padding-right:10px;vertical-align:top;">
            <div class="field">
              <div class="field-label">Full Name</div>
              <div class="field-value">' . htmlspecialchars($donor_name) . '</div>
            </div>
          </td>
          <td style="width:50%;padding-left:10px;vertical-align:top;">
            <div class="field">
              <div class="field-label">Email Address</div>
              <div class="field-value">' . htmlspecialchars($donor_email) . '</div>
            </div>
          </td>
        </tr>
        <tr>
          <td style="padding-right:10px;vertical-align:top;">
            <div class="field">
              <div class="field-label">Phone Number</div>
              <div class="field-value">' . htmlspecialchars($donor_phone) . '</div>
            </div>
          </td>
          <td style="padding-left:10px;vertical-align:top;">
            <div class="field">
              <div class="field-label">Allocation Cause</div>
              <div class="field-value">' . $cause_label . '</div>
            </div>
          </td>
        </tr>
      </table>

      <div class="section-title">Transaction Details</div>
      <div class="field">
        <div class="field-label">Transaction Reference / ID</div>
        <div class="field-value">' . htmlspecialchars($transaction_id) . '</div>
      </div>

      ' . (!empty($donor_message) ? '
      <div class="section-title">Additional Notes</div>
      <div class="field">
        <div class="field-value" style="white-space:pre-line;">' . htmlspecialchars($donor_message) . '</div>
      </div>
      ' : '') . '

    </div>
    <div class="footer">
      Passionist Vice-Province of St. Thomas the Apostle — Donation Verification
    </div>
  </div>
</body>
</html>
';

// Handle receipt file attachment (validate before sending)
$attachments = [];
if (isset($_FILES['receipt_file']) && $_FILES['receipt_file']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['receipt_file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'File upload failed. Please try a smaller file under 2MB.']);
        exit;
    }

    $allowed_types = ['image/jpeg', 'image/jpg', 'image/pjpeg', 'image/png', 'application/pdf', 'application/x-pdf', 'application/octet-stream'];
    $allowed_exts  = ['jpg', 'jpeg', 'png', 'pdf'];
    $file_ext      = strtolower(pathinfo($_FILES['receipt_file']['name'], PATHINFO_EXTENSION));
    
    $file_type = '';
    if (function_exists('mime_content_type') && !empty($_FILES['receipt_file']['tmp_name'])) {
        $file_type = mime_content_type($_FILES['receipt_file']['tmp_name']);
    }

    if (!in_array($file_ext, $allowed_exts) && !in_array($file_type, $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Only PDF, JPG, PNG allowed.']);
        exit;
    }

    $file_size = $_FILES['receipt_file']['size'];
    if ($file_size > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'File too large. Maximum 5MB allowed.']);
        exit;
    }

    $attachments[] = [
        'path' => $_FILES['receipt_file']['tmp_name'],
        'name' => 'Receipt_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $donor_name) . '.' . $file_ext
    ];
}

// Send via shared SMTP helper
$result = send_smtp_mail($to, $emailSubject, $emailBody, $donor_name, $donor_email, $donor_name, $attachments);

if ($result['success']) {
    echo json_encode(['success' => true, 'message' => 'Your donation verification has been submitted successfully! We will review and contact you soon. God Bless You!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Sorry, the submission could not be sent. Please try again. ' . $result['message']]);
}
exit;
