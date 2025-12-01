<?php
// student_dashboard.php
require_once "connect.php";
require_once "functions.php";
require_login('student');

$student_id = $_SESSION['user_id'];
// fetch student info
$stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id'=>$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// fees and complaints
$fees = $conn->prepare("SELECT * FROM fees WHERE student_id = :id ORDER BY created_at DESC");
$fees->execute([':id'=>$student_id]);
$fees_list = $fees->fetchAll(PDO::FETCH_ASSOC);

$complaints = $conn->prepare("SELECT * FROM complaints WHERE student_id = :id ORDER BY created_at DESC");
$complaints->execute([':id'=>$student_id]);
$complaints_list = $complaints->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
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
        .topbar a {
            color: white;
            text-decoration: none;
        }
        .topbar a:hover {
            text-decoration: underline;
        }
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin: 2rem auto;
            width: 90%;
            max-width: 1200px;
        }
        h4 {
            margin-bottom: 1rem;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 0.75rem;
            border: 1px solid #ddd;
        }
        th {
            background: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #f1f1f1;
        }
        button {
            padding: 0.5rem 1rem;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s;
        }
        button:hover {
            background: #45a049;
        }
        input, select {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: calc(100% - 1rem);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
<div class="topbar">
    <h3>Hello, <?php echo esc($_SESSION['name']); ?></h3>
    <div>
        <a href="change_password.php" style="color: white; text-decoration: none; margin-right: 1rem;">Change Password</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="card">
    <h4>Your Details</h4>
    <p><strong>Roll No:</strong> <?php echo esc($student['roll_no']); ?></p>
    <p><strong>Room:</strong> <?php echo esc($student['room_id'] ?? 'Not assigned'); ?></p>
    <p><strong>Admission:</strong> <?php echo esc($student['admission_date']); ?></p>
</div>

<div class="card">
    <h4>Your Fees</h4>
    <table>
        <tr><th>Month</th><th>Amount</th><th>Status</th><th>Payment Date</th></tr>
        <?php foreach($fees_list as $f): ?>
        <tr>
            <td><?php echo esc($f['month']); ?></td>
            <td><?php echo esc($f['amount']); ?></td>
            <td><?php echo esc($f['status']); ?></td>
            <td><?php echo esc($f['payment_date']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<div class="card">
    <h4>Your Complaints</h4>
    <table>
        <tr><th>Type</th><th>Description</th><th>Status</th><th>Date</th></tr>
        <?php foreach($complaints_list as $c): ?>
        <tr>
            <td><?php echo esc($c['type']); ?></td>
            <td><?php echo esc($c['description']); ?></td>
            <td><?php echo esc($c['status']); ?></td>
            <td><?php echo esc($c['created_at']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<div class="card">
    <h4>Add Complaint</h4>
    <form method="get" action="complaint_types.php">
        <label for="type">Type:</label>
        <select name="type" id="type" required>
            <option value="maintenance">Maintenance</option>
            <option value="roommate">Roommate Issue</option>
            <option value="other">Other</option>
        </select><br><br>

        <button type="submit">Next</button>
    </form>
</div>

</body>
</html>
