<?php
require('config.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

if (isset($_GET['user_id']) && isset($_GET['type'])) {
    $userID   = $_GET['user_id'];
    $userType = $_GET['type'];

    $table         = $userType == 'single' ? 'singleuserdetail'  : 'companyuserdetail';
    $emailField    = $userType == 'single' ? 'email'             : 'email_company';
    $usernameField = $userType == 'single' ? 'username'          : 'username_company';

    $query  = "SELECT $emailField, $usernameField, verification_code FROM $table WHERE user_id = '" . mysqli_real_escape_string($con, $userID) . "'";
    $result = mysqli_query($con, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        $email            = $row[$emailField];
        $username         = $row[$usernameField];
        $verificationCode = $row['verification_code'];

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'syedhamza12233@gmail.com';
            $mail->Password   = 'kvnvouzdlosoudgw';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            $mail->setFrom('syedhamza12233@gmail.com', 'Ocean Consultancy');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Ocean Consultancy - Password Reset Code';
            $mail->Body    = "
                <div style='font-family:Arial,sans-serif; max-width:500px; margin:auto; padding:30px; border:1px solid #ddd; border-radius:8px;'>
                    <h2 style='color:#2575fc; text-align:center;'>Ocean Consultancy</h2>
                    <hr style='border:none; border-top:1px solid #eee;'>
                    <p style='font-size:15px; color:#333;'>Dear <strong>$username</strong>,</p>
                    <p style='font-size:15px; color:#333;'>We received a request to reset your password. Use the verification code below:</p>
                    <div style='text-align:center; margin:25px 0;'>
                        <span style='font-size:36px; font-weight:bold; letter-spacing:10px; color:#2575fc; background:#f0f4ff; padding:12px 24px; border-radius:8px; display:inline-block;'>
                            $verificationCode
                        </span>
                    </div>
                    <p style='font-size:13px; color:#888; text-align:center;'>&#9203; This code is valid for <strong>30 seconds</strong> only.</p>
                    <p style='font-size:13px; color:#aaa; text-align:center;'>If you did not request a password reset, please ignore this email.</p>
                    <hr style='border:none; border-top:1px solid #eee; margin-top:20px;'>
                    <p style='font-size:12px; color:#bbb; text-align:center;'>Ocean Consultancy &copy; " . date('Y') . "</p>
                </div>
            ";
            $mail->AltBody = "Dear $username,\n\nYour Ocean Consultancy password reset code is: $verificationCode\n\nThis code is valid for 30 seconds only.\n\nIf you did not request this, ignore this email.";

            $mail->send();
            echo "Email sent successfully.";
        } catch (Exception $e) {
            echo "Email could not be sent. Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "User not found.";
    }
}
?>