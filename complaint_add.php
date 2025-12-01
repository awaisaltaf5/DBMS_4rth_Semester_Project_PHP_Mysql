<?php
// complaint_add.php
require_once "connect.php";
require_once "functions.php";
require_login('student');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'];
    $desc = $_POST['description'];
    $conn->prepare("INSERT INTO complaints (student_id,type,description) VALUES (:sid,:t,:d)")->execute([':sid' => $_SESSION['user_id'], ':t' => $type, ':d' => $desc]);
    // Redirect to student dashboard after successful submission
    header('Location: student_dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Submit Complaint</title>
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
            padding: 2rem;
            width: 100%;
            max-width: 500px;
            text-align: center;
        }
        h3 {
            margin-bottom: 1.5rem;
            color: #333;
        }
        label {
            display: block;
            margin: 0.5rem 0 0.25rem;
            color: #555;
            text-align: left;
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
            width: 100%;
            padding: 0.75rem;
            background: #4CAF50;
            border: none;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            border-radius: 5px;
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
    <h3>Submit Complaint</h3>
    <form method="post">
        <label for="type">Type</label>
        <select name="type" id="type" required>
            <option value="Electricity">Electricity</option>
            <option value="Water">Water</option>
            <option value="Internet">Internet</option>
            <option value="Other">Other</option>
        </select>

        <label for="description">Description</label>
        <textarea name="description" id="description" rows="4" required></textarea>

        <button type="submit">Submit Complaint</button>
    </form>
    <br>
    <a href="student_dashboard.php" class="back-link">Back to Dashboard</a>
</div>
</body>
</html>
