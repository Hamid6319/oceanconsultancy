<?php
// Include your database connection file or establish a connection here
require('config.php');
$errors = []; // Initialize an array to store errors
$usernameExists = false;
$emailExists = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if username already exists
    $usernameCheckQuery = "SELECT * FROM adminsignup WHERE username = '$username'";
    $usernameCheckResult = mysqli_query($con, $usernameCheckQuery);

    if (mysqli_num_rows($usernameCheckResult) > 0) {
        $errors[] = 'Username already exists. Please choose a different username.';
        $usernameExists = true;
    } else {
        // Check if email already exists
        $emailCheckQuery = "SELECT * FROM adminsignup WHERE email = '$email'";
        $emailCheckResult = mysqli_query($con, $emailCheckQuery);

        if (mysqli_num_rows($emailCheckResult) > 0) {
            $errors[] = 'Email already exists. Please choose a different email address.';
            $emailExists = true;
        } else {
            // Insert the new user into the database
            $insertQuery = "INSERT INTO adminsignup (username, email, password) VALUES ('$username', '$email', '$password')";
            mysqli_query($con, $insertQuery);

            // Redirect to the login page after successful registration
            header('Location: AdminLogin.php');
            exit(); // Ensure that no further code is executed after the redirect
        }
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
    <title>Admin SignUp</title>
    <!-- Add your CSS styles or include the stylesheet -->
    <style>
        <?php include "AdminSignup.css" ?>
    </style>
</head>
<body>



    <!-- HeroSection -->
    <div class="HeroSection">
        <h1 style="z-index:1">ADMIN SIGNUP PAGE</h1>
    </div>

<!-- Form Div -->
<div style="display:flex;justify-content:center">
<form class="LoginForm"  style="margin-left: 100px;" method="post" >
    <div class="login-container" id="login">
        <div class="top">
            <header style="color:#008CBA; font-size:25px ; text-align: center;"><b>Admin Sign Up</b></header>
        </div>
        <br>
        <span class="error-message" style="color: red; font-weight: bold;font-size:12px" id="AllFieldErrror"></span>
        <div class="input-box">
            <input type="text" class="input-field" name="username" placeholder="Username" id="username" maxlength="20">
            <i class="bx bx-user"></i>
        </div>
        <div class="input-box" style="margin-top:10px">
            <input type="text" class="input-field" name="email" placeholder="Email Address" id="email_address">
            <i class="bx bx-user"></i>
            <br>
            <span class="error-message" style="color: red; font-weight: bold; font-size:12px" id="email-error"></span>
        </div>
        <div class="input-box" style="margin-top:10px">
            <input type="password" class="input-field" name="password" placeholder="Password"  id="login-password"  maxlength="8">
            <i class="bx bx-lock-alt"></i>
            <span class="password-toggle" onclick="togglePassword()">
                <i class="bx bx-hide"></i>
            </span>
            <br>
            <span class="error-message" id="password-error" style="font-size:12px"></span>
        </div>
        
        <div class="input-box" style="margin-top:10px"> 
            <input type="password" class="input-field" placeholder="Confirm Password" id="confirm-password"  maxlength="8">
            <span class="Confirmpassword-toggle" onclick="confirmtogglepassword()">
                <i class="bx bx-hide"></i>
            </span>
            <i class="bx bx-lock-alt" style="margin-left: 9px;"></i>
            <br>
            <span class="error-message" id="Confirmpassword-error" style="font-size:12px"></span>
        </div>
     
        <div class="input-box" style="margin-top:10px">
            <input type="submit" class="submit" value="Signup" onclick="return validateLogin()">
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

    function clearErrorMessages() {
        document.getElementById('email-error').innerText = '';
        document.getElementById('password-error').innerText = '';
        document.getElementById('Confirmpassword-error').innerText = '';
    }

    function validateLogin() {
        var email = document.getElementById('email_address').value;
        var password = document.getElementById('login-password').value;
        var confirmPassword = document.getElementById('confirm-password').value;
        var firstName = document.getElementById('username').value;

        // Check if any of the fields are empty
        if (!email || !password || !confirmPassword || !firstName) {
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

     // Check for username and email existence flags and show alert messages
     if(<?php echo json_encode($usernameExists); ?>) {
        setTimeout(function() {
            alert('Username already exists. Please choose a different username.');
        }, 100);
    }

    if(<?php echo json_encode($emailExists); ?>) {
        setTimeout(function() {
            alert('Email already exists. Please choose a different email address.');
        }, 100);
    }
</script>

</body>
</html>
