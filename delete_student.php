<?php
// delete_student.php
require_once "connect.php";
require_once "functions.php";
require_login('admin');
$id = $_GET['id'] ?? null;
if ($id) {
    // if assigned to a room, increment available_beds
    $r = $conn->prepare("SELECT room_id FROM students WHERE id=:id");
    $r->execute([':id'=>$id]); $row=$r->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['room_id']) {
        $conn->prepare("UPDATE rooms SET available_beds = available_beds+1, status='Available' WHERE id=:id")->execute([':id'=>$row['room_id']]);
    }
    $conn->prepare("DELETE FROM students WHERE id=:id")->execute([':id'=>$id]);
}
header('Location: students.php'); exit;
