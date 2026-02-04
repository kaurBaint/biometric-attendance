<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Log Display</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1 {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<?php

// Include the configuration file
include('config.php');

try {
    // Establish a database connection using PDO
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';port=3306';
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    echo "<h1>Attendance Log Display</h1>";

    // Perform a sample query and display the results
    $query = 'SELECT id, user_id, log_date, log_time, log_status, device_sn FROM att_log';
    $stmt = $pdo->query($query);

    echo '<table>';
    echo '<tr>';
    echo '<th>ID</th>';
    echo '<th>User ID</th>';
    echo '<th>Log Date</th>';
    echo '<th>Log Time</th>';
    echo '<th>Log Status</th>';
    echo '<th>Device SN</th>';
    echo '</tr>';

    while ($row = $stmt->fetch()) {
        echo '<tr>';
        echo '<td>' . $row['id'] . '</td>';
        echo '<td>' . $row['user_id'] . '</td>';
        echo '<td>' . $row['log_date'] . '</td>';
        echo '<td>' . $row['log_time'] . '</td>';
        echo '<td>' . $row['log_status'] . '</td>';
        echo '<td>' . $row['device_sn'] . '</td>';
        echo '</tr>';
    }

    echo '</table>';

} catch (PDOException $e) {
    die("<p style='color: red;'>Connection failed: " . $e->getMessage() . '</p>');
} finally {
    // Close the database connection when done
    $pdo = null;
}

?>

</body>
</html>
