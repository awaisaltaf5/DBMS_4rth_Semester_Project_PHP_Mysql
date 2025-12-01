<?php
// complaints_admin.php
require_once "connect.php";
require_once "functions.php";
require_login('admin');

if (isset($_GET['update']) && isset($_GET['status'])) {
    $id = $_GET['update']; $status = $_GET['status'];
    $conn->prepare("UPDATE complaints SET status=:s WHERE id=:id")->execute([':s'=>$status,':id'=>$id]);
    header('Location: complaints_admin.php'); exit;
}

$complaints = $conn->query("SELECT c.*, s.roll_no, s.name, s.room_id FROM complaints c LEFT JOIN students s ON c.student_id=s.id ORDER BY c.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Complaints</title>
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
        h3 {
            margin-bottom: 1.5rem;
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
        a {
            color: #4CAF50;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        .action-buttons a {
            padding: 0.25rem 0.5rem;
            background: #4CAF50;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.3s;
        }
        .action-buttons a:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
<div class="topbar">
    <a href="admin_dashboard.php">Back</a>
</div>
<div class="card">
    <h3>Complaints</h3>
    <table>
        <tr><th>Student</th><th>Room</th><th>Type</th><th>Description</th><th>Status</th><th>Action</th></tr>
        <?php foreach($complaints as $c): ?>
        <tr>
            <td><?php echo esc($c['name']); ?> (<?php echo esc($c['roll_no']); ?>)</td>
            <td><?php echo esc($c['room_id'] ?? 'N/A'); ?></td>
            <td><?php echo esc($c['type']); ?></td>
            <td><?php echo esc($c['description']); ?></td>
            <td><?php echo esc($c['status']); ?></td>
            <td>
                <div class="action-buttons">
                    <a href="complaints_admin.php?update=<?php echo $c['id']; ?>&status=In Process">In Process</a>
                    <a href="complaints_admin.php?update=<?php echo $c['id']; ?>&status=Resolved">Resolved</a>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
