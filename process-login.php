<?php
// ===================================================
//  process-login.php  –  ตรวจสอบล็อกอิน
// ===================================================
require_once 'auth.php';
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form-login.php');
    exit;
}

$email    = trim($_POST['email_account']    ?? '');
$password = trim($_POST['password_account'] ?? '');

// 1. ตรวจว่ากรอกครบ
if ($email === '' || $password === '') {
    header('Location: form-login.php?error=empty');
    exit;
}

// 2. ตรวจ domain อีเมล
if (!preg_match('/^[a-zA-Z0-9._%+\-]+@bncc\.ac\.th$/i', $email)) {
    header('Location: form-login.php?error=domain');
    exit;
}

// 3. ตรวจรูปแบบรหัสผ่าน DD/MM/25xx
if (!preg_match('/^(0[1-9]|[12]\d|3[01])\/(0[1-9]|1[0-2])\/(25\d{2})$/', $password)) {
    header('Location: form-login.php?error=dateform');
    exit;
}

// 4. ค้นหาอีเมลในฐานข้อมูล
$stmt = $pdo->prepare('SELECT * FROM account WHERE email_account = ? LIMIT 1');
$stmt->execute([$email]);
$account = $stmt->fetch();

if (!$account) {
    header('Location: form-login.php?error=invalid');
    exit;
}

// 5. ตรวจรหัสผ่าน (password + salt → argon2id)
$passwordToVerify = $password . $account['salt_account'];
if (!password_verify($passwordToVerify, $account['password_account'])) {
    // บันทึกจำนวนครั้งผิด
    $pdo->prepare('UPDATE account SET login_count_account = login_count_account + 1 WHERE id_account = ?')
        ->execute([$account['id_account']]);
    header('Location: form-login.php?error=invalid');
    exit;
}

// 6. ล็อกอินสำเร็จ
$pdo->prepare('UPDATE account SET login_count_account = 0 WHERE id_account = ?')
    ->execute([$account['id_account']]);

session_regenerate_id(true);
$_SESSION['id_account']        = $account['id_account'];
$_SESSION['username_account']  = $account['username_account'];
$_SESSION['role_account']      = $account['role_account'];

// 7. redirect ตาม role
if ($account['role_account'] === 'admin') {
    header('Location: admin.php');
} else {
    header('Location: index.php');
}
exit;
