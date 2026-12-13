<?php
require 'config.php';
require_student();
$stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$_SESSION['student_id']]);
$s = $stmt->fetch();
if (!$s) { $_SESSION = []; session_destroy(); header('Location: student_login.php'); exit; }

$stmt = $pdo->prepare('SELECT * FROM results WHERE student_id = ? ORDER BY semester, course_name');
$stmt->execute([$s['id']]);
$rows = $stmt->fetchAll();
$bySem = [];
foreach ($rows as $r) $bySem[$r['semester']][] = $r;

$title = 'My Profile';
include 'header.php';
?>
<div class="container py-4" style="max-width:760px;">
  <div class="card shadow-sm mb-4"><div class="card-body p-4">
    <h4 class="mb-3">Welcome, <?= e($s['full_name']) ?></h4>
    <table class="table table-borderless mb-0">
      <tr><th style="width:35%">Student ID</th><td><?= e($s['student_code']) ?></td></tr>
      <tr><th>Email</th><td><?= e($s['email']) ?></td></tr>
      <tr><th>Department</th><td><?= e($s['department']) ?></td></tr>
      <tr><th>Gender</th><td><?= e($s['gender']) ?></td></tr>
    </table>
  </div></div>

  <div class="card shadow-sm"><div class="card-body p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="mb-0">My Results</h4>
      <?php if ($rows): ?><span class="badge bg-primary fs-6">Overall GPA: <?= number_format(gpa($rows), 2) ?></span><?php endif; ?>
    </div>
    <?php if (!$rows): ?><p class="text-muted mb-0">No results published yet.</p><?php endif; ?>

    <?php foreach ($bySem as $sem => $list): ?>
      <h6 class="mt-4"><?= e($sem) ?> <span class="text-muted">· GPA <?= number_format(gpa($list), 2) ?></span></h6>
      <table class="table table-bordered mb-0">
        <thead class="table-light"><tr><th>Course</th><th>Credits</th><th>Score</th><th>Grade</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($list as $x): $g = grade_letter((float)$x['score']); ?>
          <tr>
            <td><?= e($x['course_name']) ?></td>
            <td><?= (int)$x['credit_hours'] ?></td>
            <td><?= e($x['score']) ?></td>
            <td><strong><?= $g ?></strong></td>
            <td><?= $g === 'F' ? '<span class="badge bg-danger">Fail</span>' : '<span class="badge bg-success">Pass</span>' ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endforeach; ?>
  </div></div>
</div>
<?php include 'footer.php'; ?>
