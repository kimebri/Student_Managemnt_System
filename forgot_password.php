<?php
require 'config.php';

$errors = []; $success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $errors[] = 'Invalid request. Refresh the page.';
    } else {
        $code  = strtoupper(trim($_POST['student_code'] ?? ''));
        $email = trim($_POST['email'] ?? '');
        $pw    = $_POST['password'] ?? '';

        $errors = password_errors($pw);
        if ($pw !== ($_POST['confirm_password'] ?? '')) $errors[] = 'Passwords do not match.';

        if (!$errors) {
            $stmt = $pdo->prepare('SELECT id FROM students WHERE student_code = ? AND email = ?');
            $stmt->execute([$code, $email]);
            $st = $stmt->fetch();

            if ($st) {
                $pdo->prepare('UPDATE students SET password = ? WHERE id = ?')
                    ->execute([password_hash($pw, PASSWORD_DEFAULT), $st['id']]);
                $success = true;
            } else {
                $errors[] = 'Student ID and email do not match any account.';
            }
        }
    }
}
$title = 'Forgot Password';
include 'header.php';
?>
<div class="container py-4" style="max-width:440px;">
  <div class="card shadow-sm"><div class="card-body p-4">
    <h3 class="text-center mb-3">Reset Password</h3>

    <?php if ($success): ?>
      <div class="alert alert-success">Password changed successfully.</div>
      <a href="student_login.php" class="btn btn-primary w-100">Go to Student Login</a>
    <?php else: ?>
      <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>

      <form method="post" autocomplete="off">
        <?= csrf_field() ?>
        <input name="student_code" class="form-control mb-3" placeholder="Student ID (STU-2026-0001)" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="Your registered email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="New password" minlength="8" required>
        <input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm new password" required>
        <button class="btn btn-primary w-100">Change Password</button>
      </form>
      <div class="text-center small mt-3"><a href="student_login.php">Back to login</a></div>
    <?php endif; ?>
  </div></div>
</div>
<?php include 'footer.php'; ?>