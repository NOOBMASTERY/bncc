<?php
$user = currentUser();
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? SITE_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&family=Prompt:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --navy:   #0a1f44;
  --navy2:  #0d2b5e;
  --navy3:  #051229;
  --red:    #c0392b;
  --red2:   #e74c3c;
  --gold:   #f0a500;
  --gold2:  #fbbf24;
  --gold3:  #fde68a;
  --bg:     #f4f6fb;
  --white:  #ffffff;
  --text:   #1a2332;
  --muted:  #6b7a8d;
  --border: #dde3ef;
  --card:   #ffffff;
  --radius: 14px;
  --shadow: 0 4px 24px rgba(10,31,68,.10);
  --shadow2: 0 10px 40px rgba(10,31,68,.18);
  --font:   'Sarabun', sans-serif;
  --font2:  'Prompt', sans-serif;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
  font-family: var(--font);
  background: var(--bg);
  color: var(--text);
  font-size: 16px;
  line-height: 1.6;
  overflow-x: hidden;
}
a { text-decoration: none; color: inherit; }
img { max-width: 100%; display: block; }

/* ══ HEADER ══════════════════════════════════════════ */
header {
  position: sticky; top: 0; z-index: 1000;
  background: rgba(255,255,255,0.92);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-bottom: 2px solid var(--gold);
  box-shadow: 0 2px 24px rgba(10,31,68,.10);
  transition: box-shadow .3s;
}
header.scrolled { box-shadow: 0 4px 32px rgba(10,31,68,.18); }
.header-inner {
  max-width: 1200px; margin: 0 auto;
  padding: 10px 20px;
  display: flex; align-items: center; justify-content: space-between; gap: 12px;
}
.logo-wrap { display: flex; align-items: center; gap: 10px; min-width: 0; }
.logo-wrap img { height: 48px; width: auto; flex-shrink: 0; border-radius: 50%; transition: transform .3s; }
.logo-wrap:hover img { transform: rotate(-5deg) scale(1.05); }
.logo-text .main { font-family: var(--font2); font-weight: 800; font-size: .95em; color: var(--navy); }
.logo-text .sub  { font-size: 11px; color: var(--muted); }

nav.main-nav { display: flex; align-items: center; gap: 2px; }
nav.main-nav a {
  padding: 7px 13px; border-radius: 8px; font-size: 14px; font-weight: 600;
  color: var(--text); transition: all .2s; white-space: nowrap; position: relative;
}
nav.main-nav a::after {
  content: ''; position: absolute; bottom: 4px; left: 50%; right: 50%;
  height: 2px; background: var(--gold); border-radius: 1px; transition: all .25s;
}
nav.main-nav a:hover::after, nav.main-nav a.active::after { left: 13px; right: 13px; }
nav.main-nav a:hover { color: var(--navy); background: rgba(10,31,68,.06); }
nav.main-nav a.active { color: var(--navy); background: rgba(10,31,68,.06); }

.auth-wrap { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
.btn-login {
  padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700;
  border: 2px solid var(--navy); color: var(--navy); transition: .2s; font-family: var(--font2);
}
.btn-login:hover { background: var(--navy); color: var(--white); transform: translateY(-1px); }
.btn-reg {
  padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700;
  background: linear-gradient(135deg, var(--red), #a93226); color: var(--white);
  border: 2px solid transparent; transition: .2s; font-family: var(--font2);
}
.btn-reg:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(192,57,43,.4); }
.user-pill {
  display: flex; align-items: center; gap: 6px; padding: 6px 14px;
  background: rgba(10,31,68,.07); border-radius: 20px; font-size: 13px; font-weight: 600; color: var(--navy);
}
.user-pill i { color: var(--gold); }
.btn-logout {
  padding: 7px 13px; border-radius: 8px; font-size: 13px; font-weight: 600;
  color: var(--red); border: 1.5px solid var(--red); transition: .2s;
}
.btn-logout:hover { background: var(--red); color: var(--white); }

/* Hamburger */
.hamburger { display: none; flex-direction: column; gap: 5px; cursor: pointer; padding: 6px; background: none; border: none; }
.hamburger span { width: 22px; height: 2px; background: var(--navy); border-radius: 2px; transition: .3s; display: block; }
.hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
.hamburger.open span:nth-child(2) { opacity: 0; }
.hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(5px, -5px); }

