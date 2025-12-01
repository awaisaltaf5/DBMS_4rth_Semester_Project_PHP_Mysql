<?php
// fees.php
require_once "connect.php";
require_once "functions.php";
require_login('admin');

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_fee'])) {
    $student_id = $_POST['student_id']; $month = $_POST['month']; $amount = $_POST['amount'];
    $conn->prepare("INSERT INTO fees (student_id,month,amount,status) VALUES (:sid,:m,:a,'Unpaid')")->execute([':sid'=>$student_id,':m'=>$month,':a'=>$amount]);
    header('Location: fees.php'); exit;
}
if (isset($_GET['mark_paid'])) {
    $id = $_GET['mark_paid'];
    $conn->prepare("UPDATE fees SET status='Paid', payment_date=CURDATE() WHERE id=:id")->execute([':id'=>$id]);
    header('Location: fees.php'); exit;
}
$search = $_GET['search'] ?? '';
$fees = $conn->prepare("SELECT f.*, s.roll_no, s.name FROM fees f LEFT JOIN students s ON f.student_id=s.id WHERE s.roll_no LIKE :search OR s.name LIKE :search ORDER BY f.created_at DESC");
$fees->execute([':search' => "%$search%"]);
$fees = $fees->fetchAll(PDO::FETCH_ASSOC);
$students = $conn->query("SELECT id,roll_no FROM students")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fees</title>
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
        form {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin: 0.5rem 0 0.25rem;
            color: #555;
        }
        input, select {
            width: calc(100% - 2rem);
            padding: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 0.9rem;
        }
        button {
            padding: 0.5rem 1rem;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #45a049;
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
    </style>
</head>
<body>
<div class="topbar">
    <a href="admin_dashboard.php">Back</a>
</div>
<div class="card">
    <h3>Fees</h3>
    <form method="get" action="fees.php">
        <input type="text" name="search" placeholder="Search by name or roll number" value="<?php echo esc($search); ?>">
        <button type="submit">Search</button>
    </form>
    <hr>
    <form method="post">
        <label for="student_id">Student</label>
        <select name="student_id" id="student_id">
            <?php foreach($students as $s): ?>
                <option value="<?php echo $s['id']; ?>"><?php echo esc($s['roll_no']); ?></option>
            <?php endforeach; ?>
        </select>

        <label for="month">Month</label>
        <input name="month" id="month" placeholder="e.g. 2025-11">

        <label for="amount">Amount</label>
        <input name="amount" id="amount" type="number" step="0.01">

        <button name="add_fee" type="submit">Add Fee</button>
    </form>
    <hr>
    <table>
        <tr><th>Student</th><th>Name</th><th>Month</th><th>Amount</th><th>Status</th><th>Action</th></tr>
        <?php foreach($fees as $f): ?>
        <tr>
            <td><?php echo esc($f['roll_no']); ?></td>
            <td><?php echo esc($f['name']); ?></td>
            <td><?php echo esc($f['month']); ?></td>
            <td><?php echo esc($f['amount']); ?></td>
            <td><?php echo esc($f['status']); ?></td>
            <td><?php if($f['status']=='Unpaid'): ?><a href="fees.php?mark_paid=<?php echo $f['id']; ?>">Mark Paid</a><?php else: ?>Paid on <?php echo esc($f['payment_date']); ?><?php endif; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
