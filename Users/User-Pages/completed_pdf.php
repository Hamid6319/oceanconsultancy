<?php
require('../config.php');

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

session_start();
$username = $_SESSION['username'] ?? '';
$username_company = $_SESSION['username_company'] ?? '';

$inprogresspdfs = [];

if ($username || $username_company) {
    $sql = "SELECT inprogress_pdfs FROM user_pdfs WHERE username = ? OR username = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ss", $username, $username_company);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        if (!empty($row['inprogress_pdfs'])) {
            $inprogresspdfs[] = $row['inprogress_pdfs'];
        }
    }
    $stmt->close();
}



// Return JSON response
header('Content-Type: application/json');
echo json_encode(empty($inprogresspdfs) ? ["message" => "No in-progress PDFs available."] : $inprogresspdfs);
?>
