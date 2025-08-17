<?php
// process.php — validation + safe insert into web_app.users
require_once __DIR__ . '/db.php';

// Throw exceptions for mysqli errors so we can catch and show friendly messages
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.php');
  exit;
}

// Collect & trim
$full_name = trim($_POST['full_name']  ?? '');
$id_number = trim($_POST['id_number']  ?? '');
$email     = trim($_POST['email']      ?? '');
$dob       = trim($_POST['dob']        ?? '');
$password  = $_POST['password']        ?? '';

$errors = [];

// Validation
if ($full_name === '' || $id_number === '' || $email === '' || $dob === '' || $password === '') {
  $errors[] = 'Please fill in all required fields.';
}
if (!preg_match('/^[A-Za-z0-9._-]{4,20}$/', $id_number)) {
  $errors[] = 'ID Number must be 4–20 characters (letters, numbers, dash, underscore, dot).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $errors[] = 'Please enter a valid email address.';
}
if (strlen($password) < 6) {
  $errors[] = 'Password must be at least 6 characters.';
}
$dt = DateTime::createFromFormat('Y-m-d', $dob);
if (!$dt || $dt->format('Y-m-d') !== $dob) {
  $errors[] = 'Please provide a valid Date of Birth (YYYY-MM-DD).';
}

if (!empty($errors)) {
  header('Location: index.php?error=' . urlencode(implode(' ', $errors)));
  exit;
}

// Optional: duplicate pre-check (nicer UX)
try {
  $chk = $conn->prepare('SELECT email, id_number FROM web_app.users WHERE email=? OR id_number=? LIMIT 1');
  $chk->bind_param('ss', $email, $id_number);
  $chk->execute();
  $chk->bind_result($dbEmail, $dbId);
  if ($chk->fetch()) {
    $msg = ($dbEmail === $email) ? 'This email is already registered.' : 'This ID Number is already registered.';
    $chk->close();
    header('Location: index.php?error=' . urlencode($msg));
    exit;
  }
  $chk->close();
} catch (mysqli_sql_exception $e) {
  // If pre-check fails, insert will still handle duplicates below.
}

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Insert (fully qualified table name guarantees writing to web_app DB)
try {
  $stmt = $conn->prepare(
    'INSERT INTO web_app.users (full_name, id_number, email, dob, password)
     VALUES (?, ?, ?, ?, ?)'
  );
  $stmt->bind_param('sssss', $full_name, $id_number, $email, $dob, $hashed);
  $stmt->execute();
  $stmt->close();

  header('Location: success.php?name=' . urlencode($full_name) . '&id=' . urlencode($id_number));
  exit;

} catch (mysqli_sql_exception $e) {
  if ($e->getCode() === 1062) {
    $errText = strtolower($e->getMessage());
    if (strpos($errText, 'email') !== false) {
      $msg = 'This email is already registered.';
    } elseif (strpos($errText, 'id_number') !== false) {
      $msg = 'This ID Number is already registered.';
    } else {
      $msg = 'Duplicate entry.';
    }
  } else {
    $msg = 'Failed to save data: ' . $e->getMessage();
  }
  header('Location: index.php?error=' . urlencode($msg));
  exit;
}
