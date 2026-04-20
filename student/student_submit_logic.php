<?php
session_start();
require '../includes/db.php';

// Access Control: Ensure only Students can upload 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Student') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['assignment'])) {
    $file = $_FILES['assignment'];
    $uploadDir = '../uploads/';
    
    // Server-side Validation 
    $fileName = basename($file['name']);
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    // Requirement: PDF only and Max 2MB 
    if ($fileExt !== "pdf") {
        die("Error: Only PDF files are allowed.");
    }
    if ($fileSize > 2097152) {
        die("Error: File size must be less than 2MB.");
    }

    // Generate unique name to prevent overwriting 
    $storedName = uniqid() . "_" . time() . ".pdf";
    $filePath = $uploadDir . $storedName;

    // Move file to /uploads/ folder S
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        // Use PDO Prepared Statements for Database Storage 
        $stmt = $pdo->prepare("INSERT INTO files (user_id, original_name, stored_name, file_path, file_size) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$_SESSION['user_id'], $fileName, $storedName, $filePath, $fileSize])) {
            header("Location: student_dashboard.php?success=uploaded");
        } else {
            echo "Database error: Could not save file details.";
        }
    } else {
        echo "Upload error: Could not move file to destination.";
    }
}
?>