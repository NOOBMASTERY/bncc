<?php
require_once 'db.php';
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form-register.php');
    exit;
}

$email     = trim($_POST['email_account']     ?? '');
$password1 = trim($_POST['password_account1'] ?? '');
$password2 = trim($_POST['password_account2'] ?? '');

// ตรวจว่ากรอกครบ
if ($email === '' || $password1 === '' || $password2 === '') {
    header('Location: form-register.php?error=empty');
    exit;
}

// ตรวจ domain อีเมล – ต้องเป็น @bncc.ac.th เท่านั้น
if (!preg_match('/^[a-zA-Z0-9._%+\-]+@bncc\.ac\.th$/i', $email)) {
    header('Location: form-register.php?error=domain');
    exit;
}

// ตรวจรหัสผ่านตรงกัน
if ($password1 !== $password2) {
    header('Location: form-register.php?error=passmatch');
    exit;
}

// สร้าง username จาก email (ส่วนก่อน @)
$username = explode('@', $email)[0];

// ตรวจอีเมลซ้ำ
$stmt = $pdo->prepare('SELECT id_account FROM account WHERE email_account = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    header('Location: form-register.php?error=email_dup');
    exit;
}

// สร้าง salt + hash รหัสผ่าน (Argon2ID)
$salt   = bin2hex(random_bytes(random_int(97, 128)));
$toHash = $password1 . $salt;
$hash   = password_hash($toHash, PASSWORD_ARGON2ID, [
    'memory_cost' => PASSWORD_ARGON2_DEFAULT_MEMORY_COST,
    'time_cost'   => PASSWORD_ARGON2_DEFAULT_TIME_COST,
    'threads'     => PASSWORD_ARGON2_DEFAULT_THREADS,
]);

// บันทึกลงฐานข้อมูล
$ins = $pdo->prepare(
    'INSERT INTO account (username_account, email_account, password_account, salt_account)
     VALUES (?, ?, ?, ?)'
);
$ok = $ins->execute([
    htmlspecialchars($username, ENT_QUOTES),
    $email,
    $hash,
    $salt,
]);

if ($ok) {
    header('Location: form-login.php?success=1');
} else {
    header('Location: form-register.php?error=db_err');
}
exit;