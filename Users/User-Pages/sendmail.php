<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require('../config.php'); // DB connection

if (isset($_POST['submit'])) {
    // Get values from POST
    $FullName = $_POST['fullName'] ?? '';
    $Email = $_POST['emailFrom'] ?? '';
    $Subject = $_POST['subject'] ?? 'New Service Request';
    $Message = $_POST['message'] ?? '';
    $userId = $_POST['userId'] ?? '';
    $emailTo = $_POST['emailto'] ?? '';
    $selectedServicesData = $_POST['selectedServicesData'] ?? '[]';

    // Decode selected services from JSON
    $selectedServices = json_decode($selectedServicesData, true);

    // Group services by card
    $servicesGrouped = [];
    $servicesList = '';
    if (!empty($selectedServices)) {
        foreach ($selectedServices as $service) {
            $serviceName = htmlspecialchars($service['service']);
            $cardName = htmlspecialchars($service['card']);
            $servicesGrouped[$cardName][] = $serviceName;
        }

        // Prepare email content and DB string
        $servicesArray = [];
        foreach ($servicesGrouped as $card => $services) {
            $groupLine = "$card: " . implode(", ", $services);
            $servicesList .= "<p><strong>$card:</strong> " . implode(", ", $services) . "</p>";
            $servicesArray[] = $groupLine;
        }
    } else {
        $servicesList = '<p>No services selected.</p>';
        $servicesArray = [];
    }

    // Final string for DB
    $services = implode(" | ", $servicesArray);

    // --- DUPLICATE CHECK ---
    $checkStmt = $con->prepare("SELECT COUNT(*) as count FROM user_services WHERE user_id = ? AND services = ?");
    $checkStmt->bind_param("ss", $userId, $services);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    $alreadyStored = $checkResult->fetch_assoc()['count'] ?? 0;
    $checkStmt->close();

    if ($alreadyStored > 0) {
        $_SESSION['status'] = "You have already submitted these services. Duplicate entry prevented.";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit;
    }

    // --- SEND EMAIL ---
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'syedhamza12233@gmail.com';
        $mail->Password   = 'kvnvouzdlosoudgw'; // App password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('syedhamza12233@gmail.com', 'Service Form - Ocean Consultancy');
        $mail->addAddress($emailTo);

        $mail->isHTML(true);
        $mail->Subject = $Subject;
        $mail->Body    = "
            <h3>New Service Request</h3>
            <p><strong>Full Name:</strong> $FullName</p>
            <p><strong>Email:</strong> $Email</p>
            <p><strong>Message:</strong> $Message</p>
            <h4>Selected Services:</h4>
            $servicesList
        ";

        if ($mail->send()) {
            // --- INSERT INTO DATABASE ---
            $versionQuery = $con->prepare("SELECT MAX(row) as latest_version FROM user_services WHERE user_id = ?");
            $versionQuery->bind_param("s", $userId);
            $versionQuery->execute();
            $versionResult = $versionQuery->get_result();
            $latestVersion = $versionResult->fetch_assoc()['latest_version'] ?? 0;
            $versionQuery->close();

            $newVersion = $latestVersion + 1;

            $stmt = $con->prepare("INSERT INTO user_services (username, user_id, services, email_to, email_from, subject, message, row) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssi", $FullName, $userId, $services, $emailTo, $Email, $Subject, $Message, $newVersion);

            if ($stmt->execute()) {
                $_SESSION['status'] = "Thank you! Your request has been sent and recorded.";
            } else {
                $_SESSION['status'] = "Email sent, but failed to save to database: " . $stmt->error;
            }

            $stmt->close();
            $con->close();
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit;
        } else {
            $_SESSION['status'] = "Failed to send email: " . $mail->ErrorInfo;
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit;
        }
    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    header("Location: Services.php");
    exit;
}
?>
