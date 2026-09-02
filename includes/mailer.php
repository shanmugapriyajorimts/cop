<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require_once __DIR__ . '/../vendor/autoload.php';

/**
 * Sends an email using SMTP (Gmail).
 *
 * @param string $to            Recipient email address
 * @param string $subject       Email subject
 * @param string $body          HTML email body content
 * @param string $fromName      Name of the sender to display
 * @param string $replyToEmail  Email address for reply-to header
 * @param string|null $replyToName Name for reply-to header (optional)
 * @param array  $attachments   Optional array of ['path' => ..., 'name' => ...] for file attachments
 * @return array Array with 'success' (bool) and 'message' (string)
 */
function send_smtp_mail($to, $subject, $body, $fromName = 'Website Form', $replyToEmail = null, $replyToName = null, $attachments = []) {
    $mail = new PHPMailer(true);

    // Capture SMTP debug output
    $debugOutput = '';

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'shanmugapriya.jorimts@gmail.com';
        $mail->Password   = 'smvtiagutdeswhwo';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->Timeout    = 30;

        // Capture debug output (level 2 = connection + commands)
        $mail->SMTPDebug  = 2;
        $mail->Debugoutput = function($str, $level) use (&$debugOutput) {
            $debugOutput .= $str . "\n";
        };

        // Recipients
        // Gmail SMTP requires the From address to be the authenticated user
        $mail->setFrom('shanmugapriya.jorimts@gmail.com', $fromName);

        // Support both a single email string, comma-separated string, or an array of emails
        $recipients = is_array($to) ? $to : array_map('trim', explode(',', $to));
        foreach ($recipients as $recipient) {
            if (!empty($recipient) && filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                $mail->addAddress($recipient);
            }
        }

        // Add reply-to header so admin can reply directly to the person who filled the form
        if ($replyToEmail) {
            $mail->addReplyTo($replyToEmail, $replyToName ?: '');
        }

        // Add file attachments (e.g. donation receipts)
        if (!empty($attachments)) {
            foreach ($attachments as $file) {
                if (!empty($file['path']) && file_exists($file['path'])) {
                    $mail->addAttachment($file['path'], $file['name'] ?? basename($file['path']));
                }
            }
        }

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        // Plain text version of the body for non-HTML email clients
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>'], "\n", $body));

        $mail->send();
        return ['success' => true, 'message' => 'Message sent successfully.'];
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => "Mailer Error: {$mail->ErrorInfo} | Debug: " . substr($debugOutput, -500)
        ];
    }
}
