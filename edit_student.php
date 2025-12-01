<?php
// edit_student.php
require_once "connect.php";
require_once "functions.php";
require_login('admin');

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: students.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM students WHERE id=:id");
$stmt->execute([':id'=>$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
$rooms = $conn->query("SELECT * FROM rooms")->fetchAll(PDO::FETCH_ASSOC);
$msg='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=$_POST['name']; $roll=$_POST['roll_no']; $dept=$_POST['department'];
    $phone=$_POST['phone']; $cnic=$_POST['cnic']; $address=$_POST['address'];
    $room_id = $_POST['room_id'] ?: null; $admission=$_POST['admission']; $email=$_POST['email'];

    // if room changed adjust available beds
    if ($student['room_id'] != $room_id) {
        if (!empty($student['room_id'])) {
            $conn->prepare("UPDATE rooms SET available_beds = available_beds+1, status='Available' WHERE id=:id")->execute([':id'=>$student['room_id']]);
        }
        if (!empty($room_id)) {
            $conn->prepare("UPDATE rooms SET available_beds = GREATEST(0, available_beds-1), status = CASE WHEN available_beds-1 <=0 THEN 'Full' ELSE 'Available' END WHERE id=:id")->execute([':id'=>$room_id]);
        }
    }
    $conn->prepare("UPDATE students SET name=:n,roll_no=:r,department=:d,phone=:ph,cnic=:c,address=:a,room_id=:room,admission_date=:ad,email=:e WHERE id=:id")->execute([':n'=>$name,':r'=>$roll,':d'=>$dept,':ph'=>$phone,':c'=>$cnic,':a'=>$address,':room'=>$room_id,':ad'=>$admission,':e'=>$email,':id'=>$id]);
    $msg="Updated.";
    // reload
    $stmt->execute([':id'=>$id]); $student = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html><html><head><title>Edit Student</title><link rel="stylesheet" href="style.css"></head><body>
<div class="topbar"><a href="students.php">Back</a></div>
<div class="card">
<h3>Edit Student</h3>
<?php if($msg) echo "<p class='success'>".esc($msg)."</p>"; ?>
<form method="post">
<label>Name</label><br><input type="text" name="name" value="<?php echo esc($student['name']); ?>" required><br><br>
<label>Roll No</label><br><input type="text" name="roll_no" value="<?php echo esc($student['roll_no']); ?>" required><br><br>
<label>Department</label><br><input type="text" name="department" value="<?php echo esc($student['department']); ?>"><br><br>
<label>Room</label><br><select name="room_id"><option value="">-- No room --</option>
<?php foreach($rooms as $r): ?>
<option value="<?php echo $r['id']; ?>" <?php if($student['room_id']==$r['id']) echo 'selected'; ?>><?php echo esc($r['room_number'])." (".$r['available_beds']." free)"; ?></option>
<?php endforeach; ?>
</select><br><br>
<label>Admission Date</label><br><input type="date" name="admission" value="<?php echo esc($student['admission_date']); ?>"><br><br>
<label>Email</label><br><input type="email" name="email" value="<?php echo esc($student['email']); ?>"><br><br>
<button type="submit">Update</button>
</form>
</div></body></html>
