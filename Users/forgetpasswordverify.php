<?php
require('config.php');
session_start();

$error_message   = '';
$success_message = '';
$is_expired      = false;
$codeGeneratedAt = null;
$show_timer      = false;

// ─── RESEND HANDLER ───────────────────────────────────────────────────────────
if (isset($_GET['resend_code'])) {
    $userID   = $_GET['user_id'] ?? '';
    $userType = $_GET['type']    ?? '';

    $table = $userType === 'single' ? 'singleuserdetail' : 'companyuserdetail';

    // Generate new code & save timestamp
    $newVerificationCode = rand(100000, 999999);
    date_default_timezone_set('Asia/Karachi');
    $newCodeGeneratedAt = date('Y-m-d H:i:s');

    $updateQuery = "UPDATE $table SET verification_code = '$newVerificationCode', code_generated_at = '$newCodeGeneratedAt' WHERE user_id = '" . mysqli_real_escape_string($con, $userID) . "'";
    mysqli_query($con, $updateQuery);

    // Send email in background via fetch (same pattern as ResetPassword.php)
    echo "<script>
            fetch('./sendmail_passwordverificationcode.php?user_id=" . urlencode($userID) . "&type=" . urlencode($userType) . "');
            window.location.href = './forgetpasswordverify.php?user_id=" . urlencode($userID) . "&type=" . urlencode($userType) . "&just_resent=1';
          </script>";
    exit;
}

// ─── PROCESS POST (verification attempt) ─────────────────────────────────────
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userID      = $_POST['user_id']               ?? '';
    $userType    = $_POST['type']                  ?? '';
    $enteredCode = trim($_POST['verification_code'] ?? '');

    $table = $userType === 'single' ? 'singleuserdetail' : 'companyuserdetail';

    $query  = "SELECT verification_code, code_generated_at FROM $table WHERE user_id = '" . mysqli_real_escape_string($con, $userID) . "'";
    $result = mysqli_query($con, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        $savedCode       = $row['verification_code'];
        $codeGeneratedAt = $row['code_generated_at'];

        date_default_timezone_set('Asia/Karachi');
        $currentTime       = new DateTime();
        $codeGeneratedTime = DateTime::createFromFormat('Y-m-d H:i:s', $codeGeneratedAt);

        if (!$codeGeneratedTime) {
            $is_expired = true;
        } else {
            $intervalInSeconds = $currentTime->getTimestamp() - $codeGeneratedTime->getTimestamp();

            if ($intervalInSeconds <= 30) {
                if ($enteredCode === (string)$savedCode) {
                    // ✅ Correct — set session and redirect to changepassword.php
                    $_SESSION['reset_user_id']   = $userID;
                    $_SESSION['reset_user_type'] = $userType;
                    $_SESSION['reset_verified']  = true;

                    header("Location: changepassword.php?user_id=" . urlencode($userID) . "&type=" . urlencode($userType));
                    exit;
                } else {
                    $error_message = 'Verification code Invalid or Incorrect. Please try again.';
                }
            } else {
                $is_expired = true;
            }
        }
    } else {
        $error_message = 'Invalid user.';
    }
}

// ─── FETCH code_generated_at FOR TIMER ───────────────────────────────────────
if (isset($_REQUEST['user_id']) && isset($_REQUEST['type'])) {
    $userID   = $_REQUEST['user_id'];
    $userType = $_REQUEST['type'];
    $table    = $userType === 'single' ? 'singleuserdetail' : 'companyuserdetail';

    if (isset($_GET['just_resent']) && $_GET['just_resent'] == '1') {
        date_default_timezone_set('Asia/Karachi');
        $codeGeneratedAt = date('Y-m-d H:i:s');
    } elseif (empty($codeGeneratedAt)) {
        $query  = "SELECT code_generated_at FROM $table WHERE user_id = '" . mysqli_real_escape_string($con, $userID) . "'";
        $result = mysqli_query($con, $query);
        if ($row = mysqli_fetch_assoc($result)) {
            $codeGeneratedAt = $row['code_generated_at'];
        }
    }
}

