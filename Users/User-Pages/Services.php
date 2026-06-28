<?php
require('../config.php');
session_start();



header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Get session variables for email
$email = isset($_SESSION['email']) ? $_SESSION['email'] : null;
$email_company = isset($_SESSION['email_company']) ? $_SESSION['email_company'] : null;


if (!isset($_SESSION['email']) && !isset($_SESSION['email_company'])) {
    header("Location: ../../users/index.php");
    exit();
}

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

// Popup Coding Here 
$notification_query = "SELECT id, awaiting_user_acceptance 
                       FROM user_pdfs 
                       WHERE user_id = '$user_id' AND notification_sent > 0";
$notification_result = $con->query($notification_query);

// Initialize an array to store PDFs with pending notifications
$pendingNotifications = [];
if ($notification_result->num_rows > 0) {
    while ($row = $notification_result->fetch_assoc()) {
        $pendingNotifications[] = $row;
    }
    
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
   echo "<script>
   var pendingNotifications = " . json_encode($pendingNotifications) . ";
   </script>";
}

if ($user_id) {
   // Reset pdf_notification for the user
   $reset_query = "UPDATE user_pdfs 
   SET notification_sent = 0 
   WHERE user_id = '$user_id' AND notification_sent > 0";
$con->query($reset_query);
   echo "";
} else {
   echo "No user ID provided";
}
// Query to select PDF names for the logged-in user
// Query to select PDF names for the logged-in user
$sql = "SELECT awaiting_user_acceptance, id FROM user_pdfs WHERE awaiting_user_acceptance IS NOT NULL AND username = ?"; 
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$pdfNames = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdfNames[] = [
            'awaiting_user_acceptance' => $row['awaiting_user_acceptance'],
            'id' => $row['id']
        ];
    }
}

// Popup Complete and Revert
// Popup Complete and Revert
$AwaitingCompletionNotification_query = "SELECT id, awaiting_completion_pdf
                       FROM user_pdfs 
                       WHERE user_id = '$user_id' AND notification_status > 0";
$awaitingnotification_result = $con->query($AwaitingCompletionNotification_query);

// Initialize an array to store PDFs with pending notifications
$awaitingpendingNotifications = [];
if ($awaitingnotification_result->num_rows > 0) {
    while ($row = $awaitingnotification_result->fetch_assoc()) {
      $awaitingpendingNotifications[] = $row;
    }
    
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
   echo "<script>
   var awaitingpendingNotifications = " . json_encode($awaitingpendingNotifications) . ";
   </script>";
}

if ($user_id) {
   // Reset pdf_notification for the user
   $awaitingnotification_reset_query = "UPDATE user_pdfs 
   SET notification_status = 0 
   WHERE user_id = '$user_id' AND notification_status >  0";
$con->query($awaitingnotification_reset_query);
   echo "";
} else {
   echo "No user ID provided";
}

$awaitingcompletion_sql = "SELECT awaiting_completion_pdf, id FROM user_pdfs WHERE awaiting_completion_pdf IS NOT NULL AND username = ?"; 
$awaitingcompletion_stmt = $con->prepare($awaitingcompletion_sql);
$awaitingcompletion_stmt->bind_param("s", $username);
$awaitingcompletion_stmt->execute();
$awaitingcompletion_result = $awaitingcompletion_stmt->get_result();

$awaitingcompletion_pdfNames = [];

if ($awaitingcompletion_result->num_rows > 0) {
    while ($row = $awaitingcompletion_result->fetch_assoc()) {
      $awaitingcompletion_pdfNames[] = [
            'awaiting_completion_pdf' => $row['awaiting_completion_pdf'],
            'id' => $row['id']
        ];
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   header('Content-Type: application/json');

   // Debugging: Log received POST data
   error_log(print_r($_POST, true));


   // Validate ID and Action
   $id = intval($_POST['id'] ?? $_POST['pdfid'] ?? 0);
   $action = trim($_POST['action'] ?? $_POST['newaction'] ?? 0);



   if (!$id || !$action) {
       echo json_encode(['success' => false, 'message' => 'Missing action or ID']);
       exit;
   }

   // Determine the appropriate SQL query based on action
   $query = '';
   if ($action === 'accept') {
      $query = "UPDATE user_pdfs 
                SET inprogress_pdfs = awaiting_user_acceptance, awaiting_user_acceptance = NULL 
                WHERE id = ?";
  } elseif ($action === 'decline') {
      $query = "UPDATE user_pdfs 
                SET decline_pdf = awaiting_user_acceptance, awaiting_user_acceptance = NULL 
                WHERE id = ?";
  } elseif ($action === 'complete') {
      $query = "UPDATE user_pdfs 
                SET completed_pdf = awaiting_completion_pdf, awaiting_completion_pdf = NULL 
                WHERE id = ?";
  } elseif ($action === 'revert') {
   $query = "UPDATE user_pdfs 
SET inprogress_pdfs = CASE 
                        WHEN awaiting_completion_pdf IS NOT NULL THEN awaiting_completion_pdf 
                        ELSE inprogress_pdfs 
                      END,
    awaiting_completion_pdf = NULL 
WHERE id = ?";
}else {
      echo json_encode(['success' => false, 'message' => "Invalid action: Received '{$action}'"]);
      exit;
  }

   // Execute the SQL query
   $stmt = $con->prepare($query);
   $stmt->bind_param("i", $id);

   if ($stmt->execute()) {
       echo json_encode(['success' => true, 'message' => ucfirst($action) . " successful"]);
   } else {
       echo json_encode(['success' => false, 'message' => "Error updating record: " . $stmt->error]);
   }

   $stmt->close();
}
// Close the connection
$con->close();
?>


<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
      <title>Services</title>
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;700&family=Poppins:wght@400;700&family=Raleway:wght@400;700&family=Plus+Jakarta+Sans:wght@400;700&display=swap" rel="stylesheet">
     
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
      <link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
      <script src="https://assets.calendly.com/assets/external/widget.js" type="text/javascript" async></script>
    <style>
/* Hide select until Tom Select is ready */
#all-services { visibility: hidden; }
.ts-wrapper { visibility: visible !important; }
</style>

<!-- Tom Select CSS -->
<!-- Tom Select Default CSS (no Bootstrap) -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.default.min.css" rel="stylesheet">

    
    <style>
         <?php require("Services.css")?>
         <?php require("Services1.css")?>
         <?php require("Newcard1.css")?>
         <?php require("Cards.css")?>
         <?php require("PopupStyling.css")?>
      </style>
 </head>
   <body>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const loggedInUser = localStorage.getItem('loggedInUser'); // Replace with actual identifier

    if (loggedInUser) {
        const storageKey = `pendingNotifications_${loggedInUser}`;
        let notifications = JSON.parse(localStorage.getItem(storageKey)) || [];

        // Add new notifications from the backend to localStorage
        notifications = [...notifications, ...pendingNotifications];
        localStorage.setItem(storageKey, JSON.stringify(notifications));

        // Function to display the popup for a specific notification
        function showPopup(pdf) {
            const popup = document.createElement('div');
            popup.id = 'pdf-notification-popup';
            popup.style.cssText = `position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 1006;`;
            popup.innerHTML = `
                <div class="pdf-popup-content" style="background: #fff; padding: 20px; width: 300px; margin: 100px auto; text-align: center;">
                    <p>A new PDF has been attached to your services: <b><a href='../../Admin/uploads/${pdf.awaiting_user_acceptance}'>${pdf.awaiting_user_acceptance} </a></b>.</p>
                    <form action='Services.php' method='POST' id="notification-form-${pdf.id}">
                        <input type="text" name='id' value='${pdf.id}' style= 'display:none' >
                        <button type='button' id='Accept-btn-${pdf.id}' class='btn btn-success'>Accept</button>
                        <button type='button' id='Decline-btn-${pdf.id}' class='btn btn-warning'>Decline</button>
                    </form>
                </div>
            `;
            document.body.appendChild(popup);

            // Handle Accept button click
            document.getElementById(`Accept-btn-${pdf.id}`).addEventListener('click', function () {
                processNotification(true, pdf.id);
                sendNotificationUpdate('accept', pdf.id);
            });

            // Handle Decline button click
            document.getElementById(`Decline-btn-${pdf.id}`).addEventListener('click', function () {
                processNotification(false, pdf.id);
                sendNotificationUpdate('decline', pdf.id);
            });
        }

        // Function to process the next notification
        function processNotification(accepted, id) {
            // Remove the current notification from localStorage
            notifications = notifications.filter(notification => notification.id !== id);
            localStorage.setItem(storageKey, JSON.stringify(notifications)); // Update localStorage

            // Remove popup after processing the notification
            const popup = document.getElementById('pdf-notification-popup');
            if (popup) popup.remove();

            // Show the next notification if available
            if (notifications.length > 0) {
                showPopup(notifications[0]);
            } else {
                localStorage.removeItem(storageKey); // Clear localStorage if no more notifications
            }

            // Optionally, log the action
            console.log(accepted ? 'Notification accepted' : 'Notification declined');
        }

        // Start showing notifications
        if (notifications.length > 0) {
            showPopup(notifications[0]);
        }
    } else {
        console.error('No logged-in user found for notifications.');
    }
});

