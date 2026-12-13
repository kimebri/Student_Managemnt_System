<?php
$page = basename($_SERVER['SCRIPT_NAME']);
$isAuth = in_array($page, ['login.php', 'student_login.php', 'register.php', 'forgot_password.php'], true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Student System') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="<?= $isAuth ? 'auth-page' : '' ?>">
<nav class="navbar navbar-dark bg-dark px-3">
  <span class="navbar-brand"><i class="bi bi-mortarboard-fill me-2"></i>Student Management System</span>
  <?php if (!empty($_SESSION['admin']) || !empty($_SESSION['student_id'])): ?>
    <a href="logout.php" class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-right me-1"></i>Exit</a>
  <?php endif; ?>
</nav>