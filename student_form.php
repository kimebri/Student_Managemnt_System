<?php
require 'config.php';
require_admin();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$old = ['full_name' => '', 'email' => '', 'department' => '', 'gender' => '', 'student_code' => ''];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
    $stmt->execute([$id]);
    $old = $stmt->fetch();
    if (!$old) { header('Location: dashboard.php'); exit; }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $errors[] = 'Invalid request. Refresh the page.';
    } else {
        foreach (['full_name', 'email', 'department', 'gender'] as $k) $old[$k] = trim($_POST[$k] ?? '');
        $pw = $_POST['password'] ?? '';

        if (strlen($old['full_name']) < 3) $errors[] = 'Full name must be at least 3 characters.';
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
        if (!in_array($old['department'], $departments, true)) $errors[] = 'Choose a department.';
        if (!in_array($old['gender'], ['Male', 'Female'], true)) $errors[] = 'Choose a gender.';
        if (!$id || $pw !== '') $errors = array_merge($errors, password_errors($pw));

        if (!$errors) {
            try {
                if ($id) {
                    $pdo->prepare('UPDATE students SET full_name=?, email=?, department=?, gender=? WHERE id=?')
                        ->execute([$old['full_name'], $old['email'], $old['department'], $old['gender'], $id]);
                    if ($pw !== '') {
                        $pdo->prepare('UPDATE students SET password=? WHERE id=?')
                            ->execute([password_hash($pw, PASSWORD_DEFAULT), $id]);
                    }
                    flash('Student updated.');
                } else {
                    $pdo->prepare('INSERT INTO students (full_name, email, password, department, gender) VALUES (?,?,?,?,?)')
                        ->execute([$old['full_name'], $old['email'], password_hash($pw, PASSWORD_DEFAULT), $old['department'], $old['gender']]);
                    $code = make_student_code($pdo, (int)$pdo->lastInsertId());
                    flash("Student added. ID: $code");
                }
                header('Location: dashboard.php');
                exit;
            } catch (PDOException $ex) {
                $errors[] = $ex->getCode() === '23000' ? 'This email is already used.' : 'Database error.';
            }
        }
    }
}
$title = $id ? 'Edit Student' : 'Add Student';
include 'header.php';
?>
<div class="container py-4" style="max-width:520px;">
  <div class="card shadow-sm"><div class="card-body p-4">
    <h3 class="mb-1"><?= e($title) ?></h3>
    <?php if ($id): ?><p class="text-muted">ID: <?= e($old['student_code']) ?> (cannot be changed)</p><?php endif; ?>
    <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>

    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $id ?>">
      <div class="mb-3"><label class="form-label">Full name</label>
        <input name="full_name" class="form-control" required value="<?= e($old['full_name']) ?>"></div>
      <div class="mb-3"><label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required value="<?= e($old['email']) ?>"></div>
      <div class="mb-3"><label class="form-label"><?= $id ? 'Reset password (leave empty to keep)' : 'Password' ?></label>
        <input type="text" name="password" class="form-control" <?= $id ? '' : 'required' ?>></div>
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
      <button class="btn btn-success">Save</button>
      <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div></div>
</div>
<?php include 'footer.php'; ?>