// Send the notification update to the backend (Accept/Decline action)
function sendNotificationUpdate(action, id) {
    const xhr = new XMLHttpRequest();
    const formData = new FormData();
    formData.append('action', action);
    formData.append('id', id);

    // Set up the request
    xhr.open('POST', 'Services.php', true);

    // Handle the response
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                const responseText = xhr.responseText.trim();
                if (responseText.includes('success')) {
                    console.log(`${action} successful.`);
                } else {
                    console.error('Error from server:', responseText);
                }
            } else {
                console.error('Request failed. Status:', xhr.status);
            }
        }
    };

    // Send the request
    xhr.send(formData);
} 
</script>



<script>  
// Complete Revert POPUP
document.addEventListener('DOMContentLoaded', function () {
 
 if (loggedInUser) {
     const storageKey_awatingcompletion = `awaitingpendingNotifications_${loggedInUser}`;
     let awaitingNotifications = JSON.parse(localStorage.getItem(storageKey_awatingcompletion)) || [];

     // Add new notifications from the backend to localStorage

     awaitingNotifications = [...awaitingNotifications, ...awaitingpendingNotifications];
     localStorage.setItem(storageKey_awatingcompletion, JSON.stringify(awaitingNotifications));

     // Function to display the popup for a specific notification
     function awaitingcompletion_showPopup(AwatingCompletionpdf) {
         const popupawaiting = document.createElement('div');
         popupawaiting.id = 'awaitingcompletion-pdf-notification-popup';
         popupawaiting.style.cssText = `position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 1006;`;
         popupawaiting.innerHTML = `
             <div class="pdf-popup-content" style="background: #fff; padding: 20px; width: 300px; margin: 100px auto; text-align: center;">
                 <p>Complete And Revert the PDF: <br><br><b>
                 
                 <a href='../../Admin/uploads/${AwatingCompletionpdf.awaiting_completion_pdf}'>${AwatingCompletionpdf.awaiting_completion_pdf}</a></b>.</p>

                 <form action='Services.php' method='POST' id="notificationss-form-${AwatingCompletionpdf.id}">
                       
                 <input type="text" name='pdfid' value='${AwatingCompletionpdf.id}' style= 'display:none'>
                     <button type='button' id='Complete-btn-${AwatingCompletionpdf.id}' class='btn btn-success'>Mark As Complete</button>
                     <button type='button' id='Revert-btn-${AwatingCompletionpdf.id}' class='btn btn-warning'>Revert In In-Progress</button>
                 </form>
             </div>
         `;
         document.body.appendChild(popupawaiting);

         // Handle Accept button click
         document.getElementById(`Complete-btn-${AwatingCompletionpdf.id}`).addEventListener('click', function () {
             awaitingcompletion_processNotification(true, AwatingCompletionpdf.id);
             awaitingcompletion_sendNotificationUpdate('complete', AwatingCompletionpdf.id);
         });

         // Handle Decline button click
         document.getElementById(`Revert-btn-${AwatingCompletionpdf.id}`).addEventListener('click', function () {
             awaitingcompletion_processNotification(false, AwatingCompletionpdf.id);
             awaitingcompletion_sendNotificationUpdate('revert', AwatingCompletionpdf.id);
         });
     }

     // Function to process the next notification
     function awaitingcompletion_processNotification(completed, id) {
 awaitingNotifications = awaitingNotifications.filter(notification => notification.id !== id);
 localStorage.setItem(storageKey_awatingcompletion, JSON.stringify(awaitingNotifications));

 const popupawaiting = document.getElementById('awaitingcompletion-pdf-notification-popup');
 if (popupawaiting) popupawaiting.remove();

 if (awaitingNotifications.length > 0) {
     awaitingcompletion_showPopup(awaitingNotifications[0]);
 } else {  
     localStorage.removeItem(storageKey_awatingcompletion);
 }

 console.log(completed ? 'Completed PDF' : 'Reverted to In-progress');
}


     // Start showing notifications
     if (awaitingNotifications.length > 0) {
         awaitingcompletion_showPopup(awaitingNotifications[0]);
     }
 } else {
     console.error('No logged-in user found for notifications.');
 }
});

// Send the notification update to the backend (Accept/Decline action)
function awaitingcompletion_sendNotificationUpdate(completeaction, id) {
 const xhr = new XMLHttpRequest();
 const formData = new FormData();
  formData.append('newaction', completeaction);
 formData.append('pdfid', id);

xhr.open('POST', 'Services.php', true);

 xhr.onreadystatechange = function () {
   if (xhr.readyState === 4) {
         if (xhr.status === 200) {
             const responseText = xhr.responseText.trim();
             if (responseText.includes('success')) {
                 console.log(`${completeaction} successful.`);
             } else {
                 console.error('Error from server:', responseText);
             }
         } else {
             console.error('Request failed. Status:', xhr.status);
         }
     }
};

 xhr.send(formData);
}
</script>

<!-- Place inside your <body> -->
<div class="Header">
  <div class="Header-left">
    <!-- Optional: Add your logo here -->
    <!-- <img src="../Images/logo.png" alt="Logo" class="Header-logo"> -->
  <a href="../"><h1>Ocean Consultancy</h1></a> 
  </div>
  <div class="Header-right">
    <span class="Username">
      <?php echo $username ?> <?php echo $username_company ?>
    </span>
    <a href="logout.php" class="logout-link" title="Logout">
      <i class="fas fa-sign-out-alt"></i>
    </a>
  </div>
