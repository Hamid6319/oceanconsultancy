<?php

require('config.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

if (isset($_GET['user_id']) && isset($_GET['type'])) {
    $userID = $_GET['user_id'];
    $userType = $_GET['type'];
    $table = $userType == 'single' ? 'singleuserdetail' : 'companyuserdetail';
    $emailField = $userType == 'single' ? 'email' : 'email_company';
    $usernameField = $userType == 'single' ? 'username' : 'username_company';

    $query = "SELECT $emailField, $usernameField, verification_code FROM $table WHERE user_id = '$userID'";
    $result = mysqli_query($con, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        $email = $row[$emailField];
        $username = $row[$usernameField];
        $verificationCode = $row['verification_code'];

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username   = 'syedhamza12233@gmail.com';
            $mail->Password   = 'kvnvouzdlosoudgw';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            $mail->setFrom('syedhamza12233@gmail.com', 'Ocean Consultancy');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Verify Your Email';
            $mail->Body = "Dear $username,<br><br>Your verification code is <b>$verificationCode</b>.<br><br>Please use this code to verify your account.<br><br>Thank you!";

            $mail->send();
            echo "Verification email sent";
        } catch (Exception $e) {
            echo "Verification email could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
}
?>