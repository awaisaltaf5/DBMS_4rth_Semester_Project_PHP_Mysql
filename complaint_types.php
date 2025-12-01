<?php
// complaint_types.php
require_once "connect.php";
require_once "functions.php";
require_login('student');

$type = $_GET['type'] ?? '';
$msg = '';

if ($type === 'maintenance') {
    $subtypes = ['Electricity', 'Water', 'Internet'];
} elseif ($type === 'roommate') {
    $subtypes = ['Cleanliness', 'Noise', 'Behavior'];
} elseif ($type === 'other') {
    $subtypes = ['Food', 'Security', 'Other'];
} else {
    header('Location: student_dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subtype = $_POST['subtype'];
    $desc = $_POST['description'];
    $conn->prepare("INSERT INTO complaints (student_id,type,description) VALUES (:sid,:t,:d)")->execute([':sid' => $_SESSION['user_id'], ':t' => $subtype, ':d' => $desc]);
    $msg = 'Complaint submitted successfully.';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Complaint Subtypes</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            width: 90%;
            max-width: 600px;
        }
        h4 {
            margin-bottom: 1rem;
            color: #333;
        }
        .success {
            color: #27ae60;
            margin-bottom: 1rem;
            font-weight: bold;
        }
        label {
            display: block;
            margin: 0.5rem 0 0.25rem;
            color: #555;
        }
        select, textarea {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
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
        .back-link {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.5rem 1rem;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .back-link:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
<div class="card">
    <h4>Select Subtype for <?php echo ucfirst(esc($type)); ?> Complaint</h4>
    <?php if ($msg): ?>
        <p class="success"><?php echo esc($msg); ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="type" value="<?php echo esc($type); ?>">
        <label for="subtype">Subtype:</label>
        <select name="subtype" id="subtype" required>
            <?php foreach ($subtypes as $subtype): ?>
                <option value="<?php echo esc($subtype); ?>"><?php echo esc($subtype); ?></option>
            <?php endforeach; ?>
        </select>

        <label for="description">Description:</label>
        <textarea name="description" id="description" rows="4" required></textarea>

        <button type="submit">Submit Complaint</button>
    </form>
    <br>
    <a href="student_dashboard.php" class="back-link">Back to Dashboard</a>
</div>
</body>
</html>
