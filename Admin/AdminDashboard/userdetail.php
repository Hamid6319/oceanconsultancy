<?php
// Database connection settings

require('../config.php');

$user_id = isset($_GET['user_id']) ? $con->real_escape_string($_GET['user_id']) : null;
$row = isset($_GET['row']) ? (int)$_GET['row'] : 1;

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");


$user_query = "SELECT username, email_from FROM user_services WHERE user_id = '$user_id' LIMIT 1";
$user_result = $con->query($user_query);
$username = '';
$email = '';

if ($user_result && $user_result->num_rows > 0) {
    $user_data = $user_result->fetch_assoc();
    $username = htmlspecialchars($user_data['username']);
    $email = htmlspecialchars($user_data['email_from']);
}


$username = '';
$email = '';

// First, check in singleuserdetail
$user_query = "SELECT username, email FROM singleuserdetail WHERE user_id = '$user_id' LIMIT 1";
$user_result = $con->query($user_query);

if ($user_result && $user_result->num_rows > 0) {
    $user_data = $user_result->fetch_assoc();
    $username = htmlspecialchars($user_data['username']);
    $email = htmlspecialchars($user_data['email']);
} else {
    // If not found in singleuserdetail, check in companyuserdetail
    $user_query = "SELECT username_company, email_company FROM companyuserdetail WHERE user_id = '$user_id' LIMIT 1";
    $user_result = $con->query($user_query);
    if ($user_result && $user_result->num_rows > 0) {
        $user_data = $user_result->fetch_assoc();
        $username = htmlspecialchars($user_data['username_company']);
        $email = htmlspecialchars($user_data['email_company']);
    }
}
// Check if a PDF file was uploaded
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf_file'])) {
    $pdf_file = $_FILES['pdf_file'];

    if ($pdf_file['error'] === UPLOAD_ERR_OK) {
        $original_pdf_name = pathinfo($pdf_file['name'], PATHINFO_FILENAME);
        $pdf_extension = pathinfo($pdf_file['name'], PATHINFO_EXTENSION);

        // Determine the current version number
        $version_query = "SELECT COUNT(*) AS version_count FROM user_pdfs 
                          WHERE user_service_id = (SELECT id FROM user_services WHERE user_id = '$user_id' AND row = $row)";
        $version_result = $con->query($version_query);
        $version = ($version_result && $version_result->num_rows > 0) ? $version_result->fetch_assoc()['version_count'] + 1 : 1;

        // Define PDF name
        $unique_number = rand(100, 999);
        $pdf_name = "{$unique_number}_OC_{$version}_{$original_pdf_name}.{$pdf_extension}";
        $target_file = "../uploads/" . $pdf_name;

        // Move file
        if (move_uploaded_file($pdf_file['tmp_name'], $target_file)) {
            // Insert into database
            $insert_pdf_sql = "INSERT INTO user_pdfs (user_service_id, pdf_id, username, awaiting_user_acceptance, user_id, row)
                               VALUES ((SELECT id FROM user_services WHERE user_id = '$user_id' AND row = $row), 
                               '$unique_number', '$username', '$pdf_name', '$user_id', $row)";
            if ($con->query($insert_pdf_sql)) {
                // Update notification flag
                $con->query("UPDATE user_pdfs 
                             SET notification_sent = $version 
                             WHERE user_service_id = (SELECT id FROM user_services WHERE user_id = '$user_id' AND row = $row) 
                             AND awaiting_user_acceptance = '$pdf_name'");
                echo "PDF uploaded successfully as {$pdf_name}.";
            } else {
                echo "Database error: " . $con->error;
            }
        } else {
            echo "File upload failed.";
        }
    }
}
// Fetch user data from user_services table based on user_id and row
$sql = "SELECT user_id, username, email_from, row FROM user_services WHERE user_id = '$user_id'";
$result = $con->query($sql);



