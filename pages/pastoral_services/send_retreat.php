<?php
/**
 * Retreat Form Mail Handler
 * Receives POST data from the retreat booking form and sends an email.
 */

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Sanitize & validate inputs
$first_name           = isset($_POST['first_name']) ? trim(strip_tags($_POST['first_name'])) : '';
$last_name            = isset($_POST['last_name']) ? trim(strip_tags($_POST['last_name'])) : '';
$email                = isset($_POST['email']) ? trim(strip_tags($_POST['email'])) : '';
$phone                = isset($_POST['phone']) ? trim(strip_tags($_POST['phone'])) : '';
$retreat_type         = isset($_POST['retreat_type']) ? trim(strip_tags($_POST['retreat_type'])) : '';
$preferred_language   = isset($_POST['preferred_language']) ? trim(strip_tags($_POST['preferred_language'])) : '';
$preferred_location   = isset($_POST['preferred_location']) ? trim(strip_tags($_POST['preferred_location'])) : '';
$preacher_requirement = isset($_POST['preacher_requirement']) ? trim(strip_tags($_POST['preacher_requirement'])) : '';
$from_date            = isset($_POST['from_date']) ? trim(strip_tags($_POST['from_date'])) : '';
$to_date              = isset($_POST['to_date']) ? trim(strip_tags($_POST['to_date'])) : '';
$adults               = isset($_POST['adults']) ? intval($_POST['adults']) : 0;
$children             = isset($_POST['children']) && $_POST['children'] !== '' ? intval($_POST['children']) : 0;
$message              = isset($_POST['Message']) ? trim(strip_tags($_POST['Message'])) : ''; // Name attribute is capitalized "Message" in retreats.php

// Basic validation
if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($retreat_type) || 
    empty($preferred_language) || empty($preferred_location) || empty($preacher_requirement) || 
    empty($from_date) || empty($to_date) || $adults <= 0) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

// Format Dates for better display
$from_date_formatted = date('d-m-Y', strtotime($from_date));
$to_date_formatted   = date('d-m-Y', strtotime($to_date));

// --- Email Configuration ---
require_once __DIR__ . '/../../includes/mailer.php';

// indianpassionists@gmail.com
$to = 'shanmugapriya.jorimts@gmail.com,nirmalapaulraj@gmail.com,indianpassionists@gmail.com';
$fullName = $first_name . ' ' . $last_name;
$emailSubject = '[CP Retreat Enquiry] ' . $retreat_type . ' by ' . $fullName;

$emailBody = '
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <style>
    body { font-family: Arial, sans-serif; background: #f9f6f0; color: #1e1e1e; margin: 0; padding: 0; }
    .wrapper { max-width: 600px; margin: 30px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
    .header { background: linear-gradient(145deg, #b8943e, #e4c580); padding: 28px 32px; text-align: center; }
    .header h2 { color: #e8d5a8; margin: 0; font-size: 22px; letter-spacing: 1px; }
    .body { padding: 32px; }
    .section-title { font-size: 16px; font-weight: 700; color: #2c1810; border-bottom: 2px solid #e8d5a8; padding-bottom: 6px; margin-top: 24px; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
    .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .field { margin-bottom: 14px; }
    .field-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #b88626; margin-bottom: 4px; }
    .field-value { font-size: 14px; color: #2a1a14; line-height: 1.5; background: #fcfaf7; padding: 8px 12px; border-radius: 6px; border-left: 3px solid #b88626; }
    .footer { background: #2c1810; color: #e8d5a8; text-align: center; padding: 16px; font-size: 12px; letter-spacing: 0.5px; border-top: 1px solid #b88626; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="header">
      <h2>New Retreat Booking Request</h2>
    </div>
    <div class="body">
      
      <div class="section-title" style="margin-top: 0;">Contact Information</div>
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="width: 50%; padding-right: 10px; vertical-align: top;">
            <div class="field">
              <div class="field-label">First Name</div>
              <div class="field-value">' . htmlspecialchars($first_name) . '</div>
            </div>
          </td>
          <td style="width: 50%; padding-left: 10px; vertical-align: top;">
            <div class="field">
              <div class="field-label">Last Name</div>
              <div class="field-value">' . htmlspecialchars($last_name) . '</div>
            </div>
          </td>
        </tr>
        <tr>
          <td style="padding-right: 10px; vertical-align: top;">
            <div class="field">
              <div class="field-label">Email Address</div>
              <div class="field-value">' . htmlspecialchars($email) . '</div>
            </div>
          </td>
          <td style="padding-left: 10px; vertical-align: top;">
            <div class="field">
              <div class="field-label">Phone Number</div>
              <div class="field-value">' . htmlspecialchars($phone) . '</div>
            </div>
          </td>
        </tr>
      </table>

      <div class="section-title">Retreat Preferences</div>
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="width: 50%; padding-right: 10px; vertical-align: top;">
            <div class="field">
              <div class="field-label">Retreat Type</div>
              <div class="field-value">' . htmlspecialchars($retreat_type) . '</div>
            </div>
          </td>
          <td style="width: 50%; padding-left: 10px; vertical-align: top;">
            <div class="field">
              <div class="field-label">Preferred Language</div>
              <div class="field-value">' . htmlspecialchars($preferred_language) . '</div>
            </div>
          </td>
        </tr>
        <tr>
          <td style="padding-right: 10px; vertical-align: top;">
            <div class="field">
              <div class="field-label">Preferred Location</div>
              <div class="field-value">' . htmlspecialchars($preferred_location) . '</div>
            </div>
          </td>
          <td style="padding-left: 10px; vertical-align: top;">
            <div class="field">
              <div class="field-label">Preacher Requirement</div>
              <div class="field-value">' . htmlspecialchars($preacher_requirement) . '</div>
            </div>
          </td>
        </tr>
      </table>

      <div class="section-title">Dates & Attendees</div>
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="width: 50%; padding-right: 10px; vertical-align: top;">
            <div class="field">
              <div class="field-label">From Date</div>
              <div class="field-value">' . htmlspecialchars($from_date_formatted) . '</div>
            </div>
          </td>
          <td style="width: 50%; padding-left: 10px; vertical-align: top;">
            <div class="field">
              <div class="field-label">To Date</div>
              <div class="field-value">' . htmlspecialchars($to_date_formatted) . '</div>
            </div>
          </td>
        </tr>
        <tr>
          <td style="padding-right: 10px; vertical-align: top;">
            <div class="field">
              <div class="field-label">Adults</div>
              <div class="field-value">' . $adults . '</div>
            </div>
          </td>
          <td style="padding-left: 10px; vertical-align: top;">
            <div class="field">
              <div class="field-label">Children</div>
              <div class="field-value">' . $children . '</div>
            </div>
          </td>
        </tr>
      </table>

      ' . (!empty($message) ? '
      <div class="section-title">Additional Message</div>
      <div class="field" style="margin-bottom: 0;">
        <div class="field-value" style="white-space: pre-line;">' . htmlspecialchars($message) . '</div>
      </div>
      ' : '') . '

    </div>
    <div class="footer">
      Passionist Retreat Ministry — Booking Enquiry
    </div>
  </div>
</body>
</html>
';

// Send the email using the SMTP helper
$result = send_smtp_mail($to, $emailSubject, $emailBody, $fullName, $email, $fullName);

if ($result['success']) {
    echo json_encode(['success' => true, 'message' => 'Your retreat booking enquiry has been submitted successfully! Our team will contact you soon.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Sorry, the request could not be sent. Please try again. Error: ' . $result['message']]);
}
exit;
