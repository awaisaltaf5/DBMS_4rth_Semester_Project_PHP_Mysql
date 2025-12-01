<?php
// visitors.php
require_once "connect.php";
require_once "functions.php";
require_login('admin');

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_visitor'])) {
    $name=$_POST['name']; $cnic=$_POST['cnic']; $student_id=$_POST['student_id'] ?: null;
    $conn->prepare("INSERT INTO visitors (name,cnic,student_id) VALUES (:n,:c,:s)")->execute([':n'=>$name,':c'=>$cnic,':s'=>$student_id]);
    header('Location: visitors.php'); exit;
}
if (isset($_GET['exit'])) {
    $id = $_GET['exit'];
    $conn->prepare("UPDATE visitors SET exit_time=NOW() WHERE id=:id")->execute([':id'=>$id]);
    header('Location: visitors.php'); exit;
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete']; $conn->prepare("DELETE FROM visitors WHERE id=:id")->execute([':id'=>$id]);
    header('Location: visitors.php'); exit;
}

$search = $_GET['search'] ?? '';
$students = $conn->prepare("SELECT id, roll_no FROM students WHERE roll_no LIKE :search OR id LIKE :search ORDER BY roll_no ASC");
$students->execute([':search' => "%$search%"]);
$students = $students->fetchAll(PDO::FETCH_ASSOC);
$visitors = $conn->prepare("SELECT v.*, s.roll_no FROM visitors v LEFT JOIN students s ON v.student_id=s.id WHERE s.roll_no LIKE :search OR v.name LIKE :search ORDER BY v.entry_time DESC");
$visitors->execute([':search' => "%$search%"]);
$visitors = $visitors->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Visitors</title>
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
    <a href="admin_dashboard.php">Back</a>
</div>
<div class="card">
    <h3>Visitors</h3>
    <form method="get" action="visitors.php">
        <label>Search Student</label><br>
        <input type="text" name="search" placeholder="Search by roll number or ID" value="<?php echo esc($search); ?>">
        <button type="submit">Search</button>
    </form>
    <hr>
    <form method="post">
        <label>Name</label><br>
        <input name="name" required><br>
        <label>CNIC</label><br>
        <input name="cnic"><br>
        <label>Visiting Student</label><br>
        <select name="student_id">
            <option value="">-- none --</option>
            <?php foreach($students as $s): ?>
                <option value="<?php echo $s['id']; ?>" <?php echo ($search && $s['roll_no'] === $search) ? 'selected' : ''; ?>>
                    <?php echo esc($s['roll_no']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button name="add_visitor" type="submit">Add Visitor</button>
    </form>
    <hr>
    <table>
        <tr><th>Name</th><th>CNIC</th><th>Student</th><th>Entry</th><th>Exit</th><th>Action</th></tr>
        <?php foreach($visitors as $v): ?>
        <tr>
            <td><?php echo esc($v['name']); ?></td>
            <td><?php echo esc($v['cnic']); ?></td>
            <td><?php echo esc($v['roll_no']); ?></td>
            <td><?php echo esc($v['entry_time']); ?></td>
            <td><?php echo esc($v['exit_time'] ?? '-'); ?></td>
            <td>
                <div class="action-buttons">
                    <?php if(empty($v['exit_time'])): ?>
                        <a href="visitors.php?exit=<?php echo $v['id']; ?>">Mark Exit</a>
                    <?php endif; ?>
                    <a href="visitors.php?delete=<?php echo $v['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
