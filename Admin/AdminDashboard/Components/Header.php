<?php
require('../config.php');

session_start();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metro Project</title>
     <!-- Include Font Awesome CSS -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Feedback</title>
    <!-- Add your CSS styles or include the stylesheet -->
    <style>
        <?php include "Header.css" ?>
    </style>
</head>
<body>
    <div class="MainDiv">
        <!-- Project Name -->
        <div>
            <h1 class="Project">Ocean Consultancy</h1>
        </div>
    
        <!-- Logged-in User with Logout Icon -->
        <div>
            <h2 class="Username">
                <?php echo $_SESSION['username']?>
                <a href="AdminLogout.php" style="color:red"><i class="fas fa-sign-out-alt"></i></a>
            </h2>
        </div>
    
        <!-- Navbar -->
        <nav>
            <ul>
                <li><a href="./AdminDashboard.php">Home</a></li>
            </ul>
        </nav>
    </div>
</body>
</html>