// Process the 'Complete' action
// Process the 'Complete' action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete_pdfs'])) {
    $user_id = $con->real_escape_string($_POST['user_id']);
    $row = intval($_POST['row']);

    if (!empty($_POST['selected_pdfs']) && is_array($_POST['selected_pdfs'])) {
        foreach ($_POST['selected_pdfs'] as $pdf_name) {
            $pdf_name_safe = $con->real_escape_string($pdf_name);

            $update_query = "
                UPDATE user_pdfs 
                SET awaiting_completion_pdf = '$pdf_name_safe',
                    inprogress_pdfs = '',
                    notification_status = 1
                WHERE user_service_id = (
                    SELECT id FROM user_services 
                    WHERE user_id = '$user_id' AND row = $row
                )
                AND inprogress_pdfs = '$pdf_name_safe'
            ";

            $con->query($update_query); // you can also handle errors here
        }

        // Redirect to prevent resubmission
        header("Location: userdetail.php?user_id=$user_id&row=$row");
        exit();
    } else {
        echo "<script>alert('No PDF selected to complete.');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile Details</title>

    <style><?php require "UserDetail.css"; ?></style>
    
</head>
<body>
<br>
<div style="display:flex; justify-content:center">
    <a href="AdminDashboard.php">Admin Dashboard</a>
</div>
<h1>User Details</h1>

<!-- Updated section to display user information -->
<div class="user-info">
    <h1>User Id</h1> <span><?php echo htmlspecialchars($user_id); ?></span>
    <h1>User Name</h1> <span><?php echo $username; ?></span>
    <h1>User Email</h1> <span><?php echo $email; ?></span>
</div>

<div class="user-details">
   <table>
       <tr>
           <th>Services</th>
           <th>Upload PDF</th>
           <th>Awaiting User Acceptance</th>
           <th>In-Progress PDFs</th>
           <th>Declined PDFs</th>
           <th>Awaiting Completion</th>
           <th>Completed PDFs</th>
       </tr>
       <?php
       if ($result && $result->num_rows > 0) {
           while ($user_data = $result->fetch_assoc()) {
               $row = htmlspecialchars($user_data["row"]);

               echo "<tr>";

               // Display services
               $services_query = "SELECT DISTINCT services FROM user_services WHERE user_id = '$user_id' AND row = $row";
               $services_result = $con->query($services_query);
            echo "<td><ul>";

while ($service_row = $services_result->fetch_assoc()) {
    $services_string = $service_row['services'];

    if (!$services_string) {
        echo "<li style='color:red;'>No service data</li>";
        continue;
    }

    // Split by card sections using '|'
    $card_sections = explode('|', $services_string);

    foreach ($card_sections as $section) {
        $parts = explode(':', $section, 2);

        if (count($parts) === 2) {
            $card_name = trim($parts[0]);
            $services = array_map('trim', explode(',', $parts[1]));
            echo "<li><b>"   . htmlspecialchars($card_name) . "</b>: " . htmlspecialchars(implode(", ", $services)) . "</li>";
        } else {
            // Handle unexpected format
            echo "<li style='color:red;'>Invalid service format: " . htmlspecialchars($section) . "</li>";
        }
    }
}

echo "</ul></td>";

               // Upload PDF form
             echo "<td>
    <form action='?user_id=$user_id&row=$row' method='post' enctype='multipart/form-data' onsubmit='disableButton(this)'>
        <input type='file' name='pdf_file' accept='application/pdf' required>
        <br><br>
        <input type='submit' value='Upload PDF'>
    </form>
    <script>
        function disableButton(form) {
            const submitButton = form.querySelector(\"input[type='submit']\");
            submitButton.disabled = true;
            submitButton.value = 'Uploading...'; // Optional
        }
    </script>
</td>";


   // Display awaiting user acceptance PDFs
// Display awaiting user acceptance PDFs
echo "<td>";
$pdf_query = "SELECT awaiting_user_acceptance FROM user_pdfs 
              WHERE user_service_id = (
                  SELECT id FROM user_services 
                  WHERE user_id = '$user_id' AND row = $row
              )";
$pdf_result = $con->query($pdf_query);

if ($pdf_result && $pdf_result->num_rows > 0) {
    $hasPdf = false; // Flag to check if any valid PDF exists
    while ($pdf_row = $pdf_result->fetch_assoc()) {
        $pdf = htmlspecialchars($pdf_row["awaiting_user_acceptance"]);
        if (!empty($pdf)) {
            echo "<div><a href='../uploads/$pdf'>$pdf</a></div>"
;
            $hasPdf = true;
        }
    }
    if (!$hasPdf) {
        echo "<div>No PDF is awaiting approval</div>";
    }
} else {
    echo "<div>No PDF is awaiting approval</div>";
}
echo "</td>";


// Display in-progress PDFs
echo "<td>";
$found_inprogress_pdfs = false;

echo "<form id='completeForm' method='POST' action='userdetail.php' onsubmit='return validateForm()'>";
echo "<input type='hidden' name='user_id' value='" . htmlspecialchars($user_id) . "'>";
echo "<input type='hidden' name='row' value='" . htmlspecialchars($row) . "'>";

$inprogress_pdf_query = "SELECT inprogress_pdfs FROM user_pdfs 
                         WHERE user_service_id = (
                             SELECT id FROM user_services 
                             WHERE user_id = ? AND row = ?
                         ) 
                         AND inprogress_pdfs IS NOT NULL";
$stmt = $con->prepare($inprogress_pdf_query);
$stmt->bind_param("si", $user_id, $row);
$stmt->execute();
$inprogress_pdf_result = $stmt->get_result();

// Collect all non-empty PDFs first
$pdf_list = [];
while ($pdf_row = $inprogress_pdf_result->fetch_assoc()) {
    $pdf = trim($pdf_row["inprogress_pdfs"]);
    if (!empty($pdf)) {
        $pdf_list[] = htmlspecialchars($pdf);
    }
}

if (count($pdf_list) > 0) {
    // Show Select All checkbox only if there are PDFs
    echo "<div style='margin-bottom: 10px;'>
            <input type='checkbox' id='select_all_$row' onclick='toggleAllCheckboxes(this, $row)'>
            <label for='select_all_$row'><strong>Select All</strong></label>
          </div>";

    // Show PDFs
    foreach ($pdf_list as $pdf) {
        echo "<div style='display: flex; align-items: center; margin-bottom: 5px;'>
                <input type='checkbox' name='selected_pdfs[]' value='$pdf' class='pdf_checkbox_$row' id='pdf_$pdf'>
                <label for='pdf_$pdf' style='margin-left: 10px;'></label>
                <div style='margin-left: 10px;'><a href='../uploads/$pdf' target='_blank'>$pdf</a></div>
              </div>";
    }

    echo "<button type='submit' name='complete_pdfs' style='margin-top:10px;'>Complete Selected PDFs</button>";
} else {
    echo "<div>No PDF is in progress</div>";
}

echo "</form>";
echo "</td>";



             // Display declined PDFs
// Display declined PDFs
echo "<td>";
$decline_pdf_query = "SELECT decline_pdf FROM user_pdfs WHERE user_id = '$user_id' AND row = $row";
$decline_pdf_result = $con->query($decline_pdf_query);

if ($decline_pdf_result && $decline_pdf_result->num_rows > 0) {
    $hasPdf = false; // Flag to check if any PDF exists
    while ($decline_pdf_row = $decline_pdf_result->fetch_assoc()) {
        $pdf = htmlspecialchars($decline_pdf_row["decline_pdf"]);
        if (!empty($pdf)) {
            $hasPdf = true;
            // Display the link to the PDF
            echo "<div><a href='../uploads/$pdf'>$pdf</a></div>";
        }
    }
    if (!$hasPdf) {
        // If no valid PDF found, show a message
        echo "<div>No PDF available</div>";
    }
} else {
    // If the query has no results, show a message
    echo "<div>No PDF available</div>";
}
echo "</td>";

               // Display awaiting completion PDFs
            // Display awaiting completion PDFs
echo "<td>";
$awaiting_completion_query = "SELECT awaiting_completion_pdf FROM user_pdfs WHERE user_id = '$user_id' AND row = $row";
$awaiting_completion_result = $con->query($awaiting_completion_query);

if ($awaiting_completion_result && $awaiting_completion_result->num_rows > 0) {
    $hasPdf = false; // Flag to check if any valid PDF exists
    while ($awaiting_completion_pdf_row = $awaiting_completion_result->fetch_assoc()) {
        $pdf = htmlspecialchars($awaiting_completion_pdf_row["awaiting_completion_pdf"]);
        if (!empty($pdf)) {
            echo "<div><a href='../uploads/$pdf'>$pdf</a></div>";
            $hasPdf = true;
        }
    }
    if (!$hasPdf) {
        echo "<div>No PDF is available for completion approval.</div>";
    }
} else {
    // Handle the case when no rows are returned
    echo "<div>No PDF is available for completion approval.</div>";
}

// Display completed PDFs
echo "<td>";

$hasPdf = false;
$completed_pdfs = [];
$row = intval($row);

// Fetch PDFs
$completed_pdf_query = "SELECT completed_pdf FROM user_pdfs 
                        WHERE user_service_id = (
                            SELECT id FROM user_services WHERE user_id = ? AND `row` = ?
                        )";

$stmt = $con->prepare($completed_pdf_query);
$stmt->bind_param("si", $user_id, $row);
$stmt->execute();
$completed_pdf_result = $stmt->get_result();

if ($completed_pdf_result->num_rows > 0) {
    while ($completed_pdf_row = $completed_pdf_result->fetch_assoc()) {
        if (!empty($completed_pdf_row["completed_pdf"])) {
            $completed_pdfs[] = htmlspecialchars($completed_pdf_row["completed_pdf"], ENT_QUOTES, 'UTF-8');
            $hasPdf = true;
        }
    }
}

$container_id = "completed-pdf-pagination-" . $row;

if ($hasPdf) {
    echo "<div id='$container_id' class='completed-pdf-pagination'></div>";

    // Store PDFs in a hidden input as JSON
    echo "<input type='hidden' id='pdf-data-$row'  value='" . json_encode($completed_pdfs) . "'>";
    
    // Add pagination controls
    echo "<div id='pagination-controls-$row'>
            <button onclick='changePage($row, -1)'>Prev</button>
            <span id='page-number-$row'>1</span>
            <button onclick='changePage($row, 1)'>Next</button>
          </div>";
} else {
    echo "<div>No PDF is completed yet.</div>";
}

echo "</td>";


               echo "</tr>";
           }
       } else {
           echo "<tr><td colspan='7'>No user data</td></tr>";
       }
       ?>
   </table>
</div>


</body>
</html>


<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    } 
</script>
<script>
function validateForm() {
    const checkboxes = document.querySelectorAll("input[name='selected_pdfs[]']:checked");
    if (checkboxes.length === 0) {
        alert("Please select a PDF to mark as complete.");
        return false;
    }
    return confirm("Are you sure you want to mark selected PDF(s) as complete?");
}
</script>
<script>
const currentPage = {};
function renderPdfPagination(rowId) {
    const container = document.getElementById(`completed-pdf-pagination-${rowId}`);
    const dataInput = document.getElementById(`pdf-data-${rowId}`);
    const pageDisplay = document.getElementById(`page-number-${rowId}`);
    
    const pdfs = JSON.parse(dataInput.value);
    const perPage = 5;
    
    const page = currentPage[rowId] || 1;
    const start = (page - 1) * perPage;
    const end = start + perPage;

    container.innerHTML = ''; // Clear existing content

    pdfs.slice(start, end).forEach(pdf => {
        const link = document.createElement('a');
        link.href = `../uploads/${pdf}`;
        link.target = '_blank';
        link.innerText = pdf;

        const div = document.createElement('div');
        div.className = 'completed-pdf';
        div.appendChild(link);
        container.appendChild(div);
    });

    // Update page number display
    if (pageDisplay) {
        pageDisplay.innerText = page;
    }

    // Disable Prev/Next buttons if needed
    const prevBtn = document.querySelector(`#pagination-controls-${rowId} button:nth-child(1)`);
    const nextBtn = document.querySelector(`#pagination-controls-${rowId} button:nth-child(3)`);

    prevBtn.disabled = page === 1;
    nextBtn.disabled = end >= pdfs.length;
}

function changePage(rowId, direction) {
    currentPage[rowId] = (currentPage[rowId] || 1) + direction;
    renderPdfPagination(rowId);
}

// Auto-render pagination on load
window.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll("input[id^='pdf-data-']").forEach(input => {
        const rowId = input.id.split('-')[2];
        currentPage[rowId] = 1;
        renderPdfPagination(rowId);
    });
});
</script>

<script>
function toggleAllCheckboxes(selectAllCheckbox, row) {
    const checkboxes = document.querySelectorAll('.pdf_checkbox_' + row);
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
}
</script>

