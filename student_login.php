<?php
require 'config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $error = 'Invalid request. Refresh the page.';
    } else {
        $login = trim($_POST['login'] ?? '');
        $stmt = $pdo->prepare('SELECT id, password FROM students WHERE student_code = ? OR email = ? LIMIT 1');
        $stmt->execute([strtoupper($login), $login]);
        $st = $stmt->fetch();

        if ($st && password_verify($_POST['password'] ?? '', $st['password'])) {
            session_regenerate_id(true);
            $_SESSION['student_id'] = (int)$st['id'];
            header('Location: student_dashboard.php');
            exit;
        }
        $error = 'Incorrect login details.';
    }
}
$title = 'Student Login';
include 'header.php';
?>
<div class="container py-4" style="max-width:400px;">
  <div class="card shadow-sm"><div class="card-body p-4">
    <h3 class="text-center mb-4">Student Login</h3>
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <input name="login" class="form-control mb-3" placeholder="Student ID or Email" required>
      <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
      <div class="text-end small mb-3 mt-n2"><a href="forgot_password.php">Forgot password?</a></div>
      <button class="btn btn-primary w-100">Login</button>
    </form>
    <hr>
    <div class="text-center small">
      <p class="mb-2">New student?</p>
      <a href="register.php" class="btn btn-outline-success w-100 mb-2">Create an account (Register)</a>
      <a href="login.php">Admin login</a>
    </div>
  </div></div>
</div>
<?php include 'footer.php'; ?>
