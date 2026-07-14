<?php
/**
 * Centralized Mail Helper
 *
 * Provides a single sendMail() function used by all application pages.
 * SMTP credentials come from environment variables (set in .env).
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../profile/PHPMailer/Exception.php';
require_once __DIR__ . '/../profile/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../profile/PHPMailer/SMTP.php';

/**
 * Send an HTML email via SMTP.
 *
 * @param string $to      Recipient email address
 * @param string $subject Email subject line
 * @param string $body    HTML email body
 * @return bool True on success, false on failure
 */
function sendMail($to, $subject, $body)
{
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = getenv('SMTP_USER') ?: 'smcturbocom@gmail.com';
        $mail->Password   = getenv('SMTP_PASS') ?: '';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = getenv('SMTP_PORT') ?: 587;

        $fromEmail = getenv('SMTP_FROM_EMAIL') ?: $mail->Username;
        $fromName  = getenv('SMTP_FROM_NAME') ?: 'SMC Turbo';

        $mail->setFrom($fromEmail, $fromName);
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Mailer Error: ' . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Build the standard SMC Turbo email template.
 *
 * @param string $heading  Heading message
 * @param string $main     Main content (often a code or amount)
 * @param string $message  Body text
 * @return string HTML email body
 */
function buildEmailBody($heading, $main, $message)
{
    return "<div style='background-color: rgba(39, 40, 51, 0.965); color: white; padding: 2px 7px;'>
        <img style='align-items: center; margin: auto; height: 300px; width: 300px; margin: 3% 0%;' src='../images/logomain.png' alt='SMC Turbo'>
        <h1 style='color: rgb(52, 96, 226); margin: auto; text-align: center; margin: 12px 0px;'>SMC Turbo</h1>
        <h3 style='text-align: center; color: white;'>{$heading}</h3>
        <h1 style='background-color: rgb(52, 96, 226); width: initial; padding: 3% 5%; color: black; text-align: center; margin: 15px 0px; margin: auto;'>{$main}</h1>
        <h3 style='text-align: center; margin: 4% 0% 2% 0%;'>Hi</h3>
        <p>{$message}</p>
        <br><p>Privacy Policy</p><br>   
        <p>2023-2024 Copyrights &copy; smcturbo.com All Rights Reserved</p>
    </div>";
}
