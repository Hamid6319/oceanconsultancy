<?php
require('config.php');

$error_message = ''; // wrong code message (only when still valid)
$success_message = ''; // verified message
$is_expired = false; // true when code expired
$show_timer = false;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

// RESEND handler
if (isset($_GET['resend_code'])) {
    $userID = $_GET['user_id'] ?? '';
    $userType = $_GET['type'] ?? '';

    $table = $userType === 'single' ? 'singleuserdetail' : 'companyuserdetail';
    $emailField = $userType === 'single' ? 'email' : 'email_company';

    $query = "SELECT $emailField FROM $table WHERE user_id = '" . mysqli_real_escape_string($con, $userID) . "'";
    $result = mysqli_query($con, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        $email = $row[$emailField];

        // Generate new code & store timestamp
        $newVerificationCode = rand(100000, 999999);
        date_default_timezone_set('Asia/Karachi');
        $codeGeneratedAt = date('Y-m-d H:i:s');
        $updateQuery = "UPDATE $table SET verification_code = '$newVerificationCode', code_generated_at = '$codeGeneratedAt' WHERE user_id = '" . mysqli_real_escape_string($con, $userID) . "'";
        mysqli_query($con, $updateQuery);

        // send email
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
            $mail->Subject = 'New Verification Code';
            $mail->Body = "Dear user,<br><br>Your new verification code is <b>$newVerificationCode</b>.<br><br>Please use this code to verify your account.<br><br>Thank you!";
            $mail->send();

            // redirect to same page so we avoid duplicate resend if user refreshes,
            // include just_resent=1 so client-side timer can use fresh time if we want
            header("Location: verify.php?user_id=" . urlencode($userID) . "&type=" . urlencode($userType) . "&just_resent=1");
            exit;
        } catch (Exception $e) {
            $error_message = 'Email could not be sent. Error: ' . $mail->ErrorInfo;
        }
    } else {
        $error_message = 'User not found.';
    }
}

// PROCESS POST (verification attempt)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userID = $_POST['user_id'] ?? '';
    $userType = $_POST['type'] ?? '';
    $enteredCode = trim($_POST['verification_code'] ?? '');

    $table = $userType === 'single' ? 'singleuserdetail' : 'companyuserdetail';
    $emailField = $userType === 'single' ? 'email' : 'email_company';

    $query = "SELECT verification_code, code_generated_at, $emailField FROM $table WHERE user_id = '" . mysqli_real_escape_string($con, $userID) . "'";
    $result = mysqli_query($con, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        $savedCode = $row['verification_code'];
        $codeGeneratedAt = $row['code_generated_at'];
        $email = $row[$emailField];

        date_default_timezone_set('Asia/Karachi');

        $currentTime = new DateTime();
        $codeGeneratedTime = DateTime::createFromFormat('Y-m-d H:i:s', $codeGeneratedAt);

        if (!$codeGeneratedTime) {
            // If timestamp couldn't be parsed, treat as expired
            $is_expired = true;
        } else {
            $intervalInSeconds = $currentTime->getTimestamp() - $codeGeneratedTime->getTimestamp();

            if ($intervalInSeconds <= 30) {
                // still valid window
                if ($enteredCode === (string)$savedCode) {
                    // success
                    $updateQuery = "UPDATE $table SET is_verified = 1 WHERE user_id = '" . mysqli_real_escape_string($con, $userID) . "'";
                    mysqli_query($con, $updateQuery);
                    $success_message = 'Your account has been verified successfully.';
                } else {
                    // wrong code but still within time window -> show error, keep timer
                    $error_message = 'Verification code Invalid or Incorrect. Please try again.';
                }
            } else {
                // expired
                $is_expired = true;
            }
        }
    } else {
        $error_message = 'Invalid user.';
    }
}

// Fetch code_generated_at AND email for timer (works for both GET & POST)
$codeGeneratedAt = null;
$userEmail = null; // <-- ADDED
if (isset($_REQUEST['user_id']) && isset($_REQUEST['type'])) {
    $userID = $_REQUEST['user_id'];
    $userType = $_REQUEST['type'];
    $table = $userType === 'single' ? 'singleuserdetail' : 'companyuserdetail';
    $emailField = $userType === 'single' ? 'email' : 'email_company'; // <-- ADDED

    if (isset($_GET['just_resent']) && $_GET['just_resent'] == '1') {
        // If we redirected after resend, use current time so client timer resets
        date_default_timezone_set('Asia/Karachi');
        $codeGeneratedAt = date('Y-m-d H:i:s');
        // Still fetch email even on resend <-- ADDED
        $query = "SELECT $emailField FROM $table WHERE user_id = '" . mysqli_real_escape_string($con, $userID) . "'";
        $result = mysqli_query($con, $query);
        if ($row = mysqli_fetch_assoc($result)) {
            $userEmail = $row[$emailField]; // <-- ADDED
        }
    } else {
        $query = "SELECT code_generated_at, $emailField FROM $table WHERE user_id = '" . mysqli_real_escape_string($con, $userID) . "'";
        $result = mysqli_query($con, $query);
        if ($row = mysqli_fetch_assoc($result)) {
            $codeGeneratedAt = $row['code_generated_at'];
            $userEmail = $row[$emailField]; // <-- ADDED
        }
    }
}

