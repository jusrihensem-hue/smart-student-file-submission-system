<?php
session_start();
require '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['role'] === 'Admin') {
    $id = $_POST['id'];
    $new_name = $_POST['original_name'];

    // Update using PDO 
    $stmt = $pdo->prepare("UPDATE files SET original_name = ? WHERE id = ?");

    if ($stmt->execute([$new_name, $id])) {
        header("Location: admin_dashboard.php?success=Updated");
    } else {
        header("Location: admin_dashboard.php?error=Failed");
    }
    exit();
}
