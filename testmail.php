<?php
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'naman.techmarbles@gmail.com';
$mail->Password = 'zyhgzljkmucnmoez';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->SMTPDebug = 2;
$mail->Debugoutput = 'html';

$mail->setFrom('naman.techmarbles@gmail.com', 'Test Mail');
$mail->addAddress('naman.techmarbles@gmail.com');

$mail->Subject = 'Test Email';
$mail->Body = 'This is a test email';

if ($mail->send()) {
    echo "MAIL SENT";
} else {
    echo "FAILED";
}
