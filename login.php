<?php
require 'config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $error = 'Invalid request. Refresh the page.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ?');
        $stmt->execute([trim($_POST['username'] ?? '')]);
        $a = $stmt->fetch();
        if ($a && password_verify($_POST['password'] ?? '', $a['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = $a['username'];
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Wrong username or password.';
    }
}
$title = 'Admin Login';
include 'header.php';
?>
<div class="container py-4" style="max-width:400px;">
  <div class="card shadow-sm"><div class="card-body p-4">
    <h3 class="text-center mb-4">Admin Login</h3>
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <input name="username" class="form-control mb-3" placeholder="admin" required>
      <input name="password" type="password" class="form-control mb-3" placeholder="admin1234" required>
      <button class="btn btn-dark w-100">Login</button>
    </form>
    <div class="text-center small mt-3"><a href="student_login.php">Student login</a></div>
  </div></div>
</div>
<?php include 'footer.php'; ?>

