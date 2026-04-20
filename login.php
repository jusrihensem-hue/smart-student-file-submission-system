<?php
require 'includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Verify password [cite: 52, 139]
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        // Role-based redirect [cite: 136]
        if ($user['role'] == 'Admin') {
            header("Location: admin/admin_dashboard.php");
        } else {
            header("Location: student/student_dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}


include 'includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-4 card p-4 shadow-sm border-0">
        <h3 class="text-center mb-4">Login</h3>
        <?php if (isset($error)): ?> <div class="alert alert-danger"><?= $error ?></div> <?php endif; ?>
        <form method="POST">
            <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>