// Decide whether to render timer JS
$show_timer = !empty($codeGeneratedAt) && $success_message === '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(120deg, #6a11cb, #2575fc);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
        }
        h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 20px;
        }
        label {
            font-size: 16px;
            color: #555;
            display: block;
            margin-bottom: 10px;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 2px solid #ccc;
            border-radius: 4px;
            margin-bottom: 20px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus {
            border-color: #007BFF;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007BFF;
            color: #fff;
            font-size: 18px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #0056b3;
        }
        .error-message {
            padding: 10px;
            background-color: #f44336;
            color: white;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
        }
        .success-message {
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
        }
        .loading-spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #007BFF;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

    </style>
</head>
<body>
<div class="container">

    <div style="display:flex ; gap :30px ; align-items:center; justify-content: center; margin-bottom: 20px;">
        <a href="./SignupUser.php" id="backarrow2" onclick="backpopup()">
            <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px;"></i>
        </a>
        <h2>Verify Your Email</h2>
    </div>

    <?php if ($_SERVER["REQUEST_METHOD"] != "POST" && (isset($_GET['just_resent']) || !isset($_GET['resend_code']))): ?>
        <div class="success-message" style="background-color:#4CAF50;" id="code-sent-email">
            Verification code has been sent to <strong><?= htmlspecialchars($userEmail ?? 'your email') ?></strong>
        </div>
    <?php endif; ?>

    <!-- Expired message. If the server already determined it's expired (e.g. user posted after expiry),
         show it immediately. Otherwise it's hidden and client timer will reveal it when JS expiry fires. -->
    <div id="expiredMessage" class="error-message" style="display: <?php echo $is_expired ? 'block' : 'none'; ?>;">
        Verification code has expired.
    </div>

    <?php if ($show_timer && $success_message == ''): ?>
        <div id="timer" style="font-size:18px; color:#007BFF; margin-bottom:15px;">
            Code expires in <span id="countdown">30</span> seconds
        </div>
    <?php endif; ?>

    <?php if ($success_message == ''): ?>
        <form method="POST" id="verifyForm">
            <input type="hidden" name="user_id" value="<?= htmlspecialchars($_REQUEST['user_id'] ?? '') ?>">
            <input type="hidden" name="type" value="<?= htmlspecialchars($_REQUEST['type'] ?? '') ?>">
            <label for="verification_code">Enter Verification Code:</label>
            <input type="text" name="verification_code" required>
            <button type="submit">Verify</button>
        </form>
    <?php endif; ?>

    <br>

    <!-- Server-side wrong-code message (shown only when code still valid on server) -->
    <?php if ($error_message != ''): ?>
        <div id="serverError" class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <!-- Resend button is hidden by default and will be displayed by JS only when timer ends.
         Also if server set $is_expired (user submitted after expiry) we show it immediately below. -->
    <form method="GET" id="resendCodeForm" style="display: <?php echo $is_expired ? 'block' : 'none'; ?>; margin-top: 15px;">
        <input type="hidden" name="user_id" value="<?= htmlspecialchars($_REQUEST['user_id'] ?? '') ?>">
        <input type="hidden" name="type" value="<?= htmlspecialchars($_REQUEST['type'] ?? '') ?>">
        <button type="submit" name="resend_code" formnovalidate>Resend Code</button>
    </form>

    <br>

    <?php if ($success_message != ''): ?>
        <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
        <div class="loading-spinner" id="loadingSpinner"></div>
        <script>
            setTimeout(function() {
                window.location.href = './Home.php';
            }, 3000);
        </script>
    <?php endif; ?>

</div>
</body>
</html>

<script>
    // Prevent resubmission warning
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>

<script>
<?php if ($show_timer && $success_message == '' && $codeGeneratedAt): ?>
document.addEventListener("DOMContentLoaded", function () {
    // parse server time (YYYY-MM-DD HH:MM:SS -> replace space with 'T' for cross-browser)
    let codeGeneratedAt = new Date("<?= htmlspecialchars($codeGeneratedAt) ?>".replace(' ', 'T'));
    const now = new Date();
    const expiryTime = new Date(codeGeneratedAt.getTime() + 30 * 1000);
    let timeLeft = Math.floor((expiryTime - now) / 1000);

    const countdownEl = document.getElementById('countdown');
    const timerDiv = document.getElementById('timer');
    const expiredMessageDiv = document.getElementById('expiredMessage');
    const codeSendEmail = document.getElementById('code-sent-email');
    const resendCodeForm = document.getElementById('resendCodeForm');
    const serverError = document.getElementById('serverError');

    if (timeLeft < 0) timeLeft = 0;
    if (countdownEl) countdownEl.textContent = timeLeft;

    const timerInterval = setInterval(function () {
        if (timeLeft > 0) {
            timeLeft--;
            if (countdownEl) countdownEl.textContent = timeLeft;
        } else {
            clearInterval(timerInterval);

            // When timer ends, hide server-side wrong-code error (if present),
            // show expired message and the resend button.
            if (serverError) {
                serverError.style.display = 'none';
            }
            if (expiredMessageDiv) {
                expiredMessageDiv.style.display = 'block';
            }
            if (timerDiv) {
                timerDiv.style.display = 'none';
            }
            if (codeSendEmail) {
                codeSendEmail.style.display = 'none';
            }
            if (resendCodeForm) {
                resendCodeForm.style.display = 'block';
            }
        }
    }, 1000);
});
<?php endif; ?>
</script>

<script>
    // Remove just_resent from URL after showing the "sent" message once
    window.addEventListener("DOMContentLoaded", function () {
        if (window.location.search.includes("just_resent=1")) {
            const url = new URL(window.location.href);
            url.searchParams.delete("just_resent");
            window.history.replaceState({}, document.title, url.pathname + url.search);
        }
    });
</script>