/* Mobile menu */
.mobile-menu {
  display: none; position: fixed; inset: 0; top: 70px;
  background: rgba(10,20,40,.97); backdrop-filter: blur(12px);
  z-index: 999; padding: 24px 20px;
  flex-direction: column; gap: 8px;
  animation: slideDown .3s ease;
}
.mobile-menu.open { display: flex; }
@keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
.mobile-menu a {
  padding: 14px 20px; border-radius: 10px; font-size: 16px; font-weight: 600;
  color: rgba(255,255,255,.8); border: 1px solid rgba(255,255,255,.08);
  display: flex; align-items: center; gap: 12px; transition: .2s;
}
.mobile-menu a:hover, .mobile-menu a.active { background: rgba(240,165,0,.15); color: var(--gold); border-color: rgba(240,165,0,.3); }
.mobile-menu .m-auth { border-top: 1px solid rgba(255,255,255,.1); margin-top: 12px; padding-top: 16px; }
.mobile-menu .m-auth a { justify-content: center; }

/* ══ PAGE BANNER ═════════════════════════════════════ */
.page-banner {
  background: linear-gradient(135deg, var(--navy3) 0%, var(--navy) 50%, var(--navy2) 100%);
  color: var(--white); padding: 44px 24px 52px; text-align: center;
  position: relative; overflow: hidden;
}
.page-banner::before {
  content: ''; position: absolute; inset: 0; opacity: .05;
  background: repeating-linear-gradient(60deg, transparent, transparent 30px, rgba(255,255,255,.5) 30px, rgba(255,255,255,.5) 31px);
}
.page-banner .accent-line { width: 50px; height: 4px; background: linear-gradient(90deg, var(--gold), var(--red)); border-radius: 2px; margin: 12px auto 0; display: block; }
.page-banner h1 { font-family: var(--font2); font-size: clamp(1.5em,3vw,2em); font-weight: 800; position: relative; }
.page-banner p  { font-size: .9em; opacity: .75; margin-top: 8px; position: relative; }

/* ══ BREADCRUMB ══════════════════════════════════════ */
.breadcrumb { background: var(--white); border-bottom: 1px solid var(--border); padding: 10px 24px; font-size: 13px; color: var(--muted); }
.breadcrumb .bc-inner { max-width: 1200px; margin: 0 auto; display: flex; align-items: center; gap: 6px; }
.breadcrumb a { color: var(--navy); font-weight: 600; }
.breadcrumb a:hover { text-decoration: underline; }

/* ══ WRAP ════════════════════════════════════════════ */
.wrap { max-width: 1200px; margin: 0 auto; padding: 36px 20px; }

/* ══ FOOTER ══════════════════════════════════════════ */
footer {
  background: linear-gradient(135deg, var(--navy3), var(--navy));
  color: rgba(255,255,255,.6); padding: 32px 24px; text-align: center; margin-top: 60px;
}
footer .f-inner { max-width: 1200px; margin: 0 auto; }
footer .f-logo { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 14px; }
footer .f-logo img { height: 42px; border-radius: 50%; }
footer .f-logo span { color: var(--white); font-family: var(--font2); font-weight: 700; }
footer .f-links { display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; font-size: 13px; margin-bottom: 14px; }
footer .f-links a { color: rgba(255,255,255,.5); transition: .2s; }
footer .f-links a:hover { color: var(--gold); }
footer p { font-size: 12px; }
footer .gold { color: var(--gold); }

/* ══ ANIMATIONS ══════════════════════════════════════ */
@keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
.fade-up { animation: fadeUp .6s ease both; }
.fade-up-1 { animation-delay: .1s; }
.fade-up-2 { animation-delay: .2s; }
.fade-up-3 { animation-delay: .3s; }
.fade-up-4 { animation-delay: .4s; }

