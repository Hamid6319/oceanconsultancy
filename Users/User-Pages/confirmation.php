<?php
require('../config.php');
session_start();

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $userEmail = $_POST['user_email'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $user_id = $_POST['user_id'];

    // Validate input (if necessary)

    // Update user_services table
    $sql = "UPDATE user_services 
            SET user_id = '$user_id', user_email = '$userEmail', email = '$email', message = '$message' 
            WHERE username = '$username'";

    // Execute statement
    if ($con->query($sql) === TRUE) {
        $_SESSION['submission_success'] = true;
        $_SESSION['submission_message'] = "Your Message Send Successfully.";
        header("Location: Services.php"); // Redirect to prevent form resubmission (optional)
        exit();
    } else {
        echo "Error updating records: " . $con->error;
    }

    // Close connection
    $con->close();
}
?>
