<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/env_loader.php';
require_once __DIR__ . '/vendor/autoload.php';

function sendEmail($to, $subject, $message, $attachments = [])
{
    $smtpHost = app_env('SMTP_HOST');
    $smtpUsername = app_env('SMTP_USERNAME');
    $smtpPassword = app_env('SMTP_PASSWORD');
    $smtpPort = (int) app_env('SMTP_PORT', '587');
    $smtpEncryption = strtolower((string) app_env('SMTP_ENCRYPTION', 'tls'));
    $fromEmail = app_env('SMTP_FROM_EMAIL');
    $fromName = app_env('SMTP_FROM_NAME', 'InternApply');

    if (!$smtpHost || !$smtpUsername || !$smtpPassword || !$fromEmail) {
        error_log('InternApply email was not sent: SMTP settings are incomplete.');
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $smtpHost;
        $mail->SMTPAuth = true;
        $mail->Username = $smtpUsername;
        $mail->Password = $smtpPassword;
        $mail->SMTPSecure = $smtpEncryption === 'ssl'
            ? PHPMailer::ENCRYPTION_SMTPS
            : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $smtpPort;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom($fromEmail, $fromName ?: 'InternApply');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = nl2br($message);

        foreach ($attachments as $file) {
            if (isset($file['path'], $file['name']) && is_file($file['path'])) {
                $mail->addAttachment($file['path'], $file['name']);
            }
        }

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('InternApply email error: ' . $mail->ErrorInfo);
        return false;
    }
}
