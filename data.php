<?php
include "db_connection.php";

$sql_fetch = "SELECT * FROM registration ORDER BY reg_id DESC";
$result = mysqli_query($conn, $sql_fetch);

if (!$result) {
    if (isset($_GET['format']) && $_GET['format'] == 'json') {
        header('Content-Type: application/json');
        echo json_encode(array());
    } else {
        die("Database query failed: " . mysqli_error($conn));
    }
    exit;
}

if (isset($_GET['format']) && $_GET['format'] == 'json') {
    $users = array();
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
    }
    header('Content-Type: application/json');
    echo json_encode($users);
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            padding: 20px;
            margin: 0;
        }

        .table-container {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            max-width: 1000px;
            margin: 0 auto;
        }

        h2 {
            margin-top: 0;
            text-align: center;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: white;
            min-width: 600px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        @media screen and (max-width: 768px) {
            body {
                padding: 10px;
            }

            .table-container {
                padding: 10px;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 6px 4px;
            }

            .table-wrapper {
                overflow-x: auto;
            }
        }

        @media screen and (max-width: 600px) {
            .table-mobile tr {
                display: block;
                margin-bottom: 10px;
                border: 1px solid #ddd;
                border-radius: 4px;
                padding: 8px;
                background-color: white;
            }

            .table-mobile td {
                display: block;
                text-align: right;
                padding: 5px;
                border: none;
                position: relative;
            }

            .table-mobile td:before {
                content: attr(data-label) ": ";
                position: absolute;
                left: 8px;
                font-weight: bold;
            }
        }
    </style>
</head>
<body>
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div style="text-align: center; margin: 10px 0; color: green; font-weight: bold;">
            New record created successfully!
        </div>
    <?php endif; ?>

    <div class="table-container">
        <h2>REGISTERED USERS</h2>
        <div class="table-wrapper">
            <table class="table-mobile">
                <thead>
                    <tr>
                        <th>Reg. ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Date of Birth</th>
                        <th>Email</th>
                        <th>Mobile No.</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td data-label='Reg. ID'>" . $row['reg_id'] . "</td>";
                            echo "<td data-label='First Name'>" . htmlspecialchars($row['first_name']) . "</td>";
                            echo "<td data-label='Last Name'>" . htmlspecialchars($row['last_name']) . "</td>";
                            echo "<td data-label='Date of Birth'>" . $row['dob'] . "</td>";
                            echo "<td data-label='Email'>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td data-label='Mobile No.'>" . htmlspecialchars($row['mobile_number']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>No users found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div style="text-align: center; margin-top: 20px;">
        <a href="index.php" style="color: white; background-color: #666; text-decoration: none; margin-right: 15px; padding: 8px 15px; border: none; border-radius: 4px;">Add New User</a>
        <a href="data.php" style="color: white; background-color: #666; text-decoration: none; padding: 8px 15px; border: none; border-radius: 4px;">Refresh Users</a>
    </div>
</body>
</html>
<?php
}
mysqli_close($conn);
?>