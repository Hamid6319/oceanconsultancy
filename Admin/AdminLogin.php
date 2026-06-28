<?php
require("./config.php");
session_start();

// Include your database connection code here

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if the username exists in the database
    $username_query = "SELECT * FROM adminsignup WHERE username='$username'";
    $username_result = mysqli_query($con, $username_query);

    if (mysqli_num_rows($username_result) == 1) {
        // Username exists, now check the password
        $password_query = "SELECT * FROM adminsignup WHERE username='$username' AND password='$password'";
        $password_result = mysqli_query($con, $password_query);

        if (mysqli_num_rows($password_result) == 1) {
            // Successful login
            $_SESSION['username'] = $username;
            header("Location: ./AdminDashboard/Admindashboard.php");
            exit();
        } else {
            // Failed login - Incorrect password
            $error_message = "Password is incorrect";
        }
    } else {
        // Failed login - Username not found
        $error_message = "Username not found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="./login.css">
     <!-- Add the Boxicons stylesheet -->
 <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

 
<!-- PHP STYLE -->
<style>
       <?php include "AdminLogin.css" ?>
</style>
</head>
<body>



    <!-- HeroSection -->
    <div class="HeroSection">
        <h1 style="z-index:1">ADMIN Login PAGE</h1>
    </div>



<div class="MainContainer">
<form class="LoginForm"  method="post">
         
         <div class="login-container" id="login">
         
             <div class="top">
                 <header style="color: #008CBA; font-size:25px ; text-align: center;"><b>Admin Login</b></header>
             </div>
             <!-- Add this where you want to display the error message -->
<span class="error-message" style="color: red; font-weight: bold;" id="login-error"><?php echo isset($error_message) ? $error_message : ''; ?></span>
             <br>
             <div class="input-box">
      <input type="text" class="input-field" name="username" placeholder="Username" id="login-username" require>
                 <i class="bx bx-user"></i>
                 <br>
                 <span class="error-message" style="color: red;font-weight: bold;" id="email-error"></span>
             </div>
             <br>
             <div class="input-box">
 <input type="password" class="input-field"  name="password" placeholder="Password" id="login-password"  maxlength="8" require>
                 <i class="bx bx-lock-alt"></i>
                 <span class="password-toggle" onclick="togglePassword()">
                     <i class="bx bx-hide"></i>
                 </span>
               
                 <br>
                 <span class="error-message" id="password-error"></span>
             </div>
             <br>
             <div class="input-box">
                 <input type="submit" class="submit" value="login" onclick="validateLogin()">
             </div>
             <br>
             <div class="two-col">
                 <div class="two">
                     <label><a href="AdminForgetPassword.php">Forgot password?</a></label>
                 </div>
                 <br>
                 <span class="SpanText">Don't have an account? <a class="SignUpText" href="AdminSignup.php" onclick="register()"><b>Sign Up</b></a></span>
             </div>
         </div>
     </form>


</div>
</body>
</html>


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
        var email = document.getElementById('login-username').value;
        var password = document.getElementById('login-password').value;
    

        // Reset error messages
        document.getElementById('email-error').innerText = '';
        document.getElementById('password-error').innerText = '';
        document.getElementById('EmptyFieldError').innerText = '';
     

        // Check if any of the fields are empty
        if (!email || !password ) {
            document.getElementById('EmptyFieldError').innerText = 'All fields must be filled';
            return;
        }

        // Validate email
        if (!validateEmail(email)) {
            document.getElementById('email-error').innerText = 'Invalid email address';
            return;
        }
          // Validate password
          if (!validatePassword(password)) {
            document.getElementById('password-error').innerText = 'Password should have at least 8 letters including 1 symbol, 1 uppercase letter, and 1 number';
            return;
        }


    }
</script>

