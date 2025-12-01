<?php
// students.php
require_once "connect.php";
require_once "functions.php";
require_login('admin');

$students = $conn->query("SELECT s.*, r.room_number FROM students s LEFT JOIN rooms r ON s.room_id = r.id ORDER BY s.id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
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
            margin: 0 0.5rem;
        }
        .topbar a:hover {
            text-decoration: underline;
        }
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 2rem;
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
        .add-button {
            padding: 0.5rem 1rem;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            width: fit-content;
        }
        .add-button:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
<div class="topbar">
    <a href="admin_dashboard.php">Back</a> | <a href="add_student.php" class="add-button">Add Student</a>
</div>
<div class="card">
    <h3>Manage Students</h3>
    <table>
        <tr><th>ID</th><th>Name</th><th>Roll</th><th>Dept</th><th>Room</th><th>Actions</th></tr>
        <?php foreach($students as $s): ?>
        <tr>
            <td><?php echo esc($s['id']); ?></td>
            <td><?php echo esc($s['name']); ?></td>
            <td><?php echo esc($s['roll_no']); ?></td>
            <td><?php echo esc($s['department']); ?></td>
            <td><?php echo esc($s['room_number'] ?? '-'); ?></td>
            <td>
                <a href="edit_student.php?id=<?php echo $s['id']; ?>">Edit</a> |
                <a href="delete_student.php?id=<?php echo $s['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
