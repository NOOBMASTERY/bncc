<?php
require_once 'auth.php';
require_once 'config.php';
$pageTitle  = 'หน้าแรก – ' . SITE_NAME;
$activePage = 'home';
include '_header.php';
$user = currentUser();
?>

<style>
/* ══ HERO ════════════════════════════════════════════ */
.hero {
  background: linear-gradient(135deg, #051229 0%, var(--navy) 45%, #0d2b5e 100%);
  position: relative; overflow: hidden;
  padding: 90px 24px 110px; text-align: center; color: var(--white);
}
.hero-particles {
  position: absolute; inset: 0; overflow: hidden; pointer-events: none;
}
.hero-particles span {
  position: absolute; width: 3px; height: 3px; border-radius: 50%;
  background: var(--gold); opacity: 0;
  animation: particle var(--dur, 6s) linear var(--delay, 0s) infinite;
}
@keyframes particle {
  0%   { opacity: 0; transform: translateY(100vh) translateX(0) scale(0); }
  10%  { opacity: .6; }
  90%  { opacity: .3; }
  100% { opacity: 0; transform: translateY(-20px) translateX(var(--dx,20px)) scale(1.5); }
}
.hero::after {
  content: ''; position: absolute;
  bottom: -2px; left: 0; right: 0; height: 60px;
  background: var(--bg);
  clip-path: ellipse(55% 100% at 50% 100%);
}
.hero-glow {
  position: absolute; inset: 0;
  background:
    radial-gradient(ellipse 50% 60% at 20% 50%, rgba(240,165,0,.10) 0%, transparent 60%),
    radial-gradient(ellipse 40% 50% at 80% 30%, rgba(192,57,43,.08) 0%, transparent 60%);
  pointer-events: none;
}
.hero-logo {
  width: 100px; height: 100px; border-radius: 50%;
  background: rgba(255,255,255,.08); padding: 8px;
  margin: 0 auto 22px;
  border: 2px solid rgba(240,165,0,.5);
  box-shadow: 0 0 40px rgba(240,165,0,.2);
  animation: pulseLogo 3s ease-in-out infinite;
  position: relative;
}
@keyframes pulseLogo {
  0%,100% { box-shadow: 0 0 30px rgba(240,165,0,.2); }
  50%      { box-shadow: 0 0 60px rgba(240,165,0,.4); }
}
.hero-logo img { width: 100%; height: 100%; object-fit: contain; border-radius: 50%; }
.hero h1 {
  font-family: var(--font2); font-size: clamp(1.8em,4.5vw,3em); font-weight: 800;
  line-height: 1.2; position: relative;
}
.hero h1 .gold-text { color: var(--gold2); }
.hero-divider { width: 64px; height: 4px; background: linear-gradient(90deg, var(--gold), var(--red)); border-radius: 2px; margin: 16px auto; }
.hero p { font-size: 1.05em; opacity: .78; margin: 0 auto 36px; max-width: 520px; position: relative; }
.hero-btns { display: flex; justify-content: center; gap: 14px; flex-wrap: wrap; position: relative; }
.hbtn {
  padding: 14px 28px; border-radius: 12px; font-size: 15px; font-weight: 700;
  display: inline-flex; align-items: center; gap: 9px; transition: all .3s;
  font-family: var(--font2);
}
.hbtn-gold { background: var(--gold); color: var(--navy); box-shadow: 0 4px 20px rgba(240,165,0,.4); }
.hbtn-gold:hover { background: var(--gold2); transform: translateY(-3px); box-shadow: 0 10px 28px rgba(240,165,0,.55); }
.hbtn-outline { border: 2px solid rgba(255,255,255,.4); color: var(--white); backdrop-filter: blur(4px); }
.hbtn-outline:hover { border-color: rgba(255,255,255,.8); background: rgba(255,255,255,.1); transform: translateY(-3px); }

/* ══ STATS ═══════════════════════════════════════════ */
.stats-bar { background: var(--white); border-bottom: 1px solid var(--border); }
.stats-inner { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(4,1fr); }
.stat-item {
  text-align: center; padding: 22px 16px; border-right: 1px solid var(--border);
  transition: background .2s; cursor: default;
}
.stat-item:last-child { border-right: none; }
.stat-item:hover { background: rgba(10,31,68,.03); }
.stat-item i { font-size: 22px; color: var(--gold); margin-bottom: 8px; display: block; }
.stat-item .num { font-family: var(--font2); font-size: 1.7em; font-weight: 800; color: var(--navy); line-height: 1; }
.stat-item .lbl { font-size: 12.5px; color: var(--muted); margin-top: 5px; }

/* ══ SECTION HEAD ════════════════════════════════════ */
.sec-head { text-align: center; margin-bottom: 36px; }
.sec-head h2 { font-family: var(--font2); font-size: 1.8em; font-weight: 800; color: var(--navy); }
.sec-head .bar { width: 50px; height: 4px; background: linear-gradient(90deg,var(--gold),var(--red)); border-radius: 2px; margin: 10px auto 0; }
.sec-head p { color: var(--muted); font-size: .93em; margin-top: 10px; }

/* ══ CARDS ═══════════════════════════════════════════ */
.info-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 22px; }
.info-card {
  background: var(--white); border-radius: 16px; padding: 32px 26px;
  box-shadow: var(--shadow); border: 1.5px solid var(--border);
  transition: all .3s; text-align: center; position: relative; overflow: hidden;
}
.info-card::before {
  content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
  background: linear-gradient(90deg,var(--gold),var(--red));
  transform: scaleX(0); transition: transform .3s; transform-origin: left;
}
.info-card:hover::before { transform: scaleX(1); }
.info-card:hover { transform: translateY(-6px); box-shadow: var(--shadow2); }
.ic-icon {
  width: 64px; height: 64px; border-radius: 18px;
  display: flex; align-items: center; justify-content: center;
  font-size: 28px; margin: 0 auto 18px; transition: transform .3s;
}
.info-card:hover .ic-icon { transform: scale(1.12) rotate(-3deg); }
.ic-navy { background: rgba(10,31,68,.09); color: var(--navy); }
.ic-red  { background: rgba(192,57,43,.09); color: var(--red); }
.ic-gold { background: rgba(240,165,0,.12); color: #a07000; }
.info-card h3 { font-family: var(--font2); font-size: 1.05em; font-weight: 700; color: var(--navy); margin-bottom: 10px; }
.info-card p  { font-size: .88em; color: var(--muted); line-height: 1.7; }
.ic-link {
  display: inline-flex; align-items: center; gap: 6px; margin-top: 16px;
  font-size: 13.5px; font-weight: 700; color: var(--navy);
  padding: 8px 18px; border-radius: 8px; border: 1.5px solid var(--border); transition: .2s;
}
.ic-link:hover { background: var(--navy); color: var(--white); border-color: var(--navy); }

/* ══ NEWS STRIP ══════════════════════════════════════ */
.news-strip {
  background: linear-gradient(135deg, var(--navy), var(--navy2));
  border-radius: 16px; padding: 20px 24px;
  display: flex; align-items: center; gap: 14px; color: var(--white);
  margin-bottom: 32px; box-shadow: var(--shadow2); overflow: hidden;
  position: relative;
}
.news-strip::before {
  content: ''; position: absolute; top: -20px; right: -20px;
  width: 100px; height: 100px; border-radius: 50%;
  background: rgba(240,165,0,.1);
}
.ns-badge {
  background: var(--red); color: var(--white); font-size: 12px; font-weight: 700;
  padding: 5px 12px; border-radius: 6px; white-space: nowrap; flex-shrink: 0;
}
.ns-text { flex: 1; font-size: .93em; opacity: .9; }
.ns-link { color: var(--gold2); font-weight: 700; font-size: 13px; white-space: nowrap; flex-shrink: 0; transition: .2s; }
.ns-link:hover { color: var(--white); }

/* ══ FEATURE SECTION ═════════════════════════════════ */
.feature-section {
  background: linear-gradient(135deg, var(--navy3), var(--navy));
  border-radius: 20px; padding: 48px 40px; margin-top: 48px; color: var(--white);
  position: relative; overflow: hidden;
}
.feature-section::before {
  content: ''; position: absolute; inset: 0; opacity: .04;
  background: repeating-linear-gradient(45deg, transparent, transparent 20px, rgba(255,255,255,.5) 20px, rgba(255,255,255,.5) 21px);
}
.feature-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 24px; margin-top: 32px; }
.feat-item {
  display: flex; align-items: flex-start; gap: 14px;
  padding: 20px; background: rgba(255,255,255,.06); border-radius: 12px;
  border: 1px solid rgba(255,255,255,.1); transition: .3s;
}
.feat-item:hover { background: rgba(255,255,255,.1); transform: translateX(4px); }
.feat-item i { font-size: 22px; color: var(--gold); margin-top: 2px; flex-shrink: 0; }
.feat-item h4 { font-family: var(--font2); font-weight: 700; margin-bottom: 4px; font-size: .95em; }
.feat-item p { font-size: .83em; opacity: .7; }

