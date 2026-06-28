<?php
// Database connection settings
require('../config.php');

$user_id = isset($_GET['user_id']) ? $con->real_escape_string($_GET['user_id']) : null;
$row = isset($_GET['row']) ? (int)$_GET['row'] : 1;

// Fetch user details for display
$user_query = "SELECT username, email_from FROM user_services WHERE user_id = '$user_id' LIMIT 1";
$user_result = $con->query($user_query);
$username = '';
$email = '';
if ($user_result && $user_result->num_rows > 0) {
    $user_data = $user_result->fetch_assoc();
    $username = htmlspecialchars($user_data['username']);
    $email = htmlspecialchars($user_data['email_from']);
}

// Handle PDF upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf_file'])) {
    $pdf_file = $_FILES['pdf_file'];

    if ($pdf_file['error'] === UPLOAD_ERR_OK) {
        $original_pdf_name = pathinfo($pdf_file['name'], PATHINFO_FILENAME);
        $pdf_extension = pathinfo($pdf_file['name'], PATHINFO_EXTENSION);

        // Fetch the current version number
        $version_query = "SELECT COUNT(*) AS version_count FROM user_pdfs WHERE user_service_id = (SELECT id FROM user_services WHERE user_id = '$user_id' AND row = $row)";
        $version_result = $con->query($version_query);
        $version = ($version_result && $version_result->num_rows > 0) ? $version_result->fetch_assoc()['version_count'] + 1 : 1;

        // Generate PDF name
        $unique_number = rand(100, 999); 
        $pdf_name = "{$unique_number}_OC_{$version}_{$original_pdf_name}.{$pdf_extension}";
        $target_dir = "../uploads/";
        $target_file = $target_dir . $pdf_name;

        if (move_uploaded_file($pdf_file['tmp_name'], $target_file)) {
            // Insert PDF data
            $insert_pdf_sql = "INSERT INTO user_pdfs (user_service_id, username, awaiting_user_acceptance, user_id, row)
            VALUES ((SELECT id FROM user_services WHERE user_id = '$user_id' AND row = $row), 
                    '$username', '$pdf_name',  '$user_id', $row)";
            if ($con->query($insert_pdf_sql)) {
                echo "PDF uploaded successfully as {$pdf_name} for row {$row}.";
            } else {
                echo "Error inserting into database: " . $con->error;
            }
        } else {
            echo "Error uploading the file.";
        }
    }
}

// Fetch services and associated data
$sql = "SELECT user_id, username, email_from, row FROM user_services WHERE user_id = '$user_id'";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Details</title>
    <style><?php require "UserDetail.css"; ?></style>
</head>
<body>
<div style="display:flex; justify-content:center">
    <a href="AdminDashboard.php">Admin Dashboard</a>
</div>
<h1>User Details</h1>
<div class="user-info">
    <h1>User ID</h1> <span><?php echo htmlspecialchars($user_id); ?></span>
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

                // Services
                $services_query = "SELECT DISTINCT services FROM user_services WHERE user_id = '$user_id' AND row = $row";
                $services_result = $con->query($services_query);
                echo "<td><ul>";
                while ($service_row = $services_result->fetch_assoc()) {
                    echo "<li>" . htmlspecialchars($service_row["services"]) . "</li>";
                }
                echo "</ul></td>";

                // Upload PDF
                echo "<td>
                        <form action='?user_id=$user_id&row=$row' method='post' enctype='multipart/form-data'>
                            <input type='file' name='pdf_file' accept='application/pdf' required>
                            <br><br>
                            <input type='submit' value='Upload PDF'>
                        </form>
                     </td>";

                // Awaiting User Acceptance PDFs
                echo "<td>";
                $awaiting_query = "SELECT awaiting_user_acceptance FROM user_pdfs 
                                   WHERE user_service_id = (SELECT id FROM user_services WHERE user_id = '$user_id' AND row = $row)";
                $awaiting_result = $con->query($awaiting_query);
                if ($awaiting_result && $awaiting_result->num_rows > 0) {
                    while ($row = $awaiting_result->fetch_assoc()) {
                        $pdf = htmlspecialchars($row["awaiting_user_acceptance"]);
                        echo "<div><a href='../uploads/$pdf'>$pdf</a></div>";
                    }
                } else {
                    echo "No PDFs in Awaiting User Acceptance";
                }
                echo "</td>";

                // Add placeholders for other sections
                echo "<td>No in-progress PDFs</td>";
                echo "<td>No declined PDFs</td>";
                echo "<td>No awaiting completion PDFs</td>";
                echo "<td>No completed PDFs</td>";

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No user data found.</td></tr>";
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