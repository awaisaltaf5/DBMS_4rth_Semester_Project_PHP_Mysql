<?php
// index.php (login)
require_once "connect.php";
require_once "functions.php";

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailOrRoll = trim($_POST['email_or_roll'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'admin';

    if ($role === 'admin') {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $emailOrRoll]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'admin';
            $_SESSION['is_super'] = (bool)$user['is_super'];
            $_SESSION['name'] = $user['name'];
            header('Location: admin_dashboard.php'); exit;
        } else $err = "Invalid admin credentials.";
    } elseif ($role === 'super_admin') {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = :email AND is_super = 1 LIMIT 1");
        $stmt->execute([':email' => $emailOrRoll]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'super_admin';
            $_SESSION['is_super'] = true;
            $_SESSION['name'] = $user['name'];
            header('Location: admin_dashboard.php'); exit;
        } else $err = "Invalid super admin credentials.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM students WHERE roll_no = :roll LIMIT 1");
        $stmt->execute([':roll' => $emailOrRoll]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && !empty($user['password']) && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'student';
            $_SESSION['name'] = $user['name'];
            header('Location: student_dashboard.php'); exit;
        } else $err = "Invalid student credentials.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hostel Management - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }
        .error {
            color: #e74c3c;
            margin-bottom: 1rem;
        }
        label {
            display: block;
            margin: 0.5rem 0 0.25rem;
            color: #555;
            text-align: left;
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
            background: #74ebd5;
            border: none;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #67d8c4;
        }
    </style>
</head>
<body>
<div class="card">
    <h2>Welcome to Hostel Management</h2>
    <?php if ($err) echo "<p class='error'>".esc($err)."</p>"; ?>
    <form method="post" action="">
        <label for="role">Role</label>
        <select name="role" id="role">
            <option value="admin">Admin</option>
            <option value="student">Student</option>
            <option value="super_admin">Super Admin</option>
        </select>

        <label for="email_or_roll">Admin Email / Student Roll No</label>
        <input type="text" name="email_or_roll" id="email_or_roll" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