$show_timer = !empty($codeGeneratedAt) && $success_message === '' && !$is_expired;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Verify Reset Code</title>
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
            width: 90%;
            margin: 50px auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 30px;
            text-align: center;
        }
        h2 { color: #333; font-size: 24px; margin-bottom: 20px; }
        label { font-size: 16px; color: #555; display: block; margin-bottom: 10px; }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            font-size: 22px;
            letter-spacing: 8px;
            text-align: center;
            border: 2px solid #ccc;
            border-radius: 4px;
            margin-bottom: 20px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus { border-color: #007BFF; outline: none; }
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
        button:hover { background-color: #0056b3; }
        .error-message {
            padding: 10px;
            background-color: #f44336;
            color: white;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .success-message {
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        @keyframes spin {
            0%   { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
<div class="container">

    <div style="display:flex; gap:30px; align-items:center; justify-content:center; margin-bottom:20px;">
        <a href="./ResetPassword.php">
            <i class="fa-solid fa-arrow-left" style="font-size:20px;"></i>
        </a>
        <h2>Reset Password Verification</h2>
    </div>

  <?php if (!isset($_GET['resend_code']) && !$is_expired): ?>
    <div class="success-message" id="code-sent-email">
        Reset Password Verification code has been sent to 
        <strong><?= htmlspecialchars($_SESSION['reset_email'] ?? 'your email') ?></strong>
    </div>
<?php endif; ?>

    <!-- Expired message -->
    <div id="expiredMessage" class="error-message" style="display:<?php echo $is_expired ? 'block' : 'none'; ?>;">
        Reset Password Verification code has expired.
    </div>

    <!-- Countdown timer -->
    <?php if ($show_timer): ?>
        <div id="timer" style="font-size:18px; color:#007BFF; margin-bottom:15px;">
            Code expires in <span id="countdown">30</span> seconds
        </div>
    <?php endif; ?>

    <!-- Verify form -->
    <form method="POST" id="verifyForm">
        <input type="hidden" name="user_id" value="<?= htmlspecialchars($_REQUEST['user_id'] ?? '') ?>">
        <input type="hidden" name="type"    value="<?= htmlspecialchars($_REQUEST['type']    ?? '') ?>">
        <label for="verification_code">Enter Verification Code:</label>
        <input type="text" name="verification_code" maxlength="6" required>
        <button type="submit">Verify</button>
    </form>

    <br>

    <!-- Wrong-code error -->
    <?php if ($error_message !== ''): ?>
        <div id="serverError" class="error-message"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <!-- Resend form — shown only when timer ends or already expired -->
    <form method="GET" id="resendCodeForm" style="display:<?php echo $is_expired ? 'block' : 'none'; ?>; margin-top:15px;">
        <input type="hidden" name="user_id" value="<?= htmlspecialchars($_REQUEST['user_id'] ?? '') ?>">
        <input type="hidden" name="type"    value="<?= htmlspecialchars($_REQUEST['type']    ?? '') ?>">
        <button type="submit" name="resend_code" formnovalidate>Resend Code</button>
    </form>

</div>

<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>

<script>
<?php if ($show_timer && $codeGeneratedAt): ?>
document.addEventListener("DOMContentLoaded", function () {
    let codeGeneratedAt = new Date("<?= htmlspecialchars($codeGeneratedAt) ?>".replace(' ', 'T'));
    const now        = new Date();
    const expiryTime = new Date(codeGeneratedAt.getTime() + 30 * 1000);
    let timeLeft     = Math.floor((expiryTime - now) / 1000);

    const countdownEl       = document.getElementById('countdown');
    const timerDiv          = document.getElementById('timer');
    const expiredMessageDiv = document.getElementById('expiredMessage');
    const codeSentEmail     = document.getElementById('code-sent-email');
    const resendCodeForm    = document.getElementById('resendCodeForm');
    const serverError       = document.getElementById('serverError');

    if (timeLeft < 0) timeLeft = 0;
    if (countdownEl) countdownEl.textContent = timeLeft;

    const timerInterval = setInterval(function () {
        if (timeLeft > 0) {
            timeLeft--;
            if (countdownEl) countdownEl.textContent = timeLeft;
        } else {
            clearInterval(timerInterval);
            if (serverError)       serverError.style.display       = 'none';
            if (expiredMessageDiv) expiredMessageDiv.style.display = 'block';
            if (timerDiv)          timerDiv.style.display          = 'none';
            if (codeSentEmail)     codeSentEmail.style.display     = 'none';
            if (resendCodeForm)    resendCodeForm.style.display    = 'block';
        }
    }, 1000);
});
<?php endif; ?>
</script>

<script>
    window.addEventListener("DOMContentLoaded", function () {
        if (window.location.search.includes("just_resent=1")) {
            const url = new URL(window.location.href);
            url.searchParams.delete("just_resent");
            window.history.replaceState({}, document.title, url.pathname + url.search);
        }
    });
</script>
</body>
</html>