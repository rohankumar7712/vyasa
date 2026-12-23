<?php
// ========================================================
// EMAIL DISPATCH CONFIGURATION & HELPER
// ========================================================

require_once __DIR__ . '/constants.php';

/**
 * Send an email notification using PHP mail() or configure SMTP.
 *
 * @param string $to Recipient email address
 * @param string $subject Email subject
 * @param string $htmlBody HTML message content
 * @param string|null $replyTo Optional reply-to address
 * @return bool
 */
function send_email_notification(string $to, string $subject, string $htmlBody, ?string $replyTo = null): bool {
    $senderEmail = 'noreply@vyasainternational.com';
    $senderName = 'Vyasa International School';

    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=utf-8';
    $headers[] = 'From: ' . $senderName . ' <' . $senderEmail . '>';
    if ($replyTo) {
        $headers[] = 'Reply-To: ' . $replyTo;
    }
    $headers[] = 'X-Mailer: PHP/' . phpversion();

    // In local dev without sendmail configured, log to file so emails don't fail silently
    if (APP_ENV === 'development' && empty(ini_get('SMTP'))) {
        $logDir = ROOT_PATH . '/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $logFile = $logDir . '/mail.log';
        $logEntry = "[" . date('Y-m-d H:i:s') . "] TO: {$to} | SUBJECT: {$subject}\nBODY:\n{$htmlBody}\n-----------------------------------\n";
        @file_put_contents($logFile, $logEntry, FILE_APPEND);
        return true;
    }

    return @mail($to, $subject, $htmlBody, implode("\r\n", $headers));
}

