<?php
require 'config.php';
require_admin();
include 'header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $pdo->prepare('DELETE FROM students WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
    flash('Student deleted.');
}
header('Location: dashboard.php');
exit;
<?php include 'footer.php'; ?>