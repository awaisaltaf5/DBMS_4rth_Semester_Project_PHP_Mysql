<?php
// add_student.php
require_once "connect.php";
require_once "functions.php";
require_login('admin');

$rooms = $conn->query("SELECT * FROM rooms")->fetchAll(PDO::FETCH_ASSOC);
$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['name']);
    $roll=trim($_POST['roll_no']);
    $dept=trim($_POST['department']);
    $phone=trim($_POST['phone']);
    $cnic=trim($_POST['cnic']);
    $address=trim($_POST['address']);
    $room_id = $_POST['room_id'] ?: null;
    $admission = $_POST['admission'];
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO students (name,roll_no,department,phone,cnic,address,room_id,admission_date,email,password) VALUES (:n,:r,:d,:ph,:c,:a,:room,:ad,:e,:p)");
    $stmt->execute([':n'=>$name,':r'=>$roll,':d'=>$dept,':ph'=>$phone,':c'=>$cnic,':a'=>$address,':room'=>$room_id,':ad'=>$admission,':e'=>$email,':p'=>$password]);
    // decrease available bed if room assigned
    if ($room_id) {
        $up = $conn->prepare("UPDATE rooms SET available_beds = GREATEST(0, available_beds-1), status = CASE WHEN available_beds-1 <=0 THEN 'Full' ELSE 'Available' END WHERE id=:id");
        $up->execute([':id'=>$room_id]);
    }
    $msg = "Student added.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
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
            padding: 2rem;
            margin: 2rem auto;
            width: 90%;
            max-width: 600px;
        }
        h3 {
            margin-bottom: 1.5rem;
            color: #333;
        }
        .success {
            color: #4CAF50;
            margin-bottom: 1rem;
        }
        label {
            display: block;
            margin: 0.5rem 0 0.25rem;
            color: #555;
        }
        input, select, button {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        button {
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
<div class="topbar">
    <a href="students.php">Back</a>
</div>
<div class="card">
    <h3>Add Student</h3>
    <?php if($msg) echo "<p class='success'>".esc($msg)."</p>"; ?>
    <form method="post">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" required>

        <label for="roll_no">Roll No</label>
        <input type="text" name="roll_no" id="roll_no" required>

        <label for="department">Department</label>
        <input type="text" name="department" id="department">

        <label for="phone">Phone</label>
        <input type="text" name="phone" id="phone">

        <label for="cnic">CNIC</label>
        <input type="text" name="cnic" id="cnic">

        <label for="address">Address</label>
        <input type="text" name="address" id="address">

        <label for="room_id">Room</label>
        <select name="room_id" id="room_id">
            <option value="">-- No room --</option>
            <?php foreach($rooms as $r): ?>
                <option value="<?php echo $r['id']; ?>">
                    <?php echo esc($r['room_number']) . " (".$r['available_beds']." free)"; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="admission">Admission Date</label>
        <input type="date" name="admission" id="admission">

        <label for="email">Email</label>
        <input type="email" name="email" id="email">

        <label for="password">Initial Password</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Add</button>
    </form>
</div>
</body>
</html>
