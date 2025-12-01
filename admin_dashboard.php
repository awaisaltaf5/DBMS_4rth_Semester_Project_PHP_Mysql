<?php
// admin_dashboard.php
require_once "connect.php";
require_once "functions.php";
require_login('admin');

// basic counts for dashboard
$totalStudents = $conn->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalRooms = $conn->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
$availableRooms = $conn->query("SELECT COUNT(*) FROM rooms WHERE available_beds>0")->fetchColumn();
$pendingComplaints = $conn->query("SELECT COUNT(*) FROM complaints WHERE status='Pending'")->fetchColumn();
$unpaidFees = $conn->query("SELECT COUNT(*) FROM fees WHERE status='Unpaid'")->fetchColumn();


?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .topbar {
            background: #4CAF50;
            color: white;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            padding: 2rem;
        }
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            text-align: center;
            font-size: 1.2rem;
            color: #333;
        }
        .card strong {
            display: block;
            font-size: 2rem;
            margin-top: 0.5rem;
            color: #4CAF50;
        }
        nav.menu {
            background: #333;
            padding: 1rem;
            display: flex;
            justify-content: center;
            gap: 1rem;
        }
        nav.menu a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            background: #4CAF50;
            border-radius: 5px;
            transition: background 0.3s;
        }
        nav.menu a:hover {
            background: #45a049;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 2rem;
            border-radius: 10px;
            width: 40%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            font-family: 'Roboto', sans-serif;
        }
        .modal-content h3 {
            color: #4CAF50;
            margin-bottom: 1rem;
        }
        .modal-content label {
            display: block;
            margin: 0.5rem 0 0.25rem;
            color: #555;
        }
        .modal-content input {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .modal-content button {
            padding: 0.5rem 1rem;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s;
        }
        .modal-content button:hover {
            background: #45a049;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 1.5rem;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="topbar">
    <h3>Welcome, <?php echo esc($_SESSION['name']); ?></h3>
    <div>
        <a href="change_password.php" style="color: white; text-decoration: none; margin-right: 1rem;">Change Password</a>
        <a href="logout.php" style="color: white; text-decoration: none;">Logout</a>
    </div>
</div>

<div class="dashboard">
    <div class="card">Total Students<br><strong><?php echo $totalStudents; ?></strong></div>
    <div class="card">Total Rooms<br><strong><?php echo $totalRooms; ?></strong></div>
    <div class="card">Rooms with Free Beds<br><strong><?php echo $availableRooms; ?></strong></div>
    <div class="card">Pending Complaints<br><strong><?php echo $pendingComplaints; ?></strong></div>
    <div class="card">Unpaid Fees Records<br><strong><?php echo $unpaidFees; ?></strong></div>
</div>

<nav class="menu">
    <a href="students.php">Manage Students</a>
    <a href="rooms.php">Manage Rooms</a>
    <a href="fees.php">Fees</a>
    <?php if (!empty($_SESSION['is_super'])): ?>
    <a href="manage_admins.php">Manage Admins</a>
    <?php endif; ?>
    <a href="complaints_admin.php">Complaints</a>
    <a href="visitors.php">Visitors</a>
</nav>



</body>
</html>
