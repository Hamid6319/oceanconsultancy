<?php
require('../config.php');

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

session_start();
// Get session variables for email
$email = isset($_SESSION['email']) ? $_SESSION['email'] : null;
$email_company = isset($_SESSION['email_company']) ? $_SESSION['email_company'] : null;

$username = null;
$username_company = null;


if ($email) {
    // Single user is logged in
    $userQuery = "SELECT username, user_id, email FROM singleuserdetail WHERE email = ?";
    $stmt = $con->prepare($userQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $userResult = $stmt->get_result();

    if ($userRow = $userResult->fetch_assoc()) {
        $username = $userRow['username'];
        $user_id = $userRow['user_id'];
        $userEmailValue = $userRow['email'];
    } else {
        echo "User not found.";
    }
    $stmt->close();
} elseif ($email_company) {
    // Company user is logged in
    $companyQuery = "SELECT username_company, user_id, email_company FROM companyuserdetail WHERE email_company = ?";
    $stmt = $con->prepare($companyQuery);
    $stmt->bind_param("s", $email_company);
    $stmt->execute();
    $companyResult = $stmt->get_result();

    if ($companyRow = $companyResult->fetch_assoc()) {
        $username_company = $companyRow['username_company'];
        $user_id = $companyRow['user_id'];
        $companyEmailValue = $companyRow['email_company'];
    } else {
        echo "Company not found.";
    }
    $stmt->close();
} else {
    echo "No user is logged in.";
}
$completedpdfs = [];

if ($username || $username_company) {
    $sql = "SELECT completed_pdf FROM user_pdfs WHERE username = ? OR username = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ss", $username, $username_company);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        if (!empty($row['completed_pdf'])) {
            $completedpdfs[] = $row['completed_pdf']; // append to array
        }
    }
    $stmt->close();
}


// Return JSON response
header('Content-Type: application/json');
echo json_encode(empty($completedpdfs) ? ["message" => "No completed PDFs available."] : $completedpdfs);
?>