@media (max-width: 900px) {
  .stats-inner { grid-template-columns: repeat(2,1fr); }
  .info-grid { grid-template-columns: 1fr; }
  .feature-grid { grid-template-columns: 1fr; }
  .feature-section { padding: 32px 24px; }
}
@media (max-width: 480px) {
  .hero { padding: 60px 16px 80px; }
  .hero-btns { flex-direction: column; align-items: center; }
  .hbtn { width: 100%; justify-content: center; }
  .news-strip { flex-direction: column; text-align: center; }
}
</style>

<!-- HERO -->
<section class="hero">
  <div class="hero-particles" id="particles"></div>
  <div class="hero-glow"></div>
  <div style="position:relative">
    <div class="hero-logo fade-up"><img src="download.jpg" alt="โลโก้"></div>
    <h1 class="fade-up fade-up-1">ระบบสมาชิก <span class="gold-text">อวท.</span><br>วิทยาลัยพณิชยการบางนา</h1>
    <div class="hero-divider fade-up fade-up-2"></div>
    <p class="fade-up fade-up-2">องค์การนักวิชาชีพในอนาคตแห่งประเทศไทย<br>สถาบันการอาชีวศึกษากรุงเทพมหานคร</p>
    <div class="hero-btns fade-up fade-up-3">
      <a href="samak.html" class="hbtn hbtn-gold"><i class="fas fa-file-signature"></i>สมัครสมาชิก อวท.</a>
      <a href="kaosan.php" class="hbtn hbtn-outline"><i class="fas fa-newspaper"></i>ข่าวประชาสัมพันธ์</a>
    </div>
  </div>
