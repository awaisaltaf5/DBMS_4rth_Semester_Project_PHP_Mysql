<?php
// manage_admins.php
require_once "connect.php";
require_once "functions.php";
require_login('admin');
if (empty($_SESSION['is_super'])) {
    echo "<!DOCTYPE html><html><head><title>Access Denied</title></head><body><h1>Access Denied</h1><p>Only super admins can manage admins.</p><a href='admin_dashboard.php'>Back to Dashboard</a></body></html>";
    exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admins (name, email, password, is_super) VALUES (:name, :email, :password, 0)");
    $stmt->execute([':name' => $name, ':email' => $email, ':password' => $hash]);
    $msg = "Admin added successfully.";
    // Debugging output to confirm form submission
    error_log("Add Admin form submitted");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM admins WHERE id = :id AND is_super = 0");
    $stmt->execute([':id' => $id]);
    $msg = "Admin deleted successfully.";
    // Debugging output to confirm deletion
    error_log("Delete Admin triggered for ID: " . $id);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_admin'])) {
    $id = $_POST['edit_id'];
    $name = trim($_POST['edit_name']);
    $email = trim($_POST['edit_email']);
    $password = $_POST['edit_password'];
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE admins SET name = :name, email = :email, password = :password WHERE id = :id AND is_super = 0");
    $stmt->execute([':name' => $name, ':email' => $email, ':password' => $hash, ':id' => $id]);
    $msg = "Admin updated successfully.";
    // Debugging output to confirm update
    error_log("Edit Admin form submitted for ID: " . $id);
}

$admins = $conn->query("SELECT * FROM admins WHERE is_super = 0")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Admins</title>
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
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin: 2rem auto;
            width: 90%;
            max-width: 800px;
        }
        h3 {
            margin-bottom: 1rem;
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
        input {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: calc(100% - 1rem);
            margin-bottom: 1rem;
        }
        .success {
            color: green;
            font-weight: bold;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 2rem;
            border-radius: 10px;
            width: 40%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            font-family: 'Roboto', sans-serif;
        }
        .modal-content h3 {
            color: #4CAF50;
            margin-bottom: 1rem;
        }
        .modal-content label {
            display: block;
            margin: 0.5rem 0 0.25rem;
            color: #555;
        }
        .modal-content input {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .modal-content button {
            padding: 0.5rem 1rem;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s;
        }
        .modal-content button:hover {
            background: #45a049;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 1.5rem;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="topbar">
    <h3>Manage Admins</h3>
    <a href="admin_dashboard.php" style="color: white; text-decoration: none;">Back</a>
</div>

<div class="card">
    <h3>Add Admin</h3>
    <?php if ($msg) echo "<p class='success'>" . esc($msg) . "</p>"; ?>
    <form method="post">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" name="add_admin">Add Admin</button>
    </form>
</div>

<!-- Edit Admin Modal -->
<div id="editModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close" onclick="closeEditModal()">&times;</span>
        <h3>Edit Admin</h3>
        <form method="post" id="editForm">
            <input type="hidden" id="edit_id" name="edit_id">
            <label for="edit_name">Name</label>
            <input type="text" id="edit_name" name="edit_name" required>

            <label for="edit_email">Email</label>
            <input type="email" id="edit_email" name="edit_email" required>

            <label for="edit_password">Password</label>
            <input type="password" id="edit_password" name="edit_password" required>

            <button type="submit" name="edit_admin">Update Admin</button>
        </form>
    </div>
</div>

<div class="card">
    <h3>Existing Admins</h3>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        <?php foreach ($admins as $admin): ?>
            <tr>
                <td><?php echo esc($admin['name']); ?></td>
                <td><?php echo esc($admin['email']); ?></td>
                <td>
                    <button onclick="openEditModal(<?php echo $admin['id']; ?>, '<?php echo esc($admin['name']); ?>', '<?php echo esc($admin['email']); ?>')">Edit</button>
                    <a href="manage_admins.php?delete=<?php echo $admin['id']; ?>" onclick="return confirm('Are you sure you want to delete this admin?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<script>
    function openEditModal(id, name, email) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('editModal').style.display = 'block';
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }
</script>
</body>
</html>
