<?php

require('../config.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   $id = int ($_POST['pdfs_id']);
   $action = $_POST['action']; // 'complete' or 'revert'

   if ($action === 'complete') {
       $sql = "UPDATE user_pdfs 
               SET completed_pdf = awaiting_completion_pdf, awaiting_completion_pdf = NULL 
               WHERE id = ?";
   } elseif ($action === 'revert') {
       $sql = "UPDATE user_pdfs 
               SET inprogress_pdfs = awaiting_completion_pdf, awaiting_completion_pdf = NULL 
               WHERE id = ?";
   } else {
       echo json_encode(['success' => false, 'message' => 'Invalid action']);
       exit;
   }

   $stmt = $con->prepare($sql);
   $stmt->bind_param("i", $id);

   if ($stmt->execute()) {
       echo json_encode(['success' => true, 'message' => ucfirst($action) . " successful"]);
   } else {
       echo json_encode(['success' => false, 'message' => "Error updating record: " . $stmt->error]);
   }

   $stmt->close();
}

?>