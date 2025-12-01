<?php
// add_admin.php
require_once "connect.php";
require_once "functions.php";
require_login('admin');
if (empty($_SESSION['is_super'])) { header('Location: admin_dashboard.php'); exit; }

// Debugging output to confirm the page is loaded
error_log("add_admin.php loaded");

$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admins (name,email,password,is_super) VALUES (:n,:e,:p,0)");
    $stmt->execute([':n'=>$name,':e'=>$email,':p'=>$hash]);
    $msg = "Admin added.";
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM admins WHERE id = :id AND is_super = 0");
    $stmt->execute([':id' => $id]);
    $msg = "Admin deleted.";
}

$admins = $conn->query("SELECT * FROM admins WHERE is_super = 0")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><title>Manage Admins</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="topbar"><a href="admin_dashboard.php">Back</a></div>
<div class="card">
<h3>Manage Admins</h3>
<?php if($msg) echo "<p class='success'>".esc($msg)."</p>"; ?>
<form method="post">
<label>Name</label><br><input type="text" name="name" required><br><br>
<label>Email</label><br><input type="email" name="email" required><br><br>
<label>Password</label><br><input type="password" name="password" required><br><br>
<button type="submit">Add Admin</button>
</form>
</div>

<div class="card">
<h3>Existing Admins</h3>
<table>
    <tr><th>Name</th><th>Email</th><th>Action</th></tr>
    <?php foreach ($admins as $admin): ?>
    <tr>
        <td><?php echo esc($admin['name']); ?></td>
        <td><?php echo esc($admin['email']); ?></td>
        <td><a href="add_admin.php?delete=<?php echo $admin['id']; ?>" onclick="return confirm('Are you sure you want to delete this admin?');">Delete</a></td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
</body>
</html>
