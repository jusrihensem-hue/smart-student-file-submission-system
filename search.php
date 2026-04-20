<?php
session_start();
require 'includes/db.php';

if (!isset($_SESSION['user_id'])) exit();

$query = $_GET['q'] ?? '';
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Admins see all files, Students only see their own [cite: 41, 44]
if ($role == 'Admin') {
    $stmt = $pdo->prepare("SELECT files.*, users.name as student_name FROM files 
                           JOIN users ON files.user_id = users.id 
                           WHERE original_name LIKE ? OR users.name LIKE ?");
    $stmt->execute(["%$query%", "%$query%"]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM files WHERE user_id = ? AND original_name LIKE ?");
    $stmt->execute([$user_id, "%$query%"]);
}

$results = $stmt->fetchAll();

if ($results) {
    foreach ($results as $row) {
        echo "<tr>";
        if ($role == 'Admin') echo "<td>" . htmlspecialchars($row['student_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['original_name']) . "</td>";
        echo "<td>" . round($row['file_size'] / 1024, 2) . " KB</td>";
        echo "<td>" . $row['upload_date'] . "</td>";
        echo "<td class='text-center'>
                <a href='" . $row['file_path'] . "' class='btn btn-sm btn-success' download>Download</a>";
        if ($role == 'Admin') {
            echo " <a href='admin_delete.php?id=" . $row['id'] . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
        }
        echo "</td></tr>";
    }
} else {
    echo "<tr><td colspan='5' class='text-center'>No matching files found.</td></tr>";
}