</div>
      <br><br>
      <div class="MainDiv">
         <!--Start Card Container-->
         <div class="card-container" id="card-container" >
            <!-- Start Card 1 -->        
            <div class="card cardnew" id="card1" data-cardname="Company Formation" >
               <h5 class="Taxtext">Company Formation</h5>
               <div class="PaksitanDiv" id="pakdiv">
                  <p id="pakText">Pakistan</p>
                  <a href="javascript:void(0);" onclick="company_hireService('Pakistan', 'Company Formation')" 
                     class="PaksitanHireButton"
                     style="position: fixed;margin-left: 130px">Hire</a>
               </div>
               <div class="UsDiv" id="usdiv">
                  <p id="usaText">United States</p>
                  <a href="javascript:void(0);" onclick="company_hireService('United States', 'Company Formation')" 
                     class="UsHireButton"
                     style="position: fixed;margin-left: 130px">Hire</a>
               </div>
               <div class="UkDiv" id="ukdiv" style="margin-top:6px ; display:flex ; align-items:center">
                  <p id="ukText">United Kingdom</p>
                  <a href="javascript:void(0);" onclick="company_hireService('United Kingdom', 'Company Formation')" 
                     class="UkHireButton"
                     style="position: fixed;margin-left: 130px ;margin-top: -9px;">Hire</a>
               </div>
               <div class="dubaidiv" id="dubaidiv">
                  <p id="dubaiText">Dubai</p>
                  <a href="javascript:void(0);" onclick="company_hireService('Dubai', 'Company Formation')" 
                     class="UkHireButton"
                     style="position: fixed;margin-left: 130px;">Hire</a>
               </div>
            </div>
            <!-- End Card 1 -->
            <!-- Start Card 2 -->
            <div class="card cardnew" id="card2" data-cardname="Tax">
               <h5 class="Taxtext" id="Taxtext">Tax</h5>
               <div id="pakcard">
                  <div class="PaksitanDiv">
                     <p id="pak-Text">Pak</p>
                     <a href="javascript:void(0);" id="pak-link" onclick=showpakservices() style="position: fixed;margin-left: 130px;"><i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;"></i></a>
                  </div>
                  <div class="UsDiv">
                     <p id="usa-Text">USA</p>
                     <a href="javascript:void(0);" id="usa-link" style="position: fixed;margin-left: 130px;">
                     <i class="fa-sharp-duotone fa-solid fa-arrow-right" onclick=showusasservices() style="font-size:20px;"></i></a> 
                  </div>
                  <div class="UkDiv" style="margin-top:-1px">
                     <p id="uk-Text">UK</p>
                     <a href="javascript:void(0);" id="uk-link"  onclick=showpukservices()
                        style="position: fixed;margin-left: 130px;"><i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;"></i></a>
                  </div>
               </div>
               <!-- Oracle Services -->
               <div id="PakServices" style="display:none" class="cardnew">
                  <div style="display:flex ; align-items:center ; margin-top:-30px  ; margin-left:20px">
                     <a href="javascript:void(0);"  id="backarrow" onclick=showtaxcard()>
                     <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px;" >
                     </i></a>
                     <p style="text-align:center ; font-size:20px ; color:white ; margin-left:20px ;margin-top:5px">Pak Services</p>
                  </div>
                  <div class="NTNDiv" id="NTN-DIV">
                     <p id="ntnText">NTN</p>
                     <a href="javascript:void(0);" onclick="Tax_hireService('NTN', 'Tax - Pak')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 160px">Hire</a>
                  </div>
                  <div class="IncomeDiv" id="INCOME-Text">
                     <p id="INCOMEText">Pak Income Tax Return</p>
                     <a href="javascript:void(0);" onclick="Tax_hireService('Pak Income Tax Return', 'Tax - Pak')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 160px">Hire</a>
                  </div>
                  <div class="CorporateDiv" id="Corporate-Text" style="margin-top:4px">
                     <p id="Corporate-Tax-Return-Text">Corporate Tax Return</p>
                     <a href="javascript:void(0);" onclick="Tax_hireService('Corporate Tax Return', 'Tax - Pak')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 160px">Hire</a>
                  </div>
                  <div class="Sale-tax-Return" id="Sale-tax-Text">
                     <p id="Sale-tax-Return">Sale tax Return</p>
                     <a href="javascript:void(0);" onclick="Tax_hireService('Sale tax Return', 'Tax - Pak')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 160px">Hire</a>
                  </div>
                  <div class="Withholding-Tax-Return" id="Withholding-Tax-Return-Text">
                     <p id="Withholding-Tax-Text">Withholding Tax Return</p>
                     <a href="javascript:void(0);" onclick="Tax_hireService('Withholding Tax Return', 'Tax - Pak')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
               </div>
               <!-- USA Services -->
               <div id="USAServices" style="display:none" class="cardnew">
                  <div style="display:flex ; align-items:center ; margin-top:-30px  ; margin-left:20px" id="usaservicesheading">
                     <a href="javascript:void(0);"  id="backarrow" onclick=showtaxcard()>
                     <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px;" >
                     </i></a>
                     <p style="text-align:center ; font-size:20px ; color:white ; margin-left:20px ;margin-top:5px" id="usaservicetext">USA Services</p>
                  </div>
                  <div id="usadiv">
                     <div style="margin-left:20px">
                        <div class="Businesstax-Return" id="Businesstax-Return">
                           <p>Business Tax Return</p>
                           <a href="javascript:void(0);" onclick="showBusinessServices()" id="BusinessTaxreturn" >
                           <i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;">
                           </i></a>
                        </div>
                        
                        <div>
                           <div class="Employmenttax-Return"   id="Employmenttax-Return" >
                              <p>Employement Tax Return</p>
                              <a href="javascript:void(0);"  onclick="showEmployementServices()" id="Employmenttax" >
                              <i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;">
                              </i></a>
                           </div>
                        </div>
                     </div>
                     <div class="cardnew">
                        <div class="CoDiv">
                           <p id="Individual-Text">Individual Income Tax Return</p>
                           <a href="javascript:void(0);" onclick="Tax_hireService('Individual Income Tax Return', 'Tax - Usa')" 
                              class="HireButton-Tax"
                              style="position: fixed;margin-left: 190px">Hire</a>
                        </div>
                     </div>
                  </div>
                  <!-- Business Tax Services -->
                  <div id="Businesstax-Services" style="display:none" class="cardnew">
                     <div style="display:flex  ">
                        <a href="javascript:void(0);"  id="backarrow" onclick="ShowTax()" >
                        <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px;" >
                        </i></a>
                        <p style="text-align:center ; font-size:15px ; color:white ; margin-left:20px">Business Tax Return</p>
                     </div>
                     <div class="IndividualDiv" id="Sole-Proprietorship-DIV">
                        <p id="SoleProprietorshiptext">Sole Proprietorship</p>
                        <a href="javascript:void(0);" onclick="Tax_hireService('Sole Proprietorship', 'Tax - Usa - Business Tax Return')" 
                           class="HireButton-Tax"
                           style="position: fixed;margin-left: 160px">Hire</a>
                     </div>
                     <div class="IndividualDiv" id="Partner-Ship-DIV">
                        <p id="Partnership-Text">Partner Ship</p>
                        <a href="javascript:void(0);" onclick="Tax_hireService('Partner Ship', 'Tax - Usa - Business Tax Return')" 
                           class="HireButton-Tax"
                           style="position: fixed;margin-left: 160px">Hire</a>
                     </div>
                     <div class="IndividualDiv" id="Corporation-DIV">
                        <p id="Corporation-Text">Corporation</p>
                        <a href="javascript:void(0);" onclick="Tax_hireService('Corporation', 'Tax - Usa - Business Tax Return')" 
                           class="HireButton-Tax"
                           style="position: fixed;margin-left: 160px">Hire</a>         
                     </div>
                  </div>
                  <!-- Emplyment Services -->
                  <div id="EmloyementTaxReturn-Services" style="display:none" class="cardnew">
                     <div style="display:flex ; margin-left:20px">
                        <a href="javascript:void(0);"  id="backarrow" onclick="ShowTax()" >
                        <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px;" >
                        </i></a>
                        <p style="font-size:12px ; margin-left:10px">Employement Tax Return</p>
                     </div>
                     <div class="IndividualDiv" id="Federal-Employers-DIV">
                        <p style="font-size:15px"  id="EmployersText">Employers Federal UnEmployment</p>
                        <a href="javascript:void(0);" onclick="Tax_hireService('Employers Federal UnEmployment', 'Tax - USA - Employement Tax Return')" 
                           class="HireButton-Tax"
                           style="position: fixed;margin-left: 222px">Hire</a>
                     </div>
                     <div class="IndividualDiv" id="Quarterly-DIV" style="margin-left:-30px">
                        <p style="font-size:13px" id="QuarterlyText">Quarterly Federal Tax return</p>
                        <a href="javascript:void(0);" onclick="Tax_hireService('Quarterly Federal Tax return', 'Tax - USA - Employement Tax Return')" 
                           class="HireButton-Tax"
                           style="position: fixed;margin-left: 190px">Hire</a>
                     </div>
                     <div class="IndividualDiv" id="Wage-DIV">
                        <p style="font-size:13px"  id="WageText">Wage and Tax Statement</p>
                        <a href="javascript:void(0);" onclick="Tax_hireService('Wage and Tax Statement', 'Tax - USA - Employement Tax Return')" 
                           class="HireButton-Tax"
                           style="position: fixed;margin-left: 160px">Hire</a>
                     </div>
                  </div>
               </div>
               <!-- Oracle Services -->
               <div id="uk-services" style="display:none" class="cardnew">
                  <div class="cardnew">
                     <div style="display:flex ; align-items:center ; margin-top:-30px  ; margin-left:20px">
                        <a href="javascript:void(0);"  id="backarrow" onclick=showtaxcard()>
                        <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px;" >
                        </i></a>
                        <p style="text-align:center ; font-size:20px ; color:white ; margin-left:20px ;margin-top:5px">UK Services</p>
                     </div>
                     <div class="IndividualDiv" id="Corporate-Tax-Return-DIV">
                        <p id="Corporate-Text">UK Corporate Tax Return</p>
                        <a href="javascript:void(0);" onclick="Tax_hireService('UK Corporate Tax Return', 'Tax - Uk')" 
                           class="HireButton-Tax"
                           style="position: fixed;margin-left: 175px">Hire</a>
                     </div>
                     <div class="IndividualDiv" id="Value-Added-Tax-Return-Div">
                        <p id="Value-Text">Value Added Tax Return</p>
                        <a href="javascript:void(0);" onclick="Tax_hireService('Value Added Tax Return', 'Tax - Uk')" 
                           class="HireButton-Tax"
                           style="position: fixed;margin-left: 175px">Hire</a>         
                     </div>
                     <div class="IndividualDiv" id="Capital-gain-Tax-Return-DIV">
                        <p id="Capital-Text">Capital gain Tax Return</p>
                        <a href="javascript:void(0);" onclick="Tax_hireService('Capital gain Tax Return', 'Tax - Uk')" 
                           class="HireButton-Tax"
                           style="position: fixed;margin-left: 175px">Hire</a>         
                     </div>
                     <div class="IndividualDiv" id="Payroll-Tax-DIV">
                        <p id="Payroll-Text">Payroll Tax</p>
                        <a href="javascript:void(0);" onclick="Tax_hireService('Payroll Tax', 'Tax - Uk')" 
                           class="HireButton-Tax"
                           style="position: fixed;margin-left: 175px">Hire</a>         
                     </div>
                     <div class="ukincometext" id="Uk_income_tax">
                        <p id="ukincometext">Uk Income Tax Return</p>
                        <a href="javascript:void(0);" onclick="Tax_hireService('Uk Income Tax Return', 'Tax - Uk')" 
                           class="HireButton-Tax"
                           style="position: fixed;margin-left: 175px">Hire</a>
                     </div>
                  </div>
               </div>
               <!-- End Card 2 -->
            </div>
            <!-- Start Card 3 -->
            <div class="card" id="card3" data-cardname="Advisory">
               <h5 class="AdvisoryText">Advisory</h5>
               <div id="advisorymaindiv">
                  <div class="FADiv">
                     <p id="FA-Text">Financial Advisory</p>
                     <a href="javascript:void(0);" id="Financial-Advisory-link" style="position: fixed;margin-left: 130px;" onclick=showfinancialservices()>
                     <i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;">
                     </i></a>
                  </div>
                  <div class="TADiv">
                     <p id="TAX-Text">Tax Advisory</p>
                     <a href="javascript:void(0);" id="Tax-Advisory-link" style="position: fixed;margin-left: 130px;"
                        onclick=showtaxadvisory()>
                     <i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;">
                     </i></a>
                  </div>
                  <div class="cardnew">
                     <div class="CoDiv" id="Corporate-Hierarchy-DIV">
                        <p id="COH-Text">Corporate Hierarchy</p>
                        <a href="javascript:void(0);" onclick="financial_hireService('Corporate Hierarchy' , 'Advisory')" 
                           class="UkHireButton"
                           style="position: fixed;margin-left: 150px;">Hire</a>
                     </div>
                  </div>
               </div>
               <!-- Financial Advisory Services -->
               <div id="financial-services" style="display:none" class="cardnew">
                  <div style="display:flex ; align-items:center ; margin-top:-30px  ">
                     <a href="javascript:void(0);"  id="backarrow" onclick=showadvisory()>
                     <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px;" >
                     </i></a>
                     <p style="text-align:center ; font-size:20px ; color:white ; margin-left:20px ;margin-top:5px">Financial Advisory</p>
                  </div>
                 <div class="financialdiv" id="financialplanning-Planning-DIV">
                     <p style="font-size:20px"  id="financialplanning-text">Financial Planning</p>
                     <a href="javascript:void(0);" onclick="financial_hireService('Financial Planning', 'Advisory - Financial Advisory')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
               </div>
               <!-- Tax Advisory Services -->
               <div id="taxadvisory-services" style="display:none" class="cardnew">
                  <div style="display:flex ; align-items:center ; margin-top:-30px">
                     <a href="javascript:void(0);"  id="backarrow" onclick=showadvisory()>
                     <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px;" >
                     </i></a>
                     <p style="text-align:center ; font-size:20px ; color:white ; margin-left:20px ;margin-top:5px">Tax Advisory</p>
                  </div>
                  <div class="Taxadvisorydiv" id="Exemption-DIV">
                     <p style="font-size:15px"  id="Exemption-text">Tax Exemption Guidance</p>
                     <a href="javascript:void(0);" onclick="financial_hireService('Tax Exemption Guidance', 'Advisory - Tax Advisory')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
                  <div class="Taxadvisorydiv" id="Notices-DIV">
                     <p style="font-size:15px"  id="Notices-text">Tax Notices</p>
                     <a href="javascript:void(0);" onclick="financial_hireService('Tax Notices', 'Advisory - Tax Advisory')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
                  <div class="Taxadvisorydiv" id="Tax-Planning-DIV">
                     <p style="font-size:15px"  id="Tax-Planning-text">Tax Planning</p>
                     <a href="javascript:void(0);" onclick="financial_hireService('Tax Planning', 'Advisory - Tax Advisory')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
               </div>
               <!-- End Card 3 -->
            </div>
            <!-- Start Card 4 -->
            <div class="card cardnew" id="card4" data-cardname="ERP">
               <h5 class="ERPText" id="erptext">ERP</h5>
               <div id="ErpCard">
                  <div class="QBDiv">
                     <p id="QBText">Quick Books</p>
                     <a href="javascript:void(0);" id="Quick-Books-link" onclick=ShowQuickBooksServices() style="position: fixed;margin-left: 130px;">
                     <i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;">
                     </i></a>
                  </div>
                  <div class="ORDiv">
                     <p id="ORText">Oracle</p>
                     <a href="javascript:void(0);" id="Oracle-link" style="position: fixed;margin-left: 130px;" onclick=ShowOracleServices()>
                     <i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;" >
                     </i></a>
                  </div>
                  <div class="EXDiv">
                     <p id="ExText">Excel</p>
                     <a href="javascript:void(0);" id="Excel-link" style="position: fixed;margin-left: 130px;" onclick=ShowExcelServices()>
                     <i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;">
                     </i></a>
                  </div>
               </div>
               <!-- Oracle Services -->
               <div id="QuickBooks-services" style="display:none" class="cardnew">
                  <div style="display:flex ; align-items:center ; margin-top:-30px  ">
                     <a href="javascript:void(0);"  id="backarrow" onclick="showErp()">
                     <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px;" >
                     </i></a>
                     <p style="text-align:center ; font-size:15px ; color:white ; margin-left:20px ;margin-top:5px">Quick Books</p>
                  </div>
                  <div class="financialdiv" id="Quick-Books-Full-Implementation-DIV">
                     <p style="font-size:15px"  id="advisory-financialplanning-text">Full Implementation</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Full Implementation', 'ERP - Quick Books')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
                  <div class="financialdiv" id="Book-Keeping-DIV">
                     <p style="font-size:15px"  id="Book-Keeping-text">Book Keeping</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Book Keeping', 'ERP - Quick Books')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
                  <div class="financialdiv" id="VAT-Recording-DIV">
                     <p style="font-size:15px"  id="VAT-Recording-text">VAT Recording</p>
                     <a href="javascript:void(0);" onclick="ErpServices('VAT Recording', 'ERP - Quick Books')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
                  <div class="financialdiv" id="Accounts-Preparation-DIV">
                     <p style="font-size:15px"  id="Accounts-Preparation-text">Accounts Preparation</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Accounts Preparation', 'ERP - Quick Books')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
                  <div class="financialdiv" id="Daily-Transaction-Recording-DIV">
                     <p style="font-size:15px"  id="Daily-Transaction-Recording-text">Daily Transaction Recording</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Daily Transaction Recording', 'ERP - Quick Books')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 190px">Hire</a>
                  </div>
               </div>
               <!-- Excel Services -->
               <div id="Excel-services" style="display:none" class="cardnew">
                  <div style="display:flex ; align-items:center ; margin-top:-30px  ">
                     <a href="javascript:void(0);"  id="backarrow" onclick=showErp()>
                     <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px;" >
                     </i></a>
                     <p style="text-align:center ; font-size:15px ; color:white ; margin-left:20px ;margin-top:5px">Excel</p>
                  </div>
                  <div class="financialdiv" id="Excell-Accounting-DIV">
                     <p style="font-size:15px"  id="financialplanning-text">Accounting</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Accounting', 'ERP - Excel')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
                  <div class="financialdiv" id="Automation-Controls-DIV">
                     <p style="font-size:15px"  id="Automation-Controls-text">Automation and Controls</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Automation and Controls', 'ERP - Excel')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
                  <div class="financialdiv" id="ranasaction-Recording-DIV">
                     <p style="font-size:15px"  id="ranasaction-Recording-text">Excel Tranasaction Recording</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Excel Tranasaction Recording', 'ERP - Excel')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 190px">Hire</a>
                  </div>
               </div>
               <!-- Oracle Services -->
               <div id="Oracle-services" style="display:none" class="cardnew">
                  <div style="display:flex ; align-items:center ; margin-top:-30px ; margin-left:30px">
                     <a href="javascript:void(0);"  id="backarrow" onclick=showErp()>
                     <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px;" >
                     </i></a>
                     <p style="text-align:center ; font-size:13px ; color:white ; margin-left:20px ;margin-top:5px">Oracle</p>
                  </div>
                  <div class="financialdiv" id="Financial-oracle-DIV">
                     <p style="font-size:12px"  id="Financial-oracle-text">Financial</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Financial', 'ERP - Oracle')" 
                        class="HireButton-Tax"
                        style="position: fixed; margin-left: 142px ; font-size:15px">Hire</a>
                  </div>
                  <div class="financialdiv" id="Procure-To-Pay-DIV">
                     <p style="font-size:12px"  id="Procure-To-Pay-text">Procure To Pay</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Procure To Pay', 'ERP - Oracle')" 
                        class="HireButton-Tax"
                        style="position: fixed; margin-left: 142px; font-size:15px">Hire</a>
                  </div>
                  <div class="financialdiv" id="Order-to-Cash-DIV">
                     <p style="font-size:12px"  id="Order-to-Cash-text">Order to Cash</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Order to Cash', 'ERP - Oracle')" 
                        class="HireButton-Tax"
                        style="position: fixed; margin-left: 142px ; font-size:15px">Hire</a>
                  </div>
                  <div class="financialdiv" id="Inventory-DIV">
                     <p style="font-size:12px"  id="Inventory-text">Inventory</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Inventory', 'ERP - Oracle')" 
                        class="HireButton-Tax"
                        style="position: fixed; margin-left: 142px ; font-size:15px">Hire</a>
                  </div>
                  <div class="financialdiv" id="Costing-DIV">
                     <p style="font-size:12px"  id="Costing-text">Costing</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Costing', 'ERP - Oracle')" 
                        class="HireButton-Tax"
                        style="position: fixed; margin-left: 142px; font-size:15px">Hire</a>
                  </div>
                  <div class="financialdiv" id="Daily-Support-DIV">
                     <p style="font-size:12px"  id="Daily-Support-text">Daily Support</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Daily Support', 'ERP - Oracle')" 
                        class="HireButton-Tax"
                        style="position: fixed; margin-left: 142px; font-size:15px">Hire</a>
                  </div>
                  <div class="financialdiv" id="Year-End-Closing-DIV">
                     <p style="font-size:12px"  id="Year-End-Closing-text">Year End Closing</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Year End Closing', 'ERP - Oracle')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 142px ; font-size:15px">Hire</a>
                  </div>
                  <div class="financialdiv" id="Landed-Cost-Management-DIV">
                     <p style="font-size:12px"  id="Landed-Cost-Management-text">Landed Cost Management</p>
                     <a href="javascript:void(0);" onclick="ErpServices('Landed Cost Management', 'ERP - Oracle')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 140px ; font-size:15px;margin-top:-3px">Hire</a>
                  </div>
               </div>
               <!-- End Card 4 -->
            </div>
            <!-- Card 5-->


            <div class="card " id="card5" data-cardname="Financial">
               <h5 class="ERPText" style="margin-top:-15px">Financial</h5>
               <div id="financialmaindiv" >
                  <div class="cardnew">
                     <div class="QBDiv" id="Virtual-CFO-DIV">
                        <p id="QBText">Virtual CFO</p>
                        <a href="javascript:void(0);" onclick="hiredfinancialServices('Virtual CFO' , 'Financial')" 
                           class="PaksitanHireButton"
                           style="position: fixed;margin-left: 135px;">Hire</a>
                     </div>
                  </div>
                  <div class="cardnew">
                     <div class="ORDiv" id="Financial-Statement-DIV">
                        <p id="ORText" >Financial Statement</p>
                        <a href="javascript:void(0);" onclick="hiredfinancialServices('Financial Statement' , 'Financial')" 
                           class="UsHireButton"
                           style="position: fixed;margin-left: 140px">Hire</a>
                     </div>
                  </div>
                  <div class="cardnew">
                     <div class="EXDiv" id="Financial-Analysis-DIV">
                        <p id="Financial-Analysis-Text">Finanacial Analysis</p>
                        <a href="javascript:void(0);" onclick="hiredfinancialServices('Finanacial Analysis' , 'Financial')" 
                           class="UkHireButton"
                           style="position: fixed;margin-left: 135px  "> Hire</a>
                     </div>
                  </div>
                  <div class="cardnew">
                     <div class="EXDiv"   id="Pitch-Deck-DIV">
                        <p id="Pitch-Deck-Text">Pitch Deck</p>
                        <a href="javascript:void(0);" onclick="hiredfinancialServices('Pitch Deck' , 'Financial') " 
                           class="UkHireButton"
                           style="position: fixed;margin-left: 135px">Hire</a>
                     </div>
                  </div>
                  <div class="EXDiv" id="Audit-DIV">
                     <p id="Audit-Text">Audit</p>
                     <a href="javascript:void(0);" id="Audit-link" style="position: fixed;margin-left: 130px;" onclick="showauditservices()">
                     <i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;">
                     </i></a>
                  </div>
               </div>

                
               <!-- Tax Advisory Services -->
               <div id="financialaudit-services" style="display:none" class="cardnew">
                  <div style="display:flex ">
                     <a href="javascript:void(0);"  id="backarrow" onclick=showfinancial()>
                     <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px;" >
                     </i></a>
                     <p style="text-align:center ; font-size:15px ; color:white ; margin-left:20px">Audit</p>
                  </div>
                  <div class="Auditdiv" id="Finance-Audit-DIV">
                     <p style="font-size:15px"  id="Finance-Audit-text">Finance Audit</p>
                     <a href="javascript:void(0);" onclick="financial_hireService('Finance Audit', 'Financial - Audit')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
                  <div class="Auditdiv" id="Tax-Audit-DIV">
                     <p style="font-size:15px"  id="Tax-Audit-text">Tax Audit</p>
                     <a href="javascript:void(0);" onclick="financial_hireService('Tax Audit', 'Financial - Audit')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
                  <div class="Auditdiv" id="Inventory-Audit-DIV">
                     <p style="font-size:15px"  id="Inventory-Audit-text">Inventory Audit</p>
                     <a href="javascript:void(0);" onclick="financial_hireService('Inventory Audit', 'Financial - Audit')" 
                        class="HireButton-Tax"
                        style="position: fixed;margin-left: 170px">Hire</a>
                  </div>
               </div>
               <!-- End Card 5 -->
            </div>
            <!-- End Card Container -->
         </div>

         
      </div>
      <!-- End Main Div -->
      





       <!-- Services To Be Confirmed -->
      <div>
         <div id="container" class="securedservices" >
                <style>
  .custom-select {
    width: 250px;
    padding: 10px 15px;
    border-radius: 8px;
    background-color: #f0f0f0;
    border: 2px solid #ccc;
    font-size: 16px;
    color: #333;
    appearance: none;
    background-image: url('data:image/svg+xml;utf8,<svg fill="%23333" height="20" viewBox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/></svg>');
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    /* Add this for dropdown height */
    max-height: 50px !important;
    overflow-y: auto;
    display :none;
}

  .custom-select:hover {
    border-color: #007bff;
  }

  .custom-select:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
  }
