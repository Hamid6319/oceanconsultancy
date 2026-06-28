<?php
require("config.php");
session_start();

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    // Check Single User Table
    $user_query = "SELECT * FROM singleuserdetail WHERE email='$email'";
    $user_result = mysqli_query($con, $user_query);

    if (mysqli_num_rows($user_result) === 1) {
        $user_row = mysqli_fetch_assoc($user_result);

        $user_id =  $user_row['user_id'];
        $accountType = $user_row['accountType'];

        if ($user_row['is_verified'] != 1) {
            $error_message = "Please <a href='verify.php?user_id={$user_id}&type={$accountType}'>verify your account</a> before logging in.";
        } elseif ($user_row['password'] === $password) {
            // Successful Single User Login
            $_SESSION['user_id'] = $user_row['user_id'];
            $_SESSION['email'] = $email;

            echo "<script>
                    localStorage.setItem('loggedInUser', '$email');
                    window.location.href = './User-Pages/Services.php';
                  </script>";
            exit();
        } else {
            $error_message = "Incorrect password";
        }
    } else {
        // Check Company User Table
        $company_query = "SELECT * FROM companyuserdetail WHERE email_company='$email'";
        $company_result = mysqli_query($con, $company_query);

        if (mysqli_num_rows($company_result) === 1) {
            $company_row = mysqli_fetch_assoc($company_result);
            $user_id =  $company_row['user_id'];
            $accountType = $company_row['accountType'];
            if ($company_row['is_verified'] != 1) {
                $error_message = "Please <a href='verify.php?user_id={$user_id}&type={$accountType}'>verify your account</a> before logging in.";
            } elseif ($company_row['company_password'] === $password) {
                // Successful Company User Login
                $_SESSION['user_id'] = $company_row['user_id']; 
                $_SESSION['email_company'] = $email;

                echo "<script>
                        localStorage.setItem('loggedInUser', '$email');
                        window.location.href = './User-Pages/Services.php';
                      </script>";
                exit();
            } else {
                $error_message = "Incorrect company password";
            }
        } else {
            $error_message = "Email not found";
        }
    }
}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <script>
    // Clear sessionStorage when this page loads
    sessionStorage.removeItem("selectedForm");
  </script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        <?php include("./CSS/LoginUser.css")?>
        .error-container {
            color: red;
            background-color: #f8d7da;
            border-color: #f5c6cb;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .error-message {
            margin: 0;
        }
    </style>
</head>
<body>

<div class="MainDiv-Home">
    <!-- Login Form  -->
<div class="box">
  <div class="login">
    <div class="loginBx">
      <h2>
             OceanConsultancy
             <br><br>
        <!-- <i class="fa-solid fa-right-to-bracket"></i>
          Login
        <i class="fa-solid fa-heart"></i> -->
        
      </h2>
       <div class="group">
        <a href="./ResetPassword.php" style="margin-left: 55px;">Forgot Password</a>
        <a href="./SignupUser.php" style="margin-right: 55px;">Sign up</a>
      </div>
      <br>
      <?php if (!empty($error_message)): ?>
                    <div class="error-container">
                        <p class="error-message"><?php echo $error_message; ?></p>
                    </div>
      <?php endif; ?>
      <form class="form" action="Home.php" method="post"> 
      <input type="email" class="Email-Input"  placeholder="Email" name="email" required>
      <br> <br>
      <input type="password" id="login-password" class="Password-Input" placeholder="Password" name="password" required>
       <br>
      <button type="submit" class="btn">Login</button>
      <br>
     
      </form> 
    </div>
  </div>
</div>
</body>
</html>

<script src="Script.js"></script>
<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>