/* ══ RESPONSIVE ══════════════════════════════════════ */
@media (max-width: 900px) {
  nav.main-nav { display: none; }
  .hamburger { display: flex; }
  .header-inner { padding: 10px 16px; }
}
@media (max-width: 480px) {
  .auth-wrap .btn-login, .auth-wrap .btn-reg { display: none; }
}
</style>
</head>
<body>
<header id="mainHeader">
  <div class="header-inner">
    <a href="index.php" class="logo-wrap">
      <img src="download.jpg" alt="โลโก้">
      <div class="logo-text">
        <div class="main"><?= SITE_NAME ?></div>
        <div class="sub">วิทยาลัยพณิชยการบางนา</div>
      </div>
    </a>

    <nav class="main-nav">
      <a href="index.php"   class="<?= $activePage==='home'   ?'active':'' ?>"><i class="fas fa-home"></i> หน้าแรก</a>
      <a href="kaosan.php"  class="<?= $activePage==='news'   ?'active':'' ?>"><i class="fas fa-newspaper"></i> ข่าวสาร</a>
      <a href="samak.html"  class="<?= $activePage==='samak'  ?'active':'' ?>"><i class="fas fa-file-signature"></i> สมัครสมาชิก</a>
      <?php if ($user): ?>
        <a href="members.php" class="<?= $activePage==='members'?'active':'' ?>"><i class="fas fa-users"></i> รายชื่อสมาชิก</a>
        <?php if ($user['role']==='admin'): ?>
          <a href="admin.php" class="<?= $activePage==='admin'?'active':'' ?>"><i class="fas fa-cog"></i> จัดการระบบ</a>
        <?php endif; ?>
      <?php endif; ?>
    </nav>

    <div class="auth-wrap">
      <?php if ($user): ?>
        <span class="user-pill"><i class="fas fa-user-circle"></i><?= htmlspecialchars($user['username']) ?></span>
        <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i></a>
      <?php else: ?>
        <a href="form-login.php"    class="btn-login">เข้าสู่ระบบ</a>
        <a href="form-register.php" class="btn-reg"><i class="fas fa-user-plus"></i> สมัคร</a>
      <?php endif; ?>
      <button class="hamburger" id="hamburger" aria-label="menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<!-- Mobile menu -->
<div class="mobile-menu" id="mobileMenu">
  <a href="index.php"   class="<?= $activePage==='home'   ?'active':'' ?>"><i class="fas fa-home"></i> หน้าแรก</a>
  <a href="kaosan.php"  class="<?= $activePage==='news'   ?'active':'' ?>"><i class="fas fa-newspaper"></i> ข่าวสาร</a>
  <a href="samak.html"  class="<?= $activePage==='samak'  ?'active':'' ?>"><i class="fas fa-file-signature"></i> สมัครสมาชิก อวท.</a>
  <?php if ($user): ?>
    <a href="members.php" class="<?= $activePage==='members'?'active':'' ?>"><i class="fas fa-users"></i> รายชื่อสมาชิก</a>
    <?php if ($user['role']==='admin'): ?>
      <a href="admin.php" class="<?= $activePage==='admin'?'active':'' ?>"><i class="fas fa-cog"></i> จัดการระบบ</a>
    <?php endif; ?>
  <?php endif; ?>
  <div class="m-auth">
    <?php if ($user): ?>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> ออกจากระบบ (<?= htmlspecialchars($user['username']) ?>)</a>
    <?php else: ?>
      <a href="form-login.php"><i class="fas fa-sign-in-alt"></i> เข้าสู่ระบบ</a>
      <a href="form-register.php"><i class="fas fa-user-plus"></i> สมัครสมาชิก</a>
    <?php endif; ?>
  </div>
</div>

<script>
// Sticky header
const hdr = document.getElementById('mainHeader');
window.addEventListener('scroll', () => hdr.classList.toggle('scrolled', window.scrollY > 30));

// Hamburger
const ham = document.getElementById('hamburger');
const mob = document.getElementById('mobileMenu');
ham.addEventListener('click', () => {
  ham.classList.toggle('open');
  mob.classList.toggle('open');
  document.body.style.overflow = mob.classList.contains('open') ? 'hidden' : '';
});
mob.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
  ham.classList.remove('open'); mob.classList.remove('open');
  document.body.style.overflow = '';
}));
</script>