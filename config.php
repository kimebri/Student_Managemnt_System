<?php
session_start();

$pdo = new PDO('mysql:host=localhost;dbname=student_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$departments = ['Computer Science', 'Information Technology', 'Engineering',
                'Business', 'Medicine', 'Law', 'Software Enginnering'];
$semesters = ['Semester 1', 'Semester 2', 'Semester 3', 'Semester 4','Semester5',
              'Semester 6', 'Semester 7', 'Semester 8', 'Semester 9' ,'Semester10'];

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function csrf_field(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function csrf_ok(): bool {
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

function require_admin()   { if (empty($_SESSION['admin']))      { header('Location: login.php');         exit; } }
function require_student() { if (empty($_SESSION['student_id'])) { header('Location: student_login.php'); exit; } }

function password_errors(string $pw): array {
    $err = [];
    if (strlen($pw) < 8)                $err[] = 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Za-z]/', $pw)) $err[] = 'Password must contain a letter.';
    if (!preg_match('/\d/', $pw))       $err[] = 'Password must contain a number.';
    return $err;
}

function make_student_code(PDO $pdo, int $id): string {
    $code = sprintf('STU-%s-%04d', date('Y'), $id);
    $pdo->prepare('UPDATE students SET student_code = ? WHERE id = ?')->execute([$code, $id]);
    return $code;
}

function grade_letter(float $s): string {
    return $s >= 90 ? 'A' : ($s >= 80 ? 'B' : ($s >= 70 ? 'C' : ($s >= 60 ? 'D' : 'F')));
}
function gpa(array $rows): float {
    $pts = ['A' => 4, 'B' => 3, 'C' => 2, 'D' => 1, 'F' => 0];
    $points = 0; $credits = 0;
    foreach ($rows as $r) {
        $points  += $pts[grade_letter((float)$r['score'])] * $r['credit_hours'];
        $credits += $r['credit_hours'];
    }
    return $credits ? $points / $credits : 0.0;
}

function flash(string $m = null) {
    if ($m !== null) { $_SESSION['flash'] = $m; return; }
    $x = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $x;
}