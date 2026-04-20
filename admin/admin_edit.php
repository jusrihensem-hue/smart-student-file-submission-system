<?php
require '../includes/db.php';

if ($_SESSION['role'] !== 'Admin') exit();

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM files WHERE id = ?");
$stmt->execute([$id]);
$file = $stmt->fetch();

include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 card p-4 shadow-sm">
        <h4>Edit Submission Details</h4>
        <form action="admin_update.php" method="POST">
            <input type="hidden" name="id" value="<?= $file['id'] ?>">
            <div class="mb-3">
                <label>File Name Record</label>
                <input type="text" name="original_name" class="form-control" value="<?= htmlspecialchars($file['original_name']) ?>" required>
            </div>
            <button type="submit" class="btn btn-warning">Update Record</button>
            <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>