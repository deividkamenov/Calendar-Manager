<?php

require_once('./PHPMailer-master/src/Exception.php');
require_once('./PHPMailer-master/src/OAuth.php');
require_once('./PHPMailer-master/src/PHPMailer.php');
require_once('./PHPMailer-master/src/SMTP.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Email
{
	public static function SendMail(string $to, string $subject, string $data): bool
	{
		$mail = new PHPMailer(true);
		try {
            //Server settings
            //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = 'echo.fmi.fail';                     //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            $mail->Username   = 'myschedule@grieg.openfmi.net';                     //SMTP username
            $mail->Password   = 'PISS2022!';                               //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom('myschedule@grieg.openfmi.net');
            $mail->addAddress($to);

            //Content
            $mail->Subject = $subject;
            $mail->Body = $data;

            $mail->send();
            return true;
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            return false;
        }
	}
}

?>