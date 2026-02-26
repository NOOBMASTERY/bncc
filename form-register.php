<?php
require_once 'auth.php';
require_once 'config.php';
if (currentUser()) { header('Location: index.php'); exit; }
$errorMap = [
  'empty'     => 'กรุณากรอกข้อมูลให้ครบทุกช่อง',
  'domain'    => 'กรุณาใช้อีเมลของวิทยาลัย @bncc.ac.th เท่านั้น',
  'passmatch' => 'รหัสผ่านทั้งสองช่องไม่ตรงกัน',
  'email_dup' => 'อีเมลนี้ถูกใช้งานแล้ว',
  'db_err'    => 'สร้างบัญชีไม่สำเร็จ กรุณาลองใหม่',
];
$errorMsg = $errorMap[$_GET['error'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>สมัครสมาชิก – <?= SITE_NAME ?></title>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&family=Prompt:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{
  --navy:#0a1f44;--navy2:#0d2b5e;--navy3:#051229;
  --red:#c0392b;--red2:#e74c3c;--gold:#f0a500;--gold2:#fbbf24;
  --white:#fff;--muted:#6b7a8d;--border:#dde3ef;--bg:#f4f6fb;
  --font:'Sarabun',sans-serif;--font2:'Prompt',sans-serif;
}
*{box-sizing:border-box;margin:0;padding:0;font-family:var(--font);}
body{min-height:100vh;background:var(--bg);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:24px 16px;}

.mini-nav{
  width:100%;max-width:500px;display:flex;align-items:center;gap:10px;margin-bottom:16px;
}
.mini-nav img{height:40px;border-radius:50%;}
.mini-nav span{font-family:var(--font2);font-weight:800;color:var(--navy);font-size:.9em;}
.mini-nav a{margin-left:auto;color:var(--muted);font-size:13px;font-weight:600;transition:.2s;}
.mini-nav a:hover{color:var(--navy);}

.card{
  width:100%;max-width:500px;background:var(--white);border-radius:20px;
  box-shadow:0 10px 50px rgba(10,31,68,.14);overflow:hidden;
  animation:cardIn .5s ease both;
}
@keyframes cardIn{from{opacity:0;transform:translateY(24px);}to{opacity:1;transform:translateY(0);}}

.card-top{
  background:linear-gradient(135deg,var(--navy3),var(--navy),var(--navy2));
  padding:28px 32px;color:var(--white);position:relative;overflow:hidden;
}
.card-top::before{
  content:'';position:absolute;bottom:-40px;right:-40px;width:120px;height:120px;
  border-radius:50%;background:rgba(240,165,0,.12);
}
.card-top h2{font-family:var(--font2);font-size:1.4em;font-weight:800;margin-bottom:4px;}
.card-top p{font-size:.85em;opacity:.7;}
.card-top .notice{
  display:inline-flex;align-items:center;gap:6px;margin-top:12px;
  background:rgba(240,165,0,.2);border:1px solid rgba(240,165,0,.4);
  color:var(--gold2);padding:5px 12px;border-radius:20px;font-size:12px;font-weight:600;
}

.card-body{padding:28px 32px 32px;}

.fw{margin-bottom:17px;}
.fw label{display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:5px;}
.fi{position:relative;}
.fi i.icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#b0bac8;font-size:14px;pointer-events:none;}
.fi input{
  width:100%;padding:12px 12px 12px 38px;
  border:2px solid var(--border);border-radius:10px;
  font-size:14px;font-family:var(--font);outline:none;background:#fafbff;transition:.25s;color:var(--navy);
}
.fi input:focus{border-color:var(--navy);box-shadow:0 0 0 4px rgba(10,31,68,.08);background:var(--white);}
.fi input.error{border-color:var(--red);}
.fi input::placeholder{color:#c8d0de;}
.hint{font-size:11.5px;color:var(--muted);margin-top:4px;padding-left:2px;}

.pw-match{font-size:12px;padding:5px 10px;border-radius:7px;margin-top:4px;display:none;font-weight:600;}
.pw-ok{background:#ecfdf5;color:#065f46;}
.pw-err{background:#fef2f2;color:#991b1b;}

.err-box{
  display:flex;align-items:center;gap:8px;margin-bottom:16px;
  background:#fef2f2;border:1.5px solid #fecaca;border-radius:10px;
  padding:11px 14px;color:#991b1b;font-size:13.5px;
}

.btn-submit{
  width:100%;margin-top:20px;padding:13px;
  background:linear-gradient(135deg,var(--red),#8b1c14);
  color:var(--white);border:none;border-radius:11px;
  font-size:15px;font-weight:700;font-family:var(--font2);cursor:pointer;
  transition:.3s;display:flex;align-items:center;justify-content:center;gap:9px;
  box-shadow:0 4px 18px rgba(192,57,43,.35);
}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(192,57,43,.45);}

.log-link{text-align:center;margin-top:14px;font-size:14px;color:var(--muted);}
.log-link a{color:var(--navy);font-weight:700;}
.log-link a:hover{text-decoration:underline;}

/* Email domain badge */
.email-badge{
  position:absolute;right:12px;top:50%;transform:translateY(-50%);
  font-size:11px;font-weight:700;color:var(--navy);background:rgba(10,31,68,.08);
  padding:2px 8px;border-radius:4px;pointer-events:none;
}
</style>
</head>
<body>

<div class="mini-nav">
  <img src="download.jpg" alt="โลโก้">
  <span><?= SITE_NAME ?></span>
  <a href="index.php"><i class="fas fa-home"></i> หน้าแรก</a>
</div>

<div class="card">
  <div class="card-top">
    <h2><i class="fas fa-user-plus"></i> สร้างบัญชีใหม่</h2>
    <p>สมัครสมาชิกเพื่อเข้าใช้ระบบ <?= SITE_NAME ?></p>
    <div class="notice"><i class="fas fa-at"></i> ต้องใช้อีเมล @bncc.ac.th เท่านั้น</div>
  </div>

  <div class="card-body">
    <?php if ($errorMsg): ?>
    <div class="err-box"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($errorMsg) ?></div>
    <?php endif; ?>

    <form action="process-register.php" method="POST" onsubmit="return validate()" id="regForm">
      <div class="fw">
        <label><i class="fas fa-envelope" style="margin-right:5px;color:var(--navy)"></i>อีเมลวิทยาลัย</label>
        <div class="fi">
          <i class="fas fa-envelope icon"></i>
          <input type="email" name="email_account" id="emailInput" placeholder="yourname@bncc.ac.th" required autocomplete="email" oninput="checkDomain()">
        </div>
        <p class="hint" id="domainHint" style="display:none;color:var(--red)"><i class="fas fa-times-circle"></i> ต้องเป็นอีเมล @bncc.ac.th เท่านั้น</p>
        <p class="hint" id="domainOk" style="display:none;color:green"><i class="fas fa-check-circle"></i> อีเมลถูกต้อง</p>
      </div>
      <div class="fw">
        <label><i class="fas fa-lock" style="margin-right:5px;color:var(--navy)"></i>รหัสผ่าน (วันเกิด)</label>
        <div class="fi">
          <i class="fas fa-lock icon"></i>
          <input type="password" id="p1" name="password_account1" placeholder="DD/MM/YYYY เช่น 16/08/2550" required autocomplete="new-password" oninput="checkMatch()">
        </div>
        <p class="hint"><i class="fas fa-info-circle"></i> วัน/เดือน/ปีพ.ศ. เช่น 16/08/2550</p>
      </div>
      <div class="fw">
        <label><i class="fas fa-key" style="margin-right:5px;color:var(--navy)"></i>ยืนยันรหัสผ่าน</label>
        <div class="fi">
          <i class="fas fa-key icon"></i>
          <input type="password" id="p2" name="password_account2" placeholder="กรอกรหัสผ่านซ้ำอีกครั้ง" required autocomplete="new-password" oninput="checkMatch()">
        </div>
        <div id="matchMsg" class="pw-match"></div>
      </div>
      <button class="btn-submit" type="submit">
        <i class="fas fa-user-plus"></i>สร้างบัญชี
      </button>
    </form>
    <p class="log-link">มีบัญชีอยู่แล้ว? <a href="form-login.php">เข้าสู่ระบบที่นี่</a></p>
  </div>
</div>

<script>
function checkDomain() {
  const v = document.getElementById('emailInput').value;
  const ok = /^[^\s@]+@bncc\.ac\.th$/i.test(v);
  document.getElementById('domainHint').style.display = (!ok && v.includes('@')) ? 'block' : 'none';
  document.getElementById('domainOk').style.display = ok ? 'block' : 'none';
}
function checkMatch() {
  const p1 = document.getElementById('p1').value;
  const p2 = document.getElementById('p2').value;
  const msg = document.getElementById('matchMsg');
  if (!p2) { msg.style.display = 'none'; return; }
  if (p1 === p2) { msg.className = 'pw-match pw-ok'; msg.textContent = '✓ รหัสผ่านตรงกัน'; }
  else           { msg.className = 'pw-match pw-err'; msg.textContent = '✗ รหัสผ่านไม่ตรงกัน'; }
  msg.style.display = 'block';
}
function validate() {
  const email = document.getElementById('emailInput').value;
  if (!/^[^\s@]+@bncc\.ac\.th$/i.test(email)) {
    document.getElementById('domainHint').style.display = 'block';
    document.getElementById('emailInput').focus();
    return false;
  }
  if (document.getElementById('p1').value !== document.getElementById('p2').value) {
    document.getElementById('p2').focus(); return false;
  }
  return true;
}
</script>
</body>
</html>