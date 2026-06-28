    <?php
    require('../config.php');

    // Fetch single users
    $singleUserSql = "SELECT user_id, username AS name FROM singleuserdetail";
    $singleUsers = $con->query($singleUserSql);

    // Fetch company users
    $companyUserSql = "SELECT user_id, username_company AS name FROM companyuserdetail";
    $companyUsers = $con->query($companyUserSql);
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Admin Dashboard - User List</title>

        <!-- DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
        
        <style>
            <?php include "AdminDashboard.css"; ?>
            .table-container {
                width: 90%;
                margin: 30px auto;
            }
            h2 {
                text-align: center;
                color: #007BFF;
                margin-top: 40px;
            }

            th{
                background-color: #007BFF !important;
                margin-top:10px;
            }
            /* Reduce gap between DataTable control (Show entries & Search) and the table */
.dataTables_wrapper {
    margin-top: 10px; /* Adjust as needed */
}

/* Optional: Adjust padding for the table header */
table.dataTable thead th {
    padding: 8px 10px; /* Reduce if needed */
}

        </style>
    </head>
    <body>
        <?php require('./Components/Header.php') ?>

        <div class="HeroSection">
            <h1>WELCOME Admin DASHBOARD</h1>
        </div>

        <div class="table-container">
            <h2>Single Users</h2>
            <table id="singleUsersTable" class="display">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($singleUsers->num_rows > 0) {
                        while($row = $singleUsers->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['user_id']}</td>
                                    <td>{$row['name']}</td>
                                    <td style=text-align:left;><a href='userdetail.php?user_id={$row['user_id']}'>View Details</a></td>
                                </tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="table-container">
            <h2>Company Users</h2>
            <table id="companyUsersTable" class="display">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Company Name</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($companyUsers->num_rows > 0) {
                        while($row = $companyUsers->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['user_id']}</td>
                                    <td>{$row['name']}</td>
                                    <td style=text-align:left;><a href='userdetail.php?user_id={$row['user_id']}'>View Details</a></td>
                                </tr>";
                        }
                    }
                    $con->close();
                    ?>
                </tbody>
            </table>
        </div>

        <?php require('./Components/Footer.php') ?>

        <!-- jQuery and DataTables Scripts -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

        <script>
            $(document).ready(function() {
                $('#singleUsersTable').DataTable({
                    pageLength: 10,
                    responsive: true
                });
                $('#companyUsersTable').DataTable({
                    pageLength: 10,
                    responsive: true
                });
            });

            if (window.history.replaceState) {
                window.history.replaceState(null, null, window.location.href);
            }
        </script>
    </body>
    </html>
