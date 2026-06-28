<?php
require('config.php');
session_start();

// Guard: must have come through verified session
if (!isset($_SESSION['reset_verified']) || $_SESSION['reset_verified'] !== true) {
    header("Location: ResetPassword.php");
    exit();
}

$errors = [];
$success_message = '';

// Get user info from session (set during verify step)
$userID   = $_SESSION['reset_user_id'];
$userType = $_SESSION['reset_user_type'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newPassword     = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validation
    if (empty($newPassword) || empty($confirmPassword)) {
        $errors[] = "Both password fields are required.";
    } elseif ($newPassword !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    } elseif (strlen($newPassword) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    if (empty($errors)) {
        // Hash the password


        // Update in the correct table
        if ($userType === 'single') {
            $stmt = $con->prepare("UPDATE singleuserdetail SET password = ? WHERE user_id = ?");
        } else {
            $stmt = $con->prepare("UPDATE companyuserdetail SET company_password = ? WHERE user_id = ?");
        }

        $stmt->bind_param("ss", $newPassword, $userID);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            // Clear all reset session data
            unset($_SESSION['reset_email']);
            unset($_SESSION['reset_user_id']);
            unset($_SESSION['reset_user_type']);
            unset($_SESSION['reset_verified']);

            $success_message = "Password changed successfully! Redirecting to login...";
            $stmt->close();
            $con->close();
        } else {
            $errors[] = "Failed to update password. Please try again.";
            $stmt->close();
            $con->close();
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
    <title>Change Password</title>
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

        .success-container {
            margin-bottom: 15px;
            padding: 10px;
            background-color: rgba(76,175,80,0.2);
            color: white;
            border-radius: 5px;
            border-left: 4px solid #4CAF50;
            text-align: center;
        }

        @keyframes spin {
            0%   { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .spinner {
            width: 32px;
            height: 32px;
            border: 4px solid rgba(255,255,255,0.4);
            border-top: 4px solid #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 10px auto 0;
        }

        .input-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
            font-size: 20px;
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
            <i class="fa-solid fa-key"></i>
            Change Password
          </h2>

          <!-- Success Message -->
          <?php if (!empty($success_message)): ?>
            <div class="success-container">
                <p><?php echo htmlspecialchars($success_message); ?></p>
                <div class="spinner"></div>
            </div>
            <script>
                setTimeout(function() {
                    window.location.href = "./Home.php";
                }, 3000);
            </script>
          <?php endif; ?>

          <!-- Display Errors -->
          <?php if (!empty($errors)): ?>
              <div class="error-container">
                  <?php foreach($errors as $error): ?>
                      <p><?php echo htmlspecialchars($error); ?></p>
                  <?php endforeach; ?>
              </div>
          <?php endif; ?>

          <?php if (empty($success_message)): ?>
          <form class="form" action="changepassword.php" method="post">

                <!-- New Password -->
                <div class="input-container">
                    <input type="password" id="new_password" name="new_password"
                           placeholder="Enter New Password" required>
                    <span class="password-toggle" onclick="togglePassword('new_password')">
                        <i class="bx bx-hide"></i>
                    </span>
                </div>

                <!-- Confirm Password -->
                <div class="input-container">
                    <input type="password" id="confirm_password" name="confirm_password"
                           placeholder="Confirm New Password" required>
                    <span class="password-toggle" onclick="togglePassword('confirm_password')">
                        <i class="bx bx-hide"></i>
                    </span>
                </div>

                <button type="submit" class="btn" style="width:73%">Change Password</button>
          </form>
          <?php endif; ?>

        </div>
      </div>
    </div>
</div>

<script>
    document.getElementById("back-arrow").onclick = function() {
        window.location.href = "./ResetPassword.php";
    };

    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon  = input.nextElementSibling.querySelector('i');

        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("bx-hide", "bx-show");
        } else {
            input.type = "password";
            icon.classList.replace("bx-show", "bx-hide");
        }
    }

    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>
</body>
</html>
