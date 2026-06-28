<?php
require('config.php');
$password_message = "";
$password_error = "";
$password_error_not_matched  = "";
$username_error = "";
$redirect_to_login = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username        = $_POST['username'];
    $newPassword     = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    
    $query  = "SELECT * FROM adminsignup WHERE username = '$username'";
    $result = $con->query($query);
    
    if ($result->num_rows > 0) {
        if ($newPassword == $confirmPassword) {
            if (preg_match('/[A-Z]/', $newPassword) && preg_match('/[a-z]/', $newPassword) && preg_match('/\d/', $newPassword)) {
                $hashedPassword = $newPassword;
                $updateQuery    = "UPDATE adminsignup SET password = '$hashedPassword' WHERE username = '$username'";
                if ($con->query($updateQuery) === TRUE) {
                    // $password_message = "Password updated successfully.";
                    $redirect_to_login = true;
                } else {
                    $password_message = "Error updating password: " . $con->error;
                }
            } else {
                $password_error = "Password must contain at least 1 uppercase letter, 1 lowercase letter, and 1 digit.";
            }
        } else {
            $password_error_not_matched = "New password and confirm password do not match.";
        }
    } else {
       $username_error = "Username does not exist.";
    }


}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Add the Boxicons stylesheet -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Registration</title>
    <!-- Add your CSS styles or include the stylesheet -->
    <style>
        <?php
include "AdminForgetPassword.css";
?>
   </style>
</head>
<body>

 <!-- HeroSection -->
 <div class="HeroSection">
        <h1 style="z-index:1">ADMIN RESET PASSWORD PAGE</h1>
    </div>

    <div style="display:flex; justify-content:center">
    <form class="LoginForm"  style="margin-left: 100px;" method="post" >
    <div class="login-container" id="login">
        <div class="top">
            <header style="color: #008CBA; font-size:25px ; text-align: center;"><b>Admin Reset  Password</b></header>
        </div>
        <br>

        <!-- PASSWORD ERROR MESSAGES -->
        <span class="error-message" style="color: red; font-weight: bold;">
        <?php echo $password_message?></span>
        <!-- PASSWORD ERROR  -->
        <span class="error-message" style="color: red; font-weight: bold;">
        <?php echo   $password_error?></span>
          <!-- PASSWORD NOT MATCHED ERROR  -->
          <span class="error-message" style="color: red; font-weight: bold;">
        <?php echo   $password_error_not_matched?></span>

          <!-- USERNAME EXIST ERROR -->
          <span class="error-message" style="color: red; font-weight: bold;">
        <?php echo   $username_error?></span>


        <!-- ALL FIELD ERROR -->
        <span class="error-message" style="color: red; font-weight: bold;" id="AllFieldErrror"></span>
        <div class="input-box">
            <input type="text" class="input-field" name="username" placeholder="Username" id="username" maxlength="20">
            <i class="bx bx-user"></i>
        </div>
        <br>
        <div class="input-box">
            <input type="password" class="input-field" name="password" placeholder="Password"  id="login-password"  maxlength="8">
            <i class="bx bx-lock-alt"></i>
            <span class="password-toggle" onclick="togglePassword()">
                <i class="bx bx-hide"></i>
            </span>
            <br>
            <span class="error-message" id="password-error"></span>
        </div>
        <br>
        <div class="input-box">
            <input type="password" class="input-field" name="confirmPassword" placeholder="Confirm Password" id="confirm-password"  maxlength="8">
            <span class="Confirmpassword-toggle" onclick="confirmtogglepassword()">
                <i class="bx bx-hide"></i>
            </span>
            <i class="bx bx-lock-alt" style="margin-left: 9px;"></i>
            <br>
            <span class="error-message" id="Confirmpassword-error"></span>
        </div>
        <br>
        <div class="input-box">
            <input type="submit" class="submit" value="Forget Password" onclick="return validateLogin()">
        </div>
        <br>
        <div class="two-col">
            <span class="SpanText">Already have an account? 
                <a class="SignUpText" href="AdminLogin.php"><b>login</b></a>
            </span>
        </div>
    </div>                      
</form>
    </div>


<script>
    function validateEmail(email) {
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function validatePassword(password) {
        var passwordRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
        return passwordRegex.test(password);
    }

    function togglePassword() {
        var passwordInput = document.getElementById('login-password');
        var icon = document.querySelector('.password-toggle i');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('bx-hide');
            icon.classList.add('bx-show');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('bx-show');
            icon.classList.add('bx-hide');
        }
    }

    function confirmtogglepassword() {
        var ConfirmpasswordInput = document.getElementById('confirm-password');
        var icon = document.querySelector('.Confirmpassword-toggle i');

        if (ConfirmpasswordInput.type === 'password') {
            ConfirmpasswordInput.type = 'text';
            icon.classList.remove('bx-hide');
            icon.classList.add('bx-show');
        } else {
            ConfirmpasswordInput.type = 'password';
            icon.classList.remove('bx-show');
            icon.classList.add('bx-hide');
        }
    }


    function validateLogin() {
        var password = document.getElementById('login-password').value;
        var confirmPassword = document.getElementById('confirm-password').value;
        var firstName = document.getElementById('username').value;

        // Check if any of the fields are empty
        if (!password || !confirmPassword || !firstName) {
            document.getElementById('AllFieldErrror').innerText = 'All fields must be filled';
            return false;
        }

        // Validate email
        if (!validateEmail(email)) {
            document.getElementById('email-error').innerText = 'Invalid email address';
            return false;
        }

        // Validate password
        if (!validatePassword(password)) {
            document.getElementById('password-error').innerText = 'Password should have at least 8 letters including 1 symbol, 1 uppercase letter, and 1 number';
            return false;
        }

        // Check if password and confirm password match
        if (password !== confirmPassword) {
            document.getElementById('Confirmpassword-error').innerText = 'Confirm Password does not match with Password';
            return false;
        }

        // Proceed with signup logic here
        return true;
    }


    if(<?php echo json_encode($redirect_to_login); ?>) {
        setTimeout(function() {
          
            alert("Password updated successfully.");
            window.location.href = "AdminLogin.php";
       
        }, 100);
    }

</script>

</body>
</html>