</style>

<!-- HTML: Only one select -->


<select id="all-services">
  <option value="">All Services</option>
  <optgroup label="📚 ERP - Quick Books">
    <option value="ERP|Quick Books|Full Implementation">Full Implementation</option>
    <option value="ERP|Quick Books|Book Keeping">Book Keeping</option>
    <option value="ERP|Quick Books|VAT Recording">VAT Recording</option>
    <option value="ERP|Quick Books|Accounts Preparation">Accounts Preparation</option>
    <option value="ERP|Quick Books|Daily Transaction Recording">Daily Transaction Recording</option>
  </optgroup>
  <optgroup label="🖥️ ERP - Oracle">
    <option value="ERP|Oracle|Financial">Financial</option>
    <option value="ERP|Oracle|Procure To Pay">Procure To Pay</option>
    <option value="ERP|Oracle|Order to Cash">Order to Cash</option>
    <option value="ERP|Oracle|Inventory">Inventory</option>
    <option value="ERP|Oracle|Costing">Costing</option>
    <option value="ERP|Oracle|Daily Support">Daily Support</option>
    <option value="ERP|Oracle|Year End Closing">Year End Closing</option>
    <option value="ERP|Oracle|Landed Cost Management">Landed Cost Management</option>
  </optgroup>
  <optgroup label="📊 ERP - Excel">
    <option value="ERP|Excel|Accounting">Accounting</option>
    <option value="ERP|Excel|Automation and Controls">Automation and Controls</option>
    <option value="ERP|Excel|Excel Tranasaction Recording">Excel Tranasaction Recording</option>
  </optgroup>
  <optgroup label="🇵🇰 Tax - PAK">
    <option value="Tax|Pak|NTN">NTN</option>
    <option value="Tax|Pak|Pak_Income_Tax_Return">Pak Income Tax Return</option>
    <option value="Tax|Pak|Corporate_Tax_Return">Corporate Tax Return</option>
    <option value="Tax|Pak|Sale_Tax_Return">Sale Tax Return</option>
    <option value="Tax|Pak|Withholding_Tax_Return">Withholding Tax Return</option>
  </optgroup>
  <optgroup label="🇺🇸 Tax - USA">
    <option value="Tax|USA|Individual_Income_Tax_Return">Individual Income Tax Return</option>
    <option value="Tax|USA|Business_Tax_Return|Sole_Proprietorship">Sole Proprietorship</option>
    <option value="Tax|USA|Business_Tax_Return|Partner_Ship">Partner Ship</option>
    <option value="Tax|USA|Business_Tax_Return|Corporation">Corporation</option>
    <option value="Tax|USA|Employement_Tax_Return|Employers_Federal_UnEmployment">Employers Federal UnEmployment</option>
    <option value="Tax|USA|Employement_Tax_Return|Quarterly_Federal_Tax_return">Quarterly Federal Tax return</option>
    <option value="Tax|USA|Employement_Tax_Return|Wage_and_Tax_Statement">Wage and Tax Statement</option>
  </optgroup>
  <optgroup label="🇬🇧 Tax - UK">
    <option value="Tax|UK|Corporate_Tax_Return">UK Corporate Tax Return</option>
    <option value="Tax|UK|Value_Added_Tax_Return">Value Added Tax Return</option>
    <option value="Tax|UK|Capital_Gain_Tax_Return">Capital gain Tax Return</option>
    <option value="Tax|UK|Payroll_Tax">Payroll Tax</option>
    <option value="Tax|UK|Income_Tax_Return">Uk Income Tax Return</option>
  </optgroup>
  <optgroup label="💡 Advisory">
    <option value="Advisory|Corporate Hierarchy">Corporate Hierarchy</option>
    <option value="Advisory|Financial Advisory|Financial Planning">Advisory - Financial Advisory - Financial Planning</option>
    <option value="Advisory|Tax Advisory|Tax Exemption Guidance">Advisory - Tax Advisory - Tax Exemption Guidance</option>
    <option value="Advisory|Tax Advisory|Tax Notices">Advisory - Tax Advisory - Tax Notices</option>
    <option value="Advisory|Tax Advisory|Tax Planning">Advisory - Tax Advisory - Tax Planning</option>
  </optgroup>
  <optgroup label="📈 Financial">
    <option value="Financial|Virtual CFO">Virtual CFO</option>
    <option value="Financial|Financial Statement">Financial Statement</option>
    <option value="Financial|Finanacial Analysis">Finanacial Analysis</option>
    <option value="Financial|Pitch Deck">Pitch Deck</option>
  </optgroup>
  <optgroup label="📈 Financial - Audit">
    <option value="Financial|Audit|Finance Audit">Finance Audit</option>
    <option value="Financial|Audit|Tax Audit">Tax Audit</option>
    <option value="Financial|Audit|Inventory Audit">Inventory Audit</option>
  </optgroup>
  <optgroup label="🏢 Company Formation">
    <option value="CompanyFormation|Pakistan">Pakistan</option>
    <option value="CompanyFormation|United_States">United States</option>
    <option value="CompanyFormation|United_Kingdom">United Kingdom</option>
    <option value="CompanyFormation|Dubai">Dubai</option>
  </optgroup>
