
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/vendor/autoload.php';

function sendEmail($to, $subject, $message, $attachments = [])
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        /*$mail->SMTPDebug = 2; // Set to 2 for detailed debug output
        $mail->Debugoutput = 'html'; // Output debug information in HTML format*/
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        /*$mail->Username = 'sesoc2026@gmail.com';
        $mail->Password = 'sclb lzmp wvbl nmvh'; // Use an app password for Gmail*/

        $mail->Username = 'careers.sesoclegacy@gmail.com';
        $mail->Password = 'uqtc kmyd stna gfpk'; // Use an app password for Gmail

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->CharSet = 'UTF-8';

        $mail->setFrom('careers.sesoclegacy@gmail.com', 'SESOC LEGACY');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = nl2br($message);

        // Tambah lampiran PDF
        foreach ($attachments as $file) {
            if (is_file($file['path'])) {
                $mail->addAttachment(
                    $file['path'],
                    $file['name']
                );
            }
        }

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log('Email Error: ' . $mail->ErrorInfo);
        return false;
    }
}