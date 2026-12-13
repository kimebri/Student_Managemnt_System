<?php
require 'config.php';

$errors = []; $success = '';
$old = ['full_name' => '', 'email' => '', 'department' => '', 'gender' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $errors[] = 'Invalid request. Refresh the page.';
    } else {
        foreach ($old as $k => $v) $old[$k] = trim($_POST[$k] ?? '');
        $pw = $_POST['password'] ?? '';

        if (strlen($old['full_name']) < 3) $errors[] = 'Full name must be at least 3 characters.';
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
        if (!in_array($old['department'], $departments, true)) $errors[] = 'Choose a department.';
        if (!in_array($old['gender'], ['Male', 'Female'], true)) $errors[] = 'Choose a gender.';
        $errors = array_merge($errors, password_errors($pw));
        if ($pw !== ($_POST['confirm_password'] ?? '')) $errors[] = 'Passwords do not match.';

        if (!$errors) {
            try {
                $pdo->prepare('INSERT INTO students (full_name, email, password, department, gender) VALUES (?,?,?,?,?)')
                    ->execute([$old['full_name'], $old['email'], password_hash($pw, PASSWORD_DEFAULT), $old['department'], $old['gender']]);
                $code = make_student_code($pdo, (int)$pdo->lastInsertId());
                $success = "Registration successful! Your Student ID is <strong>" . e($code) . "</strong>. Save it.";
                $old = ['full_name' => '', 'email' => '', 'department' => '', 'gender' => ''];
            } catch (PDOException $ex) {
                $errors[] = $ex->getCode() === '23000' ? 'This email is already registered.' : 'Database error.';
            }
        }
    }
}
$title = 'Register';
include 'header.php';
?>
<div class="container py-4" style="max-width:520px;">
  <div class="card shadow-sm"><div class="card-body p-4">
    <h3 class="text-center mb-2">Create Student Account</h3>
    <p class="text-center small">Already registered? <a href="student_login.php">Login here</a></p>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= $success ?></div>
      <a href="student_login.php" class="btn btn-outline-primary w-100 mb-3">Go to Student Login</a>
    <?php endif; ?>
    <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>

    <form method="post" autocomplete="off">
      <?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Full name</label>
        <input name="full_name" class="form-control" required value="<?= e($old['full_name']) ?>"></div>
      <div class="mb-3"><label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required value="<?= e($old['email']) ?>"></div>
      <div class="mb-3"><label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" minlength="8" required>
        <div class="form-text">At least 8 characters, letters and numbers.</div></div>
      <div class="mb-3"><label class="form-label">Confirm password</label>
        <input type="password" name="confirm_password" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Department</label>
        <select name="department" class="form-select" required>
          <option value="">-- Select --</option>
          <?php foreach ($departments as $d): ?>
            <option <?= $old['department'] === $d ? 'selected' : '' ?>><?= e($d) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="mb-4"><label class="form-label d-block">Gender</label>
        <?php foreach (['Male', 'Female'] as $g): ?>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="gender" value="<?= $g ?>" required <?= $old['gender'] === $g ? 'checked' : '' ?>>
            <label class="form-check-label"><?= $g ?></label>
          </div>
        <?php endforeach; ?></div>
      <button class="btn btn-primary w-100">Register</button>
    </form>
  </div></div>
</div>
<?php include 'footer.php'; ?>