</section>

<!-- STATS -->
<div class="stats-bar">
  <div class="stats-inner">
    <div class="stat-item fade-up fade-up-1">
      <i class="fas fa-users"></i>
      <div class="num">อวท.</div><div class="lbl">องค์การนักวิชาชีพ</div>
    </div>
    <div class="stat-item fade-up fade-up-2">
      <i class="fas fa-graduation-cap"></i>
      <div class="num">ปวช./ปวส.</div><div class="lbl">ระดับการศึกษา</div>
    </div>
    <div class="stat-item fade-up fade-up-3">
      <i class="fas fa-building"></i>
      <div class="num">บางนา</div><div class="lbl">กรุงเทพมหานคร</div>
    </div>
    <div class="stat-item fade-up fade-up-4">
      <i class="fas fa-star"></i>
      <div class="num">2513</div><div class="lbl">ก่อตั้งปี พ.ศ.</div>
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="wrap">
  <div class="news-strip fade-up">
    <span class="ns-badge"><i class="fas fa-bullhorn"></i> ข่าวด่วน</span>
    <span class="ns-text">เปิดรับสมัครสมาชิก อวท. ประจำปีการศึกษา 2568 – ตั้งแต่บัดนี้เป็นต้นไป</span>
    <a href="kaosan.php" class="ns-link">ดูข่าวทั้งหมด →</a>
  </div>

  <div class="sec-head fade-up">
    <h2>เกี่ยวกับ อวท.</h2>
    <div class="bar"></div>
    <p>องค์การนักวิชาชีพในอนาคตแห่งประเทศไทย วิทยาลัยพณิชยการบางนา</p>
  </div>

  <div class="info-grid">
    <div class="info-card fade-up fade-up-1">
      <div class="ic-icon ic-navy"><i class="fas fa-file-signature"></i></div>
      <h3>สมัครสมาชิก อวท.</h3>
      <p>กรอกใบสมัครเป็นสมาชิกองค์การนักวิชาชีพในอนาคตแห่งประเทศไทย ประจำปีการศึกษา 2568</p>
      <a href="samak.html" class="ic-link">สมัครเลย <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="info-card fade-up fade-up-2">
      <div class="ic-icon ic-red"><i class="fas fa-newspaper"></i></div>
      <h3>ข่าวประชาสัมพันธ์</h3>
      <p>ติดตามข่าวสาร กิจกรรม และประกาศต่าง ๆ ขององค์การนักวิชาชีพในอนาคตแห่งประเทศไทย</p>
      <a href="kaosan.php" class="ic-link">ดูข่าวทั้งหมด <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="info-card fade-up fade-up-3">
      <div class="ic-icon ic-gold"><i class="fas fa-list-ul"></i></div>
      <h3>รายชื่อสมาชิก</h3>
      <p>ตรวจสอบรายชื่อสมาชิก อวท. ที่ได้รับการอนุมัติ พร้อมข้อมูลสาขาวิชาและระดับชั้น</p>
      <?php if ($user): ?>
        <a href="members.php" class="ic-link">ดูรายชื่อ <i class="fas fa-arrow-right"></i></a>
      <?php else: ?>
        <a href="form-login.php" class="ic-link">เข้าสู่ระบบก่อน <i class="fas fa-lock"></i></a>
      <?php endif; ?>
    </div>
  </div>

  <div class="feature-section fade-up" style="margin-top:48px">
    <div style="text-align:center;position:relative">
      <p style="color:var(--gold);font-weight:700;font-size:13px;letter-spacing:.1em;text-transform:uppercase;margin-bottom:8px">WHY JOIN US</p>
      <h2 style="font-family:var(--font2);font-size:1.7em;font-weight:800">ทำไมต้องสมัครสมาชิก อวท.?</h2>
    </div>
    <div class="feature-grid">
      <div class="feat-item"><i class="fas fa-trophy"></i><div><h4>พัฒนาทักษะวิชาชีพ</h4><p>เสริมสร้างทักษะที่จำเป็นในการทำงานยุคใหม่</p></div></div>
      <div class="feat-item"><i class="fas fa-network-wired"></i><div><h4>สร้างเครือข่าย</h4><p>เชื่อมต่อกับนักเรียน นักศึกษา และผู้ประกอบการ</p></div></div>
      <div class="feat-item"><i class="fas fa-certificate"></i><div><h4>รับวุฒิบัตร</h4><p>ได้รับใบรับรองการเป็นสมาชิกที่เป็นที่ยอมรับ</p></div></div>
      <div class="feat-item"><i class="fas fa-medal"></i><div><h4>แข่งขันทักษะ</h4><p>ร่วมแข่งขันทักษะวิชาชีพทั้งระดับจังหวัดและประเทศ</p></div></div>
    </div>
  </div>
</div>

<?php include '_footer.php'; ?>

<script>
// Floating particles
(function() {
  const cont = document.getElementById('particles');
  for (let i = 0; i < 20; i++) {
    const s = document.createElement('span');
    s.style.cssText = `
      left: ${Math.random()*100}%;
      --delay: ${Math.random()*8}s;
      --dur: ${4 + Math.random()*6}s;
      --dx: ${(Math.random()-0.5)*60}px;
    `;
    cont.appendChild(s);
  }
})();

// Intersection observer for fade-up
const obs = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) e.target.style.animationPlayState = 'running'; });
}, { threshold: 0.15 });
document.querySelectorAll('.fade-up').forEach(el => {
  el.style.animationPlayState = 'paused';
  obs.observe(el);
});
</script>