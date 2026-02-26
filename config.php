<?php
// ===================================================
//  config.php — ตั้งค่าระบบ
// ===================================================

// LOCAL (XAMPP)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bncc');

// ONLINE (InfinityFree) → เปิด comment 4 บรรทัดนี้ แล้วปิด 4 บรรทัดบน
// define('DB_HOST', 'sql300.infinityfree.com');
// define('DB_USER', 'if0_41255800');
// define('DB_PASS', 'bncc66209010008');
// define('DB_NAME', 'if0_41255800_bncc');

define('SITE_NAME',      'อวท. วิทยาลัยพณิชยการบางนา');
define('SITE_SHORT',     'อวท. BNCC');
define('BASE_URL',       'http://localhost/bncc/');
define('ALLOWED_DOMAIN', 'bncc.ac.th');