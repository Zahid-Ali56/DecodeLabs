<?php
// Include database connection file
require 'db.php';

// Variable to store feedback/status messages
$message = "";

// 1. CREATE OPERATION: Add a new student using parameterized queries to prevent SQL injection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);

    // Ensure all required fields are filled out
    if (!empty($name) && !empty($email) && !empty($course)) {
        // Secure Prepared Statement (Shielding against SQL Injection Attacks)
        $stmt = $pdo->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
        try {
            $stmt->execute([$name, $email, $course]);
            $message = "Student successfully added!";
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}

// 2. DELETE OPERATION: Remove a student record safely
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$delete_id]);
    
    // Redirect back to index page to clear URL parameters
    header("Location: index.php");
    exit();
}

// 3. READ OPERATION: Fetch all existing student records sorted by latest ID
$stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD System - DecodeLabs Project 3</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f7f6; padding: 20px; margin: 0; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { color: #333; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { background-color: #28a745; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #218838; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #007bff; color: white; }
        .btn-edit { background: #ffc107; color: #333; padding: 6px 10px; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .btn-delete { background: #dc3545; color: white; padding: 6px 10px; text-decoration: none; border-radius: 4px; font-size: 14px; margin-left: 5px; }
        .alert { background: #e2e3e5; color: #383d41; padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        
        /* Mobile Responsive Table Adjustments */
        @media(max-width: 600px) {
            table, thead, tbody, th, td, tr { display: block; }
            th { display: none; }
            td { position: relative; padding-left: 50%; text-align: right; border-bottom: 1px solid #eee; }
            td::before { position: absolute; left: 10px; width: 45%; padding-right: 10px; white-space: nowrap; text-align: left; font-weight: bold; }
            td:nth-of-type(1)::before { content: "ID"; }
            td:nth-of-type(2)::before { content: "Name"; }
            td:nth-of-type(3)::before { content: "Email"; }
            td:nth-of-type(4)::before { content: "Course"; }
            td:nth-of-type(5)::before { content: "Actions"; }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Student Management System (CRUD)</h2>

    <!-- Display Feedback Message -->
    <?php if(!empty($message)): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Add Student Form -->
    <form action="index.php" method="POST">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Course</label>
            <input type="text" name="course" required>
        </div>
        <button type="submit" name="add_student">Add Student</button>
    </form>

    <hr style="margin-top: 30px;">

    <!-- Display Student Data Records Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
            <tr>
                <!-- Sanitize output using htmlspecialchars to protect against XSS Attacks -->
                <td><?= htmlspecialchars($student['id']) ?></td>
                <td><?= htmlspecialchars($student['name']) ?></td>
                <td><?= htmlspecialchars($student['email']) ?></td>
                <td><?= htmlspecialchars($student['course']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $student['id'] ?>" class="btn-edit">Edit</a>
                    <a href="index.php?delete_id=<?= $student['id'] ?>" class="btn-delete" onclick="return confirm('Delete record?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>