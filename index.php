<?php
require 'config.php';
include 'header.php';
if (!empty($_SESSION['admin']))           header('Location: dashboard.php');
elseif (!empty($_SESSION['student_id']))  header('Location: student_dashboard.php');
else                                      header('Location: student_login.php');
exit;
<?php include 'footer.php'; ?>