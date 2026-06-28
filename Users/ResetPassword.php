<?php
require('config.php');
session_start();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    } else {
        // Check in singleuserdetail
        $stmt = $con->prepare("SELECT user_id FROM singleuserdetail WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $userID = $row['user_id'];
            $userType = 'single';
            $stmt->close();
        } else {
            $stmt->close();

            // Check in companyuserdetail
            $stmt = $con->prepare("SELECT user_id FROM companyuserdetail WHERE email_company = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $userID = $row['user_id'];
                $userType = 'company';
                $stmt->close();
            } else {
                $stmt->close();
                $errors[] = "No account found with this email address.";
            }
        }

        if (empty($errors)) {
            // Generate a 6-digit verification code
            $verificationCode = rand(100000, 999999);
            date_default_timezone_set('Asia/Karachi');
            $codeGeneratedAt = date('Y-m-d H:i:s');

            // Save code to the correct table
            if ($userType === 'single') {
                $stmt = $con->prepare("UPDATE singleuserdetail SET verification_code = ?, code_generated_at = ? WHERE user_id = ?");
                $stmt->bind_param("sss", $verificationCode, $codeGeneratedAt, $userID);
            } else {
                $stmt = $con->prepare("UPDATE companyuserdetail SET verification_code = ?, code_generated_at = ? WHERE user_id = ?");
                $stmt->bind_param("sss", $verificationCode, $codeGeneratedAt, $userID);
            }
            $stmt->execute();
            $stmt->close();
            $con->close();

            // Store in session
            $_SESSION['reset_email']     = $email;
            $_SESSION['reset_user_id']   = $userID;
            $_SESSION['reset_user_type'] = $userType;

            // Send verification email in background (same pattern as signup)
            echo "<script>
                    fetch('./sendmail_passwordverificationcode.php?user_id=$userID&type=$userType');
                  </script>";

            // Redirect to verify page with user_id and type (same pattern as signup)
            echo "<script>
                    window.location.href = './forgetpasswordverify.php?user_id=$userID&type=$userType';
                  </script>";
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <title>Forgot Password</title>
    <style>
        <?php include("./CSS/ResetPassword.css") ?>

        .error-container {
            margin-bottom: 15px;
            padding: 10px;
            background-color: rgba(244,67,54,0.2);
            color: white;
            border-radius: 5px;
            border-left: 4px solid #f44336;
        }
    </style>
</head>
<body>

<div class="MainDiv-Home">
    <div class="box">
      <div class="login">
        <div class="loginBx">
          <h2>
            <span id="back-arrow" style="cursor: pointer;">&#8592;</span> OceanConsultancy
            <br><br>
            <i class="fa-solid fa-lock"></i>
            Forgot Password
          </h2>

          <p style="color: #ccc; margin-bottom: 15px; font-size: 14px;">
              Enter your registered email address. We'll send you a verification code.
          </p>

          <!-- Display Errors -->
          <?php if (!empty($errors)): ?>
              <div class="error-container">
                  <p><?php echo htmlspecialchars($errors[0]); ?></p>
              </div>
          <?php endif; ?>

          <form class="form" action="ResetPassword.php" method="post">
                <div class="input-container">
                    <input type="email" name="email" placeholder="Enter your registered Email"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                           required>
                </div>

                <button type="submit" class="btn" style="width:73%">Send Verification Code</button>
          </form>
        </div>
      </div>
    </div>
</div>

<script>
    document.getElementById("back-arrow").onclick = function() {
        window.location.href = "./Home.php";
    };

    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>
</body>
</html>