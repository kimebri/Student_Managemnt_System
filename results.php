<?php
require 'config.php';
require_admin();

$sid = (int)($_GET['student_id'] ?? $_POST['student_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$sid]);
$student = $stmt->fetch();
if (!$student) { header('Location: dashboard.php'); exit; }

$errors = [];
$r = ['course_name' => '', 'semester' => '', 'credit_hours' => 3, 'score' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $errors[] = 'Invalid request. Refresh the page.';
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM results WHERE id = ? AND student_id = ?')->execute([(int)$_POST['id'], $sid]);
        flash('Result deleted.');
        header("Location: results.php?student_id=$sid"); exit;
    } else {
        $r = [
            'course_name'  => trim($_POST['course_name'] ?? ''),
            'semester'     => $_POST['semester'] ?? '',
            'credit_hours' => (int)($_POST['credit_hours'] ?? 0),
            'score'        => $_POST['score'] ?? '',
        ];
        if (strlen($r['course_name']) < 2) $errors[] = 'Enter the course name.';
        if (!in_array($r['semester'], $semesters, true)) $errors[] = 'Choose a semester.';
        if ($r['credit_hours'] < 1 || $r['credit_hours'] > 6) $errors[] = 'Credit hours must be 1 to 6.';
        if (!is_numeric($r['score']) || $r['score'] < 0 || $r['score'] > 100) $errors[] = 'Score must be 0 to 100.';

        if (!$errors) {
            $pdo->prepare('INSERT INTO results (student_id, course_name, semester, credit_hours, score) VALUES (?,?,?,?,?)')
                ->execute([$sid, $r['course_name'], $r['semester'], $r['credit_hours'], $r['score']]);
            flash('Result added.');
            header("Location: results.php?student_id=$sid"); exit;
        }
    }
}

$stmt = $pdo->prepare('SELECT * FROM results WHERE student_id = ? ORDER BY semester, course_name');
$stmt->execute([$sid]);
$rows = $stmt->fetchAll();
$msg = flash();
$title = 'Results';
include 'header.php';
?>
<div class="container py-4">
  <a href="dashboard.php" class="btn btn-sm btn-secondary mb-3">&larr; Back to dashboard</a>
  <h4><?= e($student['full_name']) ?> <small class="text-muted">(<?= e($student['student_code']) ?>)</small></h4>
  <p class="text-muted"><?= e($student['department']) ?> · Overall GPA: <strong><?= number_format(gpa($rows), 2) ?></strong></p>

  <?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
  <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card shadow-sm"><div class="card-body">
        <h5 class="mb-3">Add result</h5>
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="student_id" value="<?= $sid ?>">
          <div class="mb-3"><label class="form-label">Course name</label>
            <input name="course_name" class="form-control" required value="<?= e($r['course_name']) ?>"></div>
          <div class="mb-3"><label class="form-label">Semester</label>
            <select name="semester" class="form-select" required>
              <option value="">-- Select --</option>
              <?php foreach ($semesters as $sem): ?>
                <option <?= $r['semester'] === $sem ? 'selected' : '' ?>><?= e($sem) ?></option>
              <?php endforeach; ?>
            </select></div>
          <div class="row">
            <div class="col-6 mb-3"><label class="form-label">Credits</label>
              <input type="number" name="credit_hours" min="1" max="6" class="form-control" required value="<?= e($r['credit_hours']) ?>"></div>
            <div class="col-6 mb-3"><label class="form-label">Score</label>
              <input type="number" name="score" min="0" max="100" step="0.01" class="form-control" required value="<?= e($r['score']) ?>"></div>
          </div>
          <button class="btn btn-success w-100">Save result</button>
        </form>
      </div></div>
    </div>

    <div class="col-lg-8">
      <div class="table-responsive">
        <table class="table table-striped table-bordered bg-white align-middle">
          <thead class="table-dark"><tr><th>Semester</th><th>Course</th><th>Credits</th><th>Score</th><th>Grade</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($rows as $x): $g = grade_letter((float)$x['score']); ?>
            <tr>
              <td><?= e($x['semester']) ?></td>
              <td><?= e($x['course_name']) ?></td>
              <td><?= (int)$x['credit_hours'] ?></td>
              <td><?= e($x['score']) ?></td>
              <td><span class="badge <?= $g === 'F' ? 'bg-danger' : 'bg-success' ?>"><?= $g ?></span></td>
              <td>
                <form method="post" onsubmit="return confirm('Delete this result?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$x['id'] ?>">
                  <input type="hidden" name="student_id" value="<?= $sid ?>">
                  <button class="btn btn-sm btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-muted">No results yet.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
