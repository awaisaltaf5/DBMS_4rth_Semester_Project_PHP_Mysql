<?php
// rooms.php
require_once "connect.php";
require_once "functions.php";
require_login('admin');

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_room'])) {
    $rn = $_POST['room_number']; $floor = intval($_POST['floor_no']); $beds = intval($_POST['total_beds']);
    $conn->prepare("INSERT INTO rooms (room_number,floor_no,total_beds,available_beds) VALUES (:rn,:fl,:tb,:ab)")->execute([':rn'=>$rn,':fl'=>$floor,':tb'=>$beds,':ab'=>$beds]);
    header('Location: rooms.php'); exit;
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->prepare("DELETE FROM rooms WHERE id=:id")->execute([':id'=>$id]);
    header('Location: rooms.php'); exit;
}

$rooms = $conn->query("SELECT * FROM rooms ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Rooms</title>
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
        input {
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
    <h3>Manage Rooms</h3>
    <form method="post">
        <label for="room_number">Room No</label>
        <input name="room_number" id="room_number" required>

        <label for="floor_no">Floor No</label>
        <input name="floor_no" id="floor_no" type="number" value="1">

        <label for="total_beds">Total Beds</label>
        <input name="total_beds" id="total_beds" type="number" value="1" min="1">

        <button name="add_room" type="submit">Add Room</button>
    </form>
    <table>
        <tr><th>ID</th><th>Room</th><th>Floor</th><th>Total Beds</th><th>Free Beds</th><th>Status</th><th>Action</th></tr>
        <?php foreach($rooms as $r): ?>
        <tr>
            <td><?php echo esc($r['id']); ?></td>
            <td><?php echo esc($r['room_number']); ?></td>
            <td><?php echo esc($r['floor_no']); ?></td>
            <td><?php echo esc($r['total_beds']); ?></td>
            <td><?php echo esc($r['available_beds']); ?></td>
            <td><?php echo esc($r['status'] ?? 'Available'); ?></td>
            <td><a href="rooms.php?delete=<?php echo $r['id']; ?>" onclick="return confirm('Delete room?')">Delete</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
