<?php
// ===================================================
//  auth.php  –  ตรวจ session / ป้องกันหน้าต้องล็อกอิน
// ===================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * บังคับล็อกอินก่อนเข้าใช้งาน
 * @param string $role  'admin' | 'user' | ''  ('' = ทุก role)
 */
function requireLogin(string $role = ''): void
{
    if (empty($_SESSION['id_account'])) {
        header('Location: form-login.php');
        exit;
    }
    if ($role !== '' && ($_SESSION['role_account'] ?? '') !== $role) {
        header('Location: index.php');
        exit;
    }
}

/** ดึงชื่อผู้ใช้ปัจจุบัน (หรือ null ถ้ายังไม่ล็อกอิน) */
function currentUser(): ?array
{
    if (empty($_SESSION['id_account'])) return null;
    return [
        'id'       => $_SESSION['id_account'],
        'username' => $_SESSION['username_account'] ?? '',
        'role'     => $_SESSION['role_account'] ?? 'user',
    ];
}

/** ออกจากระบบ */
function logout(): void
{
    session_unset();
    session_destroy();
    header('Location: form-login.php');
    exit;
}
