<?php
require 'config.php';
require_admin();

$search = strtoupper(trim($_GET['id'] ?? ''));
if ($search !== '') {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE student_code = ?');
    $stmt->execute([$search]);
} else {
    $stmt = $pdo->query('SELECT * FROM students ORDER BY id DESC');
}
$students = $stmt->fetchAll();
$total = $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$msg = flash();

$title = 'Admin Dashboard';
include 'header.php';
?>
<div class="container py-4">
  <?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>

  <div class="card text-center shadow-sm mb-4" style="max-width:260px;"><div class="card-body">
    <h6 class="text-muted">Total Students</h6><h2><?= (int)$total ?></h2>
  </div></div>

  <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="get" class="d-flex gap-2">
      <input name="id" class="form-control" style="min-width:280px;" placeholder="Search by ID e.g. STU-2026-0001" value="<?= e($search) ?>">
      <button class="btn btn-primary">Search</button>
      <?php if ($search !== ''): ?><a href="dashboard.php" class="btn btn-secondary">Clear</a><?php endif; ?>
    </form>
    <a href="student_form.php" class="btn btn-success">+ Add Student</a>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-bordered bg-white align-middle">
      <thead class="table-dark"><tr><th>Student ID</th><th>Name</th><th>Email</th><th>Department</th><th>Gender</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($students as $s): ?>
        <tr>
          <td><?= e($s['student_code']) ?></td>
          <td><?= e($s['full_name']) ?></td>
          <td><?= e($s['email']) ?></td>
          <td><?= e($s['department']) ?></td>
          <td><?= e($s['gender']) ?></td>
          <td class="text-nowrap">
            <a href="results.php?student_id=<?= (int)$s['id'] ?>" class="btn btn-sm btn-info">Results</a>
            <a href="student_form.php?id=<?= (int)$s['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
            <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Delete this student?');">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
              <button class="btn btn-sm btn-danger">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$students): ?><tr><td colspan="6" class="text-center text-muted">No student found.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include 'footer.php'; ?>
