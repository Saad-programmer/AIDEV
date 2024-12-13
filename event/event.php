<?php
include("connect.php");

$query = "SELECT * FROM events";
$result = mysqli_query($sqli, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events List</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
        }
        body {
            background-color: #121212;
            color: #f5f5f5;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .navbar {
            width: 100%;
            display: flex;
            align-items: center;
            padding: 10px 20px;
            background: #333;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }
        .navbar h1 {
            font-size: 24px;
            margin: 0;
            color: #ffa726;
        }
        .navbar a {
            margin-left: auto;
            color: #fff;
            text-decoration: none;
            padding: 8px 12px;
            font-size: 16px;
        }
        .navbar a:hover {
            background-color: #575757;
            border-radius: 4px;
        }
        .container {
            width: 100%;
            max-width: 900px;
            padding: 100px 20px 20px; /* Offset for fixed navbar */
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        h1 {
            text-align: center;
            font-size: 2.5em;
            margin-bottom: 20px;
            color: #ffa726;
        }
        .table-container {
            width: 100%;
            background-color: #1e1e1e;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 16px;
            text-align: left;
        }
        th {
            background-color: #ffa726;
            color: #121212;
            font-weight: bold;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #2c2c2c;
        }
        tr:hover {
            background-color: #333333;
        }
        .actions a {
            display: inline-block;
            padding: 8px 12px;
            margin: 4px;
            color: #fff;
            text-decoration: none;
            background-color: #d32f2f;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .actions a:hover {
            background-color: #b71c1c;
        }
        /* Responsive Design */
        @media (max-width: 768px) {
            h1 {
                font-size: 1.8em;
            }
            th, td {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Edit Events</h1>
        <a href="../dashboard.php">Home</a>
        <a href="from.php">Create Events</a>
        <a href="\PLAT\404\404.php">Contact</a>
    </div>
    <div class="container">
        <h1>Available Events</h1>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Instructor</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['event_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['event_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['event_time']); ?></td>
                            <td><?php echo htmlspecialchars($row['instructor']); ?></td>
                            <td class="actions">
                                <a href="delete_event.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this event?');">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
