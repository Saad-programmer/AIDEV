<?php
include("../assets/noSessionRedirect.php");
include("./verifyRoleRedirect.php");
include("connect.php");

$query = "SELECT * FROM events";
$result = mysqli_query($sqli, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Available Events</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    <link rel="shortcut icon" href="../images/logooo.png">
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Navbar Styles */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            background-color: #333;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            width: 40px;
            border-radius: 50%;
        }

        .logo h2 {
            font-size: 24px;
            color: #ffa726;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            display: flex;
            align-items: center;
            transition: color 0.3s;
        }

        .navbar a:hover {
            color: #ffa726;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 60px;
            left: 0;
            width: 200px;
            height: calc(100vh - 60px);
            background-color: #222;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sidebar a {
            color: #bbb;
            padding: 15px;
            text-align: center;
            text-decoration: none;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }

        .sidebar a:hover {
            background-color: #333;
            color: #ffa726;
        }

        .sidebar .material-icons-sharp {
            margin-right: 8px;
        }

        /* Main Content Area */
        main {
            margin-left: 220px;
            margin-top: 80px;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 80px);
            background-color: #f5f5f5;
        }

        .container {
            max-width: 800px;
            width: 100%;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-size: 1.8em;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #ffa726;
            color: #333;
            text-transform: uppercase;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 100px;
            }

            .navbar a {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
<header>
    <div class="logo" title="University Management System">
        <img src="../images/this.jpg" alt="Logo">
        <h2>AI<span class="danger">&</span>DEV</h2>
    </div>
    <div class="navbar">
        <a href="index.php">
            <span class="material-icons-sharp">home</span>
            <h3>Home</h3>
        </a>
        <a href="password.php">
            <span class="material-icons-sharp">password</span>
            <h3>Change Password</h3>
        </a>
        <a href="logout.php">
            <span class="material-icons-sharp">logout</span>
            <h3>Logout</h3>
        </a>
    </div>
</header>

<aside class="sidebar">
    <a href="index.php"><span class="material-icons-sharp">home</span>Home</a>
    <a href="timetable.php"><span class="material-icons-sharp">today</span>Timetable</a>
    <a href="exam.php"><span class="material-icons-sharp">grid_view</span>Exams</a>
    <a href="workspace.php"><span class="material-icons-sharp">description</span>Workspace</a>
</aside>

<main>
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
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['event_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['event_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['event_time']); ?></td>
                            <td><?php echo htmlspecialchars($row['instructor']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
