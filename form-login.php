<?php
require_once 'auth.php';
require_once 'config.php';
if (currentUser()) { header('Location: index.php'); exit; }
$errorMap = [
  'empty'    => 'กรุณากรอกอีเมลและรหัสผ่าน',
  'domain'   => 'กรุณาใช้อีเมลของวิทยาลัย (@bncc.ac.th) เท่านั้น',
  'dateform' => 'รหัสผ่านต้องเป็นวันเกิด เช่น 16/08/2550',
  'invalid'  => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง',
];
$errorMsg = $errorMap[$_GET['error'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เข้าสู่ระบบ – <?= SITE_NAME ?></title>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&family=Prompt:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{
  --navy:#0a1f44;--navy2:#0d2b5e;--navy3:#051229;
  --red:#c0392b;--gold:#f0a500;--gold2:#fbbf24;
  --white:#fff;--muted:#6b7a8d;--border:#dde3ef;--bg:#f4f6fb;
  --font:'Sarabun',sans-serif;--font2:'Prompt',sans-serif;
}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:var(--font);min-height:100vh;background:var(--navy3);overflow:hidden}

/* Animated BG */
.bg-layer{
  position:fixed;inset:0;z-index:0;
  background:linear-gradient(135deg,var(--navy3) 0%,var(--navy) 50%,#0d2b5e 100%);
  overflow:hidden;
}
.bg-layer::before{
  content:'';position:absolute;inset:0;
  background:radial-gradient(ellipse 60% 80% at 20% 50%,rgba(240,165,0,.08) 0%,transparent 60%),
             radial-gradient(ellipse 40% 60% at 80% 20%,rgba(192,57,43,.07) 0%,transparent 50%);
}
.orb{
  position:absolute;border-radius:50%;filter:blur(60px);animation:drift var(--dur,12s) ease-in-out infinite alternate;
}
.orb1{width:400px;height:400px;background:rgba(240,165,0,.06);top:-100px;left:-100px;--dur:14s;}
.orb2{width:300px;height:300px;background:rgba(192,57,43,.06);bottom:-80px;right:-80px;--dur:10s;}
.orb3{width:200px;height:200px;background:rgba(13,43,94,.2);top:40%;left:60%;--dur:8s;}
@keyframes drift{from{transform:translate(0,0) scale(1);}to{transform:translate(30px,20px) scale(1.1);}}

/* Grid layout */
.page{position:relative;z-index:1;min-height:100vh;display:grid;grid-template-columns:1fr 1fr;}

/* Left panel */
.left{
  display:flex;flex-direction:column;justify-content:center;align-items:center;
  padding:48px 40px;color:var(--white);
}
.left-logo{
  width:100px;height:100px;border-radius:50%;
  background:rgba(255,255,255,.08);border:2px solid rgba(240,165,0,.4);
  padding:10px;margin-bottom:24px;
  box-shadow:0 0 40px rgba(240,165,0,.15);
  animation:glowPulse 3s ease-in-out infinite;
}
@keyframes glowPulse{0%,100%{box-shadow:0 0 30px rgba(240,165,0,.15);}50%{box-shadow:0 0 60px rgba(240,165,0,.3);}}
.left-logo img{width:100%;height:100%;object-fit:contain;border-radius:50%;}
.left h2{font-family:var(--font2);font-size:1.6em;font-weight:800;text-align:center;line-height:1.3;margin-bottom:6px;}
.left .sub{font-size:.85em;opacity:.65;text-align:center;margin-bottom:32px;}
.left-div{width:50px;height:3px;background:linear-gradient(90deg,var(--gold),var(--red));border-radius:2px;margin:0 auto 28px;}
.feat-list{list-style:none;width:100%;max-width:300px;}
.feat-list li{
  display:flex;align-items:center;gap:12px;padding:12px 16px;
  background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08);
  border-radius:10px;margin-bottom:10px;font-size:.88em;
  backdrop-filter:blur(4px);
  animation:fadeSlide .5s ease both;
}
.feat-list li:nth-child(1){animation-delay:.1s;}
.feat-list li:nth-child(2){animation-delay:.2s;}
.feat-list li:nth-child(3){animation-delay:.3s;}
.feat-list li:nth-child(4){animation-delay:.4s;}
@keyframes fadeSlide{from{opacity:0;transform:translateX(-16px);}to{opacity:1;transform:translateX(0);}}
.feat-list li i{color:var(--gold);width:18px;text-align:center;flex-shrink:0;}

/* Right panel */
.right{
  display:flex;flex-direction:column;justify-content:center;align-items:center;
  background:rgba(255,255,255,.97);padding:48px 40px;
  border-radius:24px 0 0 24px;
  box-shadow:-20px 0 60px rgba(0,0,0,.3);
}
.login-box{width:100%;max-width:400px;}
.login-box h2{font-family:var(--font2);font-size:1.7em;font-weight:800;color:var(--navy);margin-bottom:4px;}
.login-box .sub{color:var(--muted);font-size:.88em;margin-bottom:28px;}

.field-wrap{margin-bottom:18px;}
.field-wrap label{display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:6px;}
.fi{position:relative;}
.fi i.icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#b0bac8;font-size:15px;pointer-events:none;}
.fi input{
  width:100%;padding:13px 13px 13px 42px;
  border:2px solid var(--border);border-radius:10px;
  font-size:14.5px;font-family:var(--font);outline:none;
  background:#fafbff;transition:.25s;color:var(--navy);
}
.fi input:focus{border-color:var(--navy);box-shadow:0 0 0 4px rgba(10,31,68,.08);background:var(--white);}
.fi input::placeholder{color:#c8d0de;}
.hint{font-size:11.5px;color:var(--muted);margin-top:5px;padding-left:2px;}
.hint i{margin-right:3px;}

.err-box{
  display:flex;align-items:center;gap:9px;margin-bottom:18px;
  background:#fef2f2;border:1.5px solid #fecaca;border-radius:10px;
  padding:11px 14px;color:#991b1b;font-size:13.5px;
  animation:shake .4s ease;
}
@keyframes shake{0%,100%{transform:translateX(0);}20%,60%{transform:translateX(-5px);}40%,80%{transform:translateX(5px);}}
.err-box i{flex-shrink:0;}

.btn-submit{
  width:100%;padding:13px;margin-top:4px;
  background:linear-gradient(135deg,var(--navy),var(--navy2));
  color:var(--white);border:none;border-radius:11px;
  font-size:15px;font-weight:700;font-family:var(--font2);cursor:pointer;
  transition:.3s;display:flex;align-items:center;justify-content:center;gap:9px;
  box-shadow:0 4px 18px rgba(10,31,68,.3);position:relative;overflow:hidden;
}
.btn-submit::after{
  content:'';position:absolute;inset:0;background:rgba(255,255,255,0);transition:.3s;
}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(10,31,68,.4);}
.btn-submit:hover::after{background:rgba(255,255,255,.07);}
.btn-submit:active{transform:translateY(0);}

.or-div{text-align:center;margin:18px 0;color:var(--muted);font-size:13px;display:flex;align-items:center;gap:10px;}
.or-div::before,.or-div::after{content:'';flex:1;height:1px;background:var(--border);}
.reg-link{text-align:center;font-size:14px;color:var(--muted);}
.reg-link a{color:var(--navy);font-weight:700;}
.reg-link a:hover{text-decoration:underline;}
.back-link{
  display:flex;align-items:center;justify-content:center;gap:6px;
  margin-top:14px;font-size:13px;color:var(--muted);transition:.2s;
}
.back-link:hover{color:var(--navy);}

@media(max-width:768px){
  .page{grid-template-columns:1fr;grid-template-rows:auto 1fr;}
  .left{padding:24px 20px;flex-direction:row;flex-wrap:wrap;justify-content:center;gap:12px;border-radius:0;}
  .feat-list{display:none;}
  .left-logo{width:60px;height:60px;margin-bottom:0;}
  .left h2{font-size:1.1em;}
  .left .sub,.left-div{display:none;}
  .right{border-radius:0;padding:32px 20px;min-height:0;}
}
</style>
</head>
<body>
<div class="bg-layer">
  <div class="orb orb1"></div>
  <div class="orb orb2"></div>
  <div class="orb orb3"></div>
</div>
<div class="page">
  <!-- LEFT -->
  <div class="left">
    <div class="left-logo"><img src="download.jpg" alt="โลโก้"></div>
    <h2><?= SITE_NAME ?><br>ระบบสมาชิก</h2>
    <p class="sub">สถาบันการอาชีวศึกษากรุงเทพมหานคร</p>
    <div class="left-div"></div>
    <ul class="feat-list">
      <li><i class="fas fa-shield-alt"></i>ระบบรักษาความปลอดภัย Argon2ID</li>
      <li><i class="fas fa-users"></i>จัดการข้อมูลสมาชิก อวท. ครบถ้วน</li>
      <li><i class="fas fa-newspaper"></i>ติดตามข่าวสารและกิจกรรมล่าสุด</li>
      <li><i class="fas fa-at"></i>ใช้เฉพาะอีเมลวิทยาลัย @bncc.ac.th</li>
    </ul>
  </div>

  <!-- RIGHT -->
  <div class="right">
    <div class="login-box">
      <h2>เข้าสู่ระบบ</h2>
      <p class="sub">ใช้อีเมลวิทยาลัย @bncc.ac.th เท่านั้น</p>

      <?php if ($errorMsg): ?>
      <div class="err-box"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($errorMsg) ?></div>
      <?php endif; ?>

      <form action="process-login.php" method="POST" novalidate>
        <div class="field-wrap">
          <label for="email"><i class="fas fa-envelope" style="margin-right:5px;color:var(--navy)"></i>อีเมลวิทยาลัย</label>
          <div class="fi">
            <i class="fas fa-envelope icon"></i>
            <input type="email" id="email" name="email_account" placeholder="yourname@bncc.ac.th" autocomplete="email" required>
          </div>
        </div>
        <div class="field-wrap">
          <label for="pass"><i class="fas fa-lock" style="margin-right:5px;color:var(--navy)"></i>รหัสผ่าน (วันเกิด)</label>
          <div class="fi">
            <i class="fas fa-lock icon"></i>
            <input type="password" id="pass" name="password_account" placeholder="วัน/เดือน/ปีพ.ศ. เช่น 16/08/2550" autocomplete="current-password" required>
          </div>
          <p class="hint"><i class="fas fa-info-circle"></i> รูปแบบ DD/MM/YYYY เช่น 16/08/2550</p>
        </div>
        <button class="btn-submit" type="submit">
          <i class="fas fa-sign-in-alt"></i>เข้าสู่ระบบ
        </button>
      </form>

      <div class="or-div">หรือ</div>
      <p class="reg-link">ยังไม่มีบัญชี? <a href="form-register.php">สมัครสมาชิกที่นี่</a></p>
      <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i>กลับหน้าแรก</a>
    </div>
  </div>
</div>
</body>
</html>