</select>


         <h1 style="width:100%;">Click Here to Schedule a Zoom Meeting</h1>
         <div class="controls" style="margin-left: 23px">
               <button type="button" id="zoomMeetingBtn" class="stylish-button">Zoom Meeting</button>
            </div>
            <h1 style="width:100%;">Services To Be Confirmed</h1>
            <div class="controls">
               <input type="checkbox" class="checkboxstyle" id="secureToggle" name="secureToggle" onclick="toggleAllServices(this)">
               <button type="button"  class="stylish-button" onclick="setSecure()">Confirm Services</button>
            </div>
          <div id="localStorageItems" style="margin-top:20px">
    <div id="securedServicesContainer"></div>
    
</div>

            
         </div>
      </div>


<script>// Function to close the confirmation popup
function closePopup() {
    const popup = document.getElementById('confirmationPopup');
    popup.style.display = 'none';
     // Uncheck all checkboxes inside the securedServicesContainer
    const checkboxes = document.querySelectorAll('#securedServicesContainer .service-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
}</script>
      
<script>
document.getElementById("zoomMeetingBtn").addEventListener("click", function() {
    Calendly.initPopupWidget({ url: 'https://calendly.com/hamidaliabbasi6319/30min' });
}); 
</script> 




        <!-- End Main Div -->
         <div>
            <div id="HiredServices" class="ConfirmedServices" >
               <h1>Hired Services</h1>
            </div>
         </div>

               <!-- End Main Div -->
         <div>
            <div id="HiredServices" class="ConfirmedServices" >
               <h1>Services Inprogress</h1>
               <div style="display:flex ; align-items:center; gap:30px">
             <p>Services In Inprogress</p>
             <a href="javascript:void(0);" id="Inprogress_pdf" onclick="AllPdfOpen()">
    <i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;"></i>
</a>
     </div>
            </div>
      </div>

       <!-- Completed Services -->
      <div>
            <div id="HiredServices" class="ConfirmedServices" >
               <h1>Completed Services</h1>
               <div style="display:flex ; align-items:center; gap:30px">
        <p>Completed Services</p>
        <a href="javascript:void(0);" id="Confirmservices" 
                 onclick="CompletedPDFServices()">
              <i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;">
              </i>
         </a>
     </div>
            </div>
      </div>

<!-- All Pdf Popup -->
 

<!-- All Pdf Popup -->
<div id="All_Pdf_Popup" class="popup-overlay" style="display: none;">
    <div class="All_pdf_popup_content" style="max-height: 400px; overflow-y: auto;">
        <a class="AllPDFClose" onclick="AllPDFclosePopup()">×</a>
        <h1>ALL PDF ATTACHED</h1>
        <div id="pdf_list" style="max-height: 300px; overflow-y: auto;"></div>
    </div>
</div>

<script>
let pdfs = [];
let visibleCount = 10;

function loadInProgressPDFs() {
    fetch('inprogresspdfs.php')
        .then(response => response.json())
        .then(data => {
            if (data.message) {
                document.getElementById('pdf_list').innerHTML = `<p>${data.message}</p>`;
            } else {
                pdfs = data;
                displayPDFs();
            }
        });
}

function displayPDFs() {
    const list = document.getElementById('pdf_list');
    const currentCount = list.childElementCount;
    const nextCount = Math.min(currentCount + visibleCount, pdfs.length);

    for (let i = currentCount; i < nextCount; i++) {
        const iframe = document.createElement('iframe');
        iframe.src = pdfs[i];
        iframe.style.width = "100%";
        iframe.style.height = "150px";
        iframe.style.border = "none";
        iframe.style.marginBottom = "10px";
        list.appendChild(iframe);
    }
}

// Lazy load on scroll
document.getElementById('pdf_list').addEventListener('scroll', function () {
    const div = this;
    if (div.scrollTop + div.clientHeight >= div.scrollHeight) {
        displayPDFs();
    }
});

// Call this when you open the popup
function openAllPDFPopup() {
    document.getElementById('All_Pdf_Popup').style.display = 'block';
    document.getElementById('pdf_list').innerHTML = ''; // clear old data
    loadInProgressPDFs();
}

// Close popup function
function AllPDFclosePopup() {
    document.getElementById('All_Pdf_Popup').style.display = 'none';
}
</script>

<!-- Completed Services -->
<div id="CompletedServices" class="popup-overlay" style="display: none;">
    <div class="CompletedServices_content" style="max-height: 400px; overflow-y: auto;">
        <a class="CompletedServicesClosedButton" onclick="CloseCompletedPDF()">×</a>
        <h1>Completed Services</h1>
        <div id="completedpdf_list" style="max-height: 300px; overflow-y: auto;"></div>
    </div>
</div>
<script>
let completedPDFs = [];
let completedVisibleCount = 10;

function loadCompletedPDFs() {
    fetch('completedpdfs.php')
        .then(response => response.json())
        .then(data => {
            const list = document.getElementById('completedpdf_list');
            if (data.message) {
                list.innerHTML = `<p>${data.message}</p>`;
            } else {
                completedPDFs = data;
                displayCompletedPDFs();
            }
        });
}

function displayCompletedPDFs() {
    const list = document.getElementById('completedpdf_list');
    const currentCount = list.childElementCount;
    const nextCount = Math.min(currentCount + completedVisibleCount, completedPDFs.length);

    for (let i = currentCount; i < nextCount; i++) {
        const iframe = document.createElement('iframe');
        iframe.src = completedPDFs[i];
        iframe.style.width = "100%";
        iframe.style.height = "150px";
        iframe.style.border = "none";
        iframe.style.marginBottom = "10px";
        list.appendChild(iframe);
    }
}

// Lazy load on scroll
document.getElementById('completedpdf_list').addEventListener('scroll', function () {
    const div = this;
    if (div.scrollTop + div.clientHeight >= div.scrollHeight) {
        displayCompletedPDFs();
    }
});

// Open completed popup
function openCompletedPDFPopup() {
    document.getElementById('CompletedServices').style.display = 'block';
    document.getElementById('completedpdf_list').innerHTML = ''; // clear old
    loadCompletedPDFs();
}

// Close popup
function CloseCompletedPDF() {
    document.getElementById('CompletedServices').style.display = 'none';
}
</script>

<!-- Whatsapp icon -->
<div>

<div class="whatsapp-container">
    
    <a href="https://api.whatsapp.com/send?phone=923325450785" class="whatsapp-float" title="Chat on WhatsApp">
      <i class="fab fa-whatsapp"></i>
    </a>
    <div class="whatsapp-text">Chat on WhatsApp</div>
  </div>


  <script>
   
  </script>
<style>
    .whatsapp-container {
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 1000;
      text-align: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .whatsapp-text {
      background-color:#3498DB;
      color: white;
      padding: 6px 12px;
      border-radius: 20px 20px 0 20px;
      margin-bottom: 5px;
      font-size: 14px;
      font-weight: 500;
      box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.2);
     margin-left:10px
      
    }
    .whatsapp-float {
      background-color:#3498DB;
      color: white;
      border-radius: 50%;
      padding: 15px;
      font-size: 40px;
      box-shadow: 2px 2px 10px rgba(0,0,0,0.3);
      text-decoration: none;
      display: inline-block;
      transition: transform 0.3s;
    }

    .whatsapp-float:hover {
      transform: scale(1.1);
    }
  </style>

</div>
      <!-- Confirm Popup -->
      <div id="confirmationPopup" class="popup-overlay" style="display: none;">
         <div class="popup-content">
            <p>You confirm this service?</p>
            <button id="popupCancel" onclick="closePopup()" class="popup-button">Cancel</button>
            <button id="popupOk"  onclick="OpenNewPopup()"  class="popup-button">OK</button>
         </div>
      </div>



      <!-- Popup2-->
      <div id="NewPopup" class="New-Popup" style="display: none;">      
      <div class="New-popup-content">
  <div style="display:flex ; align-items:center ; gap:30px">
  <a href="javascript:void(0);"  id="backarrow2" onclick="GoToBack()">
              <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px; " >
        </i>
    </a>
     <p style="text-align:center">New Popup</p>
  </div>
     <!-- Whatsapp Web Link -->
     <div class="WhatsappDiv">
        <p>Instant Email</p>
        <a href="javascript:void(0);" id="Instant-Email" style="position: fixed;margin-left: 140px;"
                 onclick=emailPopup()>
              <i class="fa-sharp-duotone fa-solid fa-arrow-right" style="font-size:20px;">
              </i>
         </a>
     </div>
</div>
</div>
    
      <!-- Email Popup -->
      <div id="EmailPopup" class="Email-Popup" style="display: none;">
         <div class="email-popup-content">

         <div style="display:flex ; align-items:center ; gap:30px ; margin-top:-40px ; margin-left:20px" >
         <a href="javascript:void(0);"  id="backarrow2" onclick="backpopup()">
                     <i class="fa-sharp-duotone fa-solid fa-arrow-left" style="font-size:20px; " >
               </i>
     
           </a>
              <p class="FormTitle">Send Email</p>
         </div>
        <br><br>
        <form id="emailForm" class="form" action="sendmail.php" method="post">
    <label for="fullName">Full Name:</label><br>
    <input type="text" id="fullName" name="fullName" value="<?php echo $username ? htmlspecialchars($username) : htmlspecialchars($username_company); ?>" readonly required><br><br>



<!-- Hidden User ID -->
<input type="hidden" id="userId" name="userId" value="<?php echo htmlspecialchars($user_id); ?>" readonly required>

<!-- Hidden Email To -->
<input type="hidden" id="emailTo" name="emailto" value="hamidaliababsi6319@gmail.com" readonly required>

<!-- Hidden Email From -->
<input type="hidden" id="emailFrom" name="emailFrom" value="<?php 
    if ($username) {
        echo htmlspecialchars($userEmailValue);
    } elseif ($username_company) {
        echo htmlspecialchars($companyEmailValue);
    } else {
        echo "no user logged in";
    }
?>" readonly required>

<input type="hidden" id="selectedServicesData" name="selectedServicesData">


    <label>Selected Services:</label><br>
    <div id="servicesContainer" name="selectedServices"></div><br><br>

    <label for="message">Message:</label><br>
    <textarea id="message" name="message" rows="4" required></textarea><br><br><br>
   <!-- Place this below your Send Email button -->
<button type="submit" name="submit" class="Formbutton" onclick="handleEmailFormSubmission()">Send Email</button>


<!-- Error message for empty message field -->
<div id="messageError" style="color:red; margin-top:10px;"></div>


<!-- Success message (optional) -->
<div id="successMessage" style="display:none; color:green; margin-top:10px;">
    Email sent successfully!
</div>


<div id="loader" style="display:none; margin-top:10px;">
  <span class="spinner"></span>
</div>

<style>
.spinner {
  display: inline-block;
  width: 20px;
  height: 20px;
  border: 3px solid #ccc;
  border-top: 3px solid #3498db;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  vertical-align: middle;
  margin-right: 8px;
}
@keyframes spin {
  100% { transform: rotate(360deg); }
}
</style>

</form>

<script>
function handleEmailFormSubmission() {
    const services = [];

    // Assuming each service element inside #servicesContainer has data attributes
    const serviceElements = document.querySelectorAll('#servicesContainer .service-item');
    serviceElements.forEach(el => {
        const service = el.getAttribute('data-service');
        const card = el.getAttribute('data-card');
        if (service && card) {
            services.push({ service, card });
        }
    });

    // Save to hidden input
    document.getElementById('selectedServicesData').value = JSON.stringify(services);
}
</script>

<script>
function handleEmailFormSubmission() {
    const message = document.getElementById("message").value.trim();
    const errorDiv = document.getElementById("messageError");
    const loader = document.getElementById("loader");
    const successDiv = document.getElementById("successMessage");

    // Clear previous error
    errorDiv.textContent = "";

    // Validate message
    if (message === "") {
        errorDiv.textContent = "Please write a message before sending.";
        return;
    }


    // Process selected services
    removeuncheckedservices();

    // Submit the form
    document.getElementById("emailForm").submit();
}

    // Show loader
document.getElementById('emailForm').addEventListener('submit', function() {
    // Show the loader
    document.getElementById('loader').style.display = 'block';
    document.getElementById("successMessage").style.display = "block";

});

</script>

   </body>
</html>


    <!-- Script Files -->
<script src="script.js" defer></script>
<script src="localstorageuser.js" defer></script>
<!-- Services Company Formation-->
<script src="./JavascriptFiles/services.js" defer></script>
<!-- Financial Services-->
<script src="./JavascriptFiles/financialservices.js" defer></script>
<script src="./JavascriptFiles/finanicalauditservices.js" defer></script>
<!-- Advisory Services -->
<script src="./JavascriptFiles/advisoryservices.js" defer></script>
<!-- Tax Card JS -->
<script src="./JavascriptFiles/Taxcard.js" defer></script>
<script src="./JavascriptFiles/TaxCardServices.js" defer></script>

<!-- Advisory Card JS -->
 <script src="./JavascriptFiles/AdvisoryCard.js" defer></script>
 <script src="./JavascriptFiles/AdvisoryCard-Services.js" defer></script>


 <!-- ERP Card JS -->
 <script src="./JavascriptFiles/Erp.js" defer></script>
 <script src="./JavascriptFiles/ErpServices.js" defer></script>

 <!-- Confirmation Check Box -->
 <script src="./JavascriptFiles/confirmation.js" defer></script>

 <!-- PopUP  Box -->
 <script src="./JavascriptFiles/popup.js" defer></script>

<!-- Jquery Cdn Link -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Sweet Alert CDN LINK -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if (!empty($_SESSION['status'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("loader").style.display = "none";
    document.getElementById("successMessage").style.display = "block";

    Swal.fire({
        title: "Thank You For Contacting Us",
        text: "<?= addslashes($_SESSION['status']); ?>",
        icon: "success",
        showCancelButton: true,
        confirmButtonText: "Proceed to Payment",
        cancelButtonText: "Cancel"
    }).then(function(result) {
        if (result.isConfirmed) {
            window.location.href = "Payment.php";
        }
    });
});
</script>
<?php unset($_SESSION['status']); ?>
<?php endif; ?>

<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>

<script>
   
function AllPDFclosePopup() {
   document.getElementById("All_Pdf_Popup").style.display="none" 
}


function CloseCompletedPDF(){
   document.getElementById("CompletedServices").style.display="none" 
}

function AllPdfOpen() {
    document.getElementById('All_Pdf_Popup').style.display = 'block';

    // Auto-refresh the iframe every second to get updated PDFs
    setInterval(() => {
        document.getElementById('pdf_iframe').contentWindow.location.reload();
    }, 1);
}

function fetchUpdatedPDFs() {
    fetch(`inprogresspdfs.php?nocache=${new Date().getTime()}`)
        .then(response => response.json())
        .then(data => {
            let pdfListDiv = document.getElementById('pdf_list'); 
            let html = data.length > 0 ? '<ul>' + data.map(pdf => `<li><a href="../../Admin/uploads/${pdf}" >${pdf}</a></li>`).join('') + '</ul>' : '<p>No in-progress PDFs available.</p>';
            pdfListDiv.innerHTML = html;
            setTimeout(fetchUpdatedPDFs, 1000); // Call again after 1 second
        })
        .catch(error => console.error('Error fetching PDFs:', error));
}

fetchUpdatedPDFs(); // Start fetching automatically


function completedfetchUpdatedPDFs() {
    fetch(`completedpdfs.php?nocache=${new Date().getTime()}`)
        .then(response => response.json())
        .then(data => {
            let pdfListDiv = document.getElementById('completedpdf_list');
            let html = data.length > 0 ? '<ul>' + data.map(pdf => `<li><a href="../../Admin/uploads/${pdf}">${pdf}</a></li>`).join('') + '</ul>' : '<p>No completed PDFs available.</p>';
            pdfListDiv.innerHTML = html;
            setTimeout(completedfetchUpdatedPDFs, 1000); // Call again after 1 second
        }) 
        .catch(error => console.error('Error fetching PDFs:', error));
} 


completedfetchUpdatedPDFs(); // Start fetching automatically
</script>


<script>
document.getElementById('emailForm').addEventListener('submit', function (e) {
    // Your logic to remove services here
    removeAllServices(); // Call your custom cleanup function
});

// A custom version of removeService for form submission
function removeAllServices() {
    const hiredServices = JSON.parse(localStorage.getItem(storageKey)) || [];

    const container = document.getElementById('securedServicesContainer');
    
    hiredServices.forEach(service => {
        // Here you can re-display cards if needed
        showCardSection(service.serviceName); // restore hidden card
    });

    localStorage.removeItem(storageKey); // Clean up

    if (container) {
        container.innerHTML = ''; // Clear the container
        container.style.display = 'none';
    }

    console.log('All services removed from localStorage after email submit.');
}


</script>
<script>
document.getElementById('all-services').addEventListener('change', function () {
    const value = this.value;
    if (!value) return;

    // Remove previous highlights
    document.querySelectorAll('.highlight-service').forEach(el => el.classList.remove('highlight-service'));

    const parts = value.split('|');

    // ERP Section
    if (parts[0] === 'ERP') {
        showErp();
        if (parts[1] === 'Quick Books') {
            ShowQuickBooksServices();
            highlightByService(parts[2], {
                "Full Implementation": "Quick-Books-Full-Implementation-DIV",
                "Book Keeping": "Book-Keeping-DIV",
                "VAT Recording": "VAT-Recording-DIV",
                "Accounts Preparation": "Accounts-Preparation-DIV",
                "Daily Transaction Recording": "Daily-Transaction-Recording-DIV"
            });
        }
        if (parts[1] === 'Oracle') {
            ShowOracleServices();
            highlightByService(parts[2], {
                "Financial": "Financial-oracle-DIV",
                "Procure To Pay": "Procure-To-Pay-DIV",
                "Order to Cash": "Order-to-Cash-DIV",
                "Inventory": "Inventory-DIV",
                "Costing": "Costing-DIV",
                "Daily Support": "Daily-Support-DIV",
                "Year End Closing": "Year-End-Closing-DIV",
                "Landed Cost Management": "Landed-Cost-Management-DIV"
            });
        }
        if (parts[1] === 'Excel') {
            ShowExcelServices();
            highlightByService(parts[2], {
                "Accounting": "Excell-Accounting-DIV",
                "Automation and Controls": "Automation-Controls-DIV",
                "Excel Tranasaction Recording": "ranasaction-Recording-DIV"
            });
        }
    }

    // Tax Section
    if (parts[0] === 'Tax') {
        showtaxcard();
        if (parts[1] === 'Pak') {
            showpakservices();
            highlightByService(parts[2], {
                "NTN": "NTN-DIV",
                "Pak_Income_Tax_Return": "INCOME-Text",
                "Corporate_Tax_Return": "Corporate-Text",
                "Sale_Tax_Return": "Sale-tax-Text",
                "Withholding_Tax_Return": "Withholding-Tax-Return-Text"
            });
        }
        if (parts[1] === 'USA') {
            showusasservices();
            if (parts[2] === 'Individual_Income_Tax_Return') {
                highlightDiv("Individual-Text");
            }
            if (parts[2] === 'Business_Tax_Return') {
                showBusinessServices();
                highlightByService(parts[3], {
                    "Sole_Proprietorship": "Sole-Proprietorship-DIV",
                    "Partner_Ship": "Partner-Ship-DIV",
                    "Corporation": "Corporation-DIV"
                });
            }
            if (parts[2] === 'Employement_Tax_Return') {
                showEmployementServices();
                highlightByService(parts[3], {
                    "Employers_Federal_UnEmployment": "Federal-Employers-DIV",
                    "Quarterly_Federal_Tax_return": "Quarterly-DIV",
                    "Wage_and_Tax_Statement": "Wage-DIV"
                });
            }
        }
        if (parts[1] === 'UK') {
            showpukservices();
            highlightByService(parts[2], {
                "Corporate_Tax_Return": "Corporate-Tax-Return-DIV",
                "Value_Added_Tax_Return": "Value-Added-Tax-Return-Div",
                "Capital_Gain_Tax_Return": "Capital-gain-Tax-Return-DIV",
                "Payroll_Tax": "Payroll-Tax-DIV",
                "Income_Tax_Return": "Uk_income_tax"
            });
        }
    }

    // Advisory Section
    if (parts[0] === 'Advisory') {
        showadvisory();
        if (parts[1] === 'Corporate Hierarchy') {
             showCorporateHierarchy();
            highlightByService(parts[1], {
            "Corporate Hierarchy": "Corporate-Hierarchy-DIV"
           
        });
        }
        if (parts[1] === 'Financial Advisory') {
            showfinancialservices();       
            highlightByService(parts[2], {
                "Financial Planning": "financialplanning-Planning-DIV" 
           
            });
        }
        if (parts[1] === 'Tax Advisory') {
            showtaxadvisory();
            highlightByService(parts[2], {
                "Tax Exemption Guidance": "Exemption-DIV",
                "Tax Notices": "Notices-DIV",
                "Tax Planning": "Tax-Planning-DIV"
            });
        }
    }

    // Financial Section
    if (parts[0] === 'Financial') {
        showfinancial();
        highlightByService(parts[1], {
            "Virtual CFO": "Virtual-CFO-DIV",
            "Financial Statement": "Financial-Statement-DIV",
            "Finanacial Analysis": "Financial-Analysis-DIV",
            "Pitch Deck": "Pitch-Deck-DIV",
            "Audit": "Audit-DIV"
        });
        if (parts[1] === 'Audit') {
            showauditservices();
            highlightByService(parts[2], {
                "Finance Audit": "Finance-Audit-DIV",
                "Tax Audit": "Tax-Audit-DIV",
                "Inventory Audit": "Inventory-Audit-DIV"
            });
        }
    }

    // Company Formation Section
    if (parts[0] === 'CompanyFormation') {
        showCompanyFormationCard();
        highlightByService(parts[1], {
            "Pakistan": "pakdiv",
            "United_States": "usdiv",
            "United_Kingdom": "ukdiv",
            "Dubai": "dubaidiv"
        });
    }
});

// ✅ Highlight Helpers
function highlightByService(service, idMap) {
    if (idMap[service]) {
        highlightDiv(idMap[service]);
    }
}

function highlightDiv(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add('highlight-service');
}

// ✅ Scroll Functions (no hiding logic)
function showErp() { document.getElementById('card4').scrollIntoView({ behavior: "smooth" }); }
function showtaxcard() { document.getElementById('card2').scrollIntoView({ behavior: "smooth" }); }
function showadvisory() { document.getElementById('card3').scrollIntoView({ behavior: "smooth" }); }
function showfinancial() { document.getElementById('card5').scrollIntoView({ behavior: "smooth" }); }
function showCompanyFormationCard() { document.getElementById('card1').scrollIntoView({ behavior: "smooth" }); }

// ✅ Dummy service-showing functions (these should NOT hide anything)
function ShowQuickBooksServices() {}
function ShowOracleServices() {}
function ShowExcelServices() {}
function showpakservices() {}
function showusasservices() {}
function showBusinessServices() {}
function showEmployementServices() {}
function showpukservices() {}
function showadvisory() {}
function showfinancialservices() {}
function showtaxadvisory() {}
function showauditservices() {}
function showCorporateHierarchy() {}
</script>

<style>
.highlight-service {
    background:blueviolet !important;
 
    border-radius: 8px;
}
</style>

<style>

.choices {
    position: relative;
    overflow: hidden;
    margin-bottom: 24px;
    font-size: 16px;
    width: 340px;
    border: 2px solid;
    color:black
}

.choices__inner {
    display: flex
;
    vertical-align: top;
    width: 95%;
    background-color: #f9f9f9;
    padding: 7.5px 7.5px 3.75px;
    border: 1px solid #ddd;
    border-radius: 2.5px;
    font-size: 14px;
    min-height: 44px;
    overflow: hidden;
    align-items: center;
}
#all-services {
  visibility: hidden;
}
.choices__list--dropdown, .choices__list[aria-expanded] {
    max-height: 220px !important;
    overflow-y: auto !important;
    box-sizing: border-box;
    z-index: 9999;
}
.choices__placeholder {
    opacity: 1 !important; 
    color: black !important;
}
</style>



<!-- Tom Select JS -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script> 

<script>
document.addEventListener('DOMContentLoaded', function () {
    const choices = new TomSelect('#all-services', {
        searchEnabled: true,
        placeholderValue: 'Search or select a service',
        searchPlaceholderValue: 'Type to search...',
        shouldSort: false,
        searchResultLimit: 100,

    });
});
</script>
<style>
    /* Custom Tom Select Styles */
.ts-wrapper {
    font-family: 'Segoe UI', Arial, sans-serif;
    font-size: 1rem;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    background: #fff;
    transition: border-color 0.2s;
    width: 360px;
    display: flex
;
    align-items: center;
}

.ts-wrapper.focus {
  border-color: #2563eb;
  box-shadow: 0 0 0 2px #2563eb22;
}

.ts-control {
  min-height: 44px;
  padding: 8px 12px;
  border: none;
  background: transparent;
  box-shadow: none;
}

.ts-dropdown {
  border-radius: 8px;
  border: 1px solid #d1d5db;
  box-shadow: 0 8px 24px rgba(0,0,0,0.08);
  margin-top: 4px;
  background: #fff;
  z-index: 1000;
}

.ts-dropdown .option {
  padding: 10px 16px;
  border-radius: 4px;
  transition: background 0.15s;
  cursor: pointer;
}

.ts-dropdown .option.selected,
.ts-dropdown .option.active {
  background: #2563eb;
  color: #fff;
}

.ts-dropdown .option:hover {
  background: #e0e7ff;
  color: #1e293b;
}

.ts-dropdown .optgroup-header {
  font-weight: 600;
  color: #64748b;
  padding: 8px 16px 4px 16px;
  font-size: 0.95em;
  background: #f1f5f9;
  border-radius: 4px 4px 0 0;
  margin-top: 8px;
}

.ts-dropdown .no-results {
  color: #9ca3af;
  padding: 12px 16px;
  text-align: center;
}

.ts-control input {
  font-size: 1rem;
  padding: 0;
  margin: 0;
}

.ts-wrapper.single .ts-control {
  cursor: pointer;
}

.ts-wrapper .ts-control > .item {
  background: none;
  color: #1e293b;
  font-weight: 500;
  padding: 0;
  margin: 0;
}

.ts-wrapper .ts-control > .item:after {
  display: none;
}
</style>