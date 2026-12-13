<?php
require 'config.php';

$_SESSION = [];
session_destroy();
header('Location: student_login.php');

exit;
