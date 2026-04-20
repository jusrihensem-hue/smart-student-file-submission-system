<?php
session_start();
require '../includes/db.php';

if ($_SESSION['role'] !== 'Admin') exit("Unauthorized access");

if (isset($_GET['id'])) {
    $file_id = $_GET['id'];

    // 1. Get file path to delete from storage 
    $stmt = $pdo->prepare("SELECT file_path FROM files WHERE id = ?");
    $stmt->execute([$file_id]);
    $file = $stmt->fetch();

    if ($file) {
        // Remove physical file 
        if (file_exists($file['file_path'])) {
            unlink($file['file_path']);
        }

        // 2. Remove record from database 
        $deleteStmt = $pdo->prepare("DELETE FROM files WHERE id = ?");
        $deleteStmt->execute([$file_id]);
    }
}

header("Location: admin_dashboard.php?msg=Deleted");
exit();
