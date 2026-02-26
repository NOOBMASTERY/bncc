<?php
require_once 'auth.php';
require_once 'db.php';
require_once 'config.php';
$pageTitle  = 'ข่าวประชาสัมพันธ์ – ' . SITE_NAME;
$activePage = 'news';

// ข้อมูล Mock — ใช้เมื่อ DB เชื่อมไม่ได้
$mockNews = [
    [
        'id_news'    => 0,
        'title'      => 'เปิดรับสมัครสมาชิก อวท. ประจำปีการศึกษา 2568',
        'content'    => 'องค์การนักวิชาชีพในอนาคตแห่งประเทศไทย วิทยาลัยพณิชยการบางนา เปิดรับสมัครสมาชิกใหม่แล้ววันนี้ นักเรียน-นักศึกษาทุกระดับชั้นสามารถสมัครได้ผ่านระบบออนไลน์ โดยไม่มีค่าใช้จ่าย',
        'image_url'  => '',
        'link_url'   => 'samak.html',
        'start_date' => '2025-05-01',
        'end_date'   => '2025-06-30',
        'created_at' => date('Y-m-d H:i:s'),
        'mock'       => true,
    ],
    [
        'id_news'    => 0,
        'title'      => 'ผลการประกวด/แข่งขันทักษะวิชาชีพ ระดับจังหวัด ปีการศึกษา 2567',
        'content'    => 'ขอแสดงความยินดีกับนักเรียน-นักศึกษาที่ได้รับรางวัลจากการแข่งขันทักษะวิชาชีพ ระดับจังหวัด ประจำปีการศึกษา 2567 สร้างชื่อเสียงให้กับวิทยาลัยพณิชยการบางนา',
        'image_url'  => '',
        'link_url'   => '',
        'start_date' => '',
        'end_date'   => '',
        'created_at' => date('Y-m-d H:i:s', strtotime('-7 days')),
        'mock'       => true,
    ],
    [
        'id_news'    => 0,
        'title'      => 'กำหนดการประชุมใหญ่สามัญ อวท. ปีการศึกษา 2568',
        'content'    => 'อวท. วิทยาลัยพณิชยการบางนา ขอเชิญสมาชิกทุกท่านเข้าร่วมประชุมใหญ่สามัญประจำปีการศึกษา 2568 เพื่อเลือกตั้งคณะกรรมการชุดใหม่',
        'image_url'  => '',
        'link_url'   => '',
        'start_date' => '',
        'end_date'   => '',
        'created_at' => date('Y-m-d H:i:s', strtotime('-14 days')),
        'mock'       => true,
    ],
    [
        'id_news'    => 0,
        'title'      => 'โครงการอบรมทักษะดิจิทัลสำหรับนักศึกษา ปี 2568',
        'content'    => 'วิทยาลัยพณิชยการบางนาจัดโครงการอบรมทักษะดิจิทัล เพื่อเตรียมความพร้อมนักศึกษาก้าวสู่โลกการทำงานในยุค 4.0',
        'image_url'  => '',
        'link_url'   => '',
        'start_date' => '',
        'end_date'   => '',
        'created_at' => date('Y-m-d H:i:s', strtotime('-21 days')),
        'mock'       => true,
    ],
];

// โหลดข่าวจาก DB ถ้าเชื่อมได้
$isMock   = false;
$newsList = [];

if ($pdo !== null) {
    try {
        $stmt     = $pdo->query('SELECT * FROM news WHERE is_active=1 ORDER BY created_at DESC');
        $newsList = $stmt->fetchAll();
    } catch (Exception $e) {
        $newsList = [];
    }
}

// ถ้า DB ไม่มีข้อมูล ใช้ Mock
if (empty($newsList)) {
    $newsList = $mockNews;
    $isMock   = true;
}

$featured = array_shift($newsList);
$restNews = $newsList;

function thaiDate(string $d): string {
    if (!$d) return '';
    $months = ['','ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.'];
    $clean = substr($d, 0, 10);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $clean)) return '';
    [$y, $m, $day] = explode('-', $clean);
    return (int)$day . ' ' . $months[(int)$m] . ' ' . ((int)$y + 543);
}

include '_header.php';
?>

<style>
.news-hero{
  background:linear-gradient(135deg,var(--navy3) 0%,var(--navy) 50%,var(--navy2) 100%);
  padding:52px 24px 64px;text-align:center;color:var(--white);position:relative;overflow:hidden;
}
.news-hero::before{
  content:'';position:absolute;inset:0;opacity:.04;
  background:repeating-linear-gradient(45deg,transparent,transparent 24px,rgba(255,255,255,.5) 24px,rgba(255,255,255,.5) 25px);
}
.news-hero::after{
  content:'';position:absolute;bottom:-2px;left:0;right:0;height:50px;
  background:var(--bg);clip-path:ellipse(55% 100% at 50% 100%);
}
.news-hero .hero-tag{
  display:inline-flex;align-items:center;gap:7px;position:relative;z-index:1;
  background:rgba(240,165,0,.18);border:1px solid rgba(240,165,0,.4);
  color:var(--gold2);padding:5px 14px;border-radius:20px;font-size:13px;font-weight:700;margin-bottom:14px;
}
.news-hero h1{font-family:var(--font2);font-size:clamp(1.6em,3vw,2.3em);font-weight:800;position:relative;z-index:1;}
.news-hero p{font-size:.88em;opacity:.7;margin-top:8px;position:relative;z-index:1;}

/* แจ้งเตือน mock / db error */
.db-notice{
  max-width:1200px;margin:18px auto 0;padding:0 20px;
}
.db-notice .notice-bar{
  display:flex;align-items:center;gap:10px;
  background:#fffbeb;border:1.5px solid #fbbf24;border-radius:10px;
  padding:10px 16px;font-size:13.5px;color:#92400e;font-weight:600;
}
.db-notice .notice-bar i{color:#f59e0b;font-size:15px;flex-shrink:0;}
.db-notice .notice-bar span{flex:1;}
.db-notice .notice-bar small{font-size:11.5px;opacity:.75;}

.nw{max-width:1200px;margin:0 auto;padding:36px 20px;}

/* Featured */
.featured{
  background:var(--white);border-radius:18px;
  box-shadow:0 10px 40px rgba(10,31,68,.18);
  overflow:hidden;display:grid;grid-template-columns:1fr 1fr;margin-bottom:44px;
  border:1.5px solid var(--border);transition:.3s;
}
.featured:hover{box-shadow:0 16px 50px rgba(10,31,68,.22);}
.feat-img{
  background:linear-gradient(135deg,var(--navy3),var(--navy));
  display:flex;align-items:center;justify-content:center;
  min-height:280px;position:relative;overflow:hidden;
}
.feat-img img{width:100%;height:100%;object-fit:cover;position:absolute;inset:0;transition:.4s;}
.featured:hover .feat-img img{transform:scale(1.04);}
.feat-img .no-img{color:rgba(255,255,255,.15);font-size:80px;}
.feat-img .feat-badge{
  position:absolute;top:14px;left:14px;z-index:2;
  background:var(--red);color:var(--white);padding:4px 12px;border-radius:6px;
  font-size:12px;font-weight:700;letter-spacing:.3px;
}
.feat-body{padding:36px;display:flex;flex-direction:column;justify-content:center;}
.feat-meta{display:flex;align-items:center;gap:10px;margin-bottom:16px;flex-wrap:wrap;}
.feat-meta .cat{
  background:rgba(10,31,68,.08);color:var(--navy);
  padding:3px 12px;border-radius:5px;font-size:12px;font-weight:700;
}
.feat-meta .date{font-size:12px;color:var(--muted);display:flex;align-items:center;gap:5px;}
.feat-body h2{
  font-family:var(--font2);font-size:1.4em;font-weight:800;color:var(--navy);
  line-height:1.35;margin-bottom:14px;
}
.feat-body p{color:var(--muted);font-size:.9em;line-height:1.75;flex:1;margin-bottom:20px;}
.btn-read{
  display:inline-flex;align-items:center;gap:8px;
  background:linear-gradient(135deg,var(--navy),var(--navy2));color:var(--white);
  padding:11px 24px;border-radius:10px;font-size:13.5px;font-weight:700;
  font-family:var(--font2);transition:.25s;align-self:flex-start;
  box-shadow:0 4px 14px rgba(10,31,68,.25);
}
.btn-read:hover{transform:translateY(-2px);box-shadow:0 8px 22px rgba(10,31,68,.35);}

/* Section header */
.sec-bar{display:flex;align-items:center;gap:12px;margin-bottom:22px;}
.sec-bar h3{font-family:var(--font2);font-size:1.15em;font-weight:800;color:var(--navy);}
.sec-bar .line{flex:1;height:2px;background:linear-gradient(90deg,var(--border),transparent);border-radius:1px;}

/* News grid */
.news-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-bottom:40px;}
.nc{
  background:var(--white);border-radius:16px;overflow:hidden;
  box-shadow:0 4px 24px rgba(10,31,68,.10);border:1.5px solid var(--border);
  transition:.3s;display:flex;flex-direction:column;
}
.nc:hover{transform:translateY(-6px);box-shadow:0 12px 36px rgba(10,31,68,.18);}

.nc-thumb{
  height:180px;background:linear-gradient(135deg,var(--navy),#1a3a70);
  position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center;
}
.nc-thumb img{width:100%;height:100%;object-fit:cover;transition:.35s;}
.nc:hover .nc-thumb img{transform:scale(1.07);}
.nc-thumb .nc-noimg{color:rgba(255,255,255,.15);font-size:52px;}
.nc-num{
  position:absolute;top:10px;right:10px;
  background:rgba(0,0,0,.35);backdrop-filter:blur(4px);
  color:rgba(255,255,255,.8);width:28px;height:28px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;
}
.nc-date-badge{
  position:absolute;bottom:10px;left:10px;
  background:var(--gold);color:var(--navy);
  padding:3px 10px;border-radius:5px;font-size:11.5px;font-weight:700;
}

.nc-body{padding:16px 18px;flex:1;display:flex;flex-direction:column;}
.nc-body h4{
  font-family:var(--font2);font-size:.97em;font-weight:700;color:var(--navy);
  line-height:1.4;margin-bottom:9px;
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
}
.nc-body p{
  font-size:.84em;color:var(--muted);line-height:1.65;flex:1;
  display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;
}
.nc-foot{
  display:flex;align-items:center;justify-content:space-between;
  padding:11px 18px;border-top:1px solid var(--border);background:#fafbff;
}
.nc-foot .cat-tag{font-size:11.5px;color:var(--muted);display:flex;align-items:center;gap:5px;}
.nc-foot a{
  font-size:12.5px;font-weight:700;color:var(--navy);
  display:flex;align-items:center;gap:4px;transition:.2s;
}
.nc-foot a:hover{color:var(--red);}

.empty-state{text-align:center;padding:60px;color:var(--muted);}
.empty-state i{font-size:52px;opacity:.2;display:block;margin-bottom:12px;}

/* stats bar */
.stats-bar{
  display:flex;gap:16px;flex-wrap:wrap;margin-bottom:32px;
}
.stat-pill{
  background:var(--white);border:1.5px solid var(--border);border-radius:12px;
  padding:12px 20px;display:flex;align-items:center;gap:10px;
  box-shadow:0 2px 10px rgba(10,31,68,.06);flex:1;min-width:140px;
}
.stat-pill i{font-size:20px;color:var(--navy);opacity:.7;}
.stat-pill .sv{font-family:var(--font2);font-size:1.5em;font-weight:800;color:var(--navy);}
.stat-pill .sl{font-size:12px;color:var(--muted);}

@media(max-width:900px){.news-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:680px){
  .featured{grid-template-columns:1fr;}
  .feat-img{min-height:200px;}
  .feat-body{padding:22px 20px;}
  .news-grid{grid-template-columns:1fr;}
  .stats-bar{gap:10px;}
}
</style>

<!-- HERO -->
<div class="news-hero">
  <div class="hero-tag"><i class="fas fa-newspaper"></i> ข่าวประชาสัมพันธ์</div>
  <h1>ข่าวสาร &amp; กิจกรรม</h1>
  <p><?= SITE_NAME ?></p>
</div>

<!-- แจ้งเตือนถ้าใช้ข้อมูล Mock -->
<?php if ($isMock): ?>
<div class="db-notice">
  <div class="notice-bar">
    <i class="fas fa-exclamation-triangle"></i>
    <span>
      <?php if ($db_error): ?>
        ไม่สามารถเชื่อมต่อฐานข้อมูลได้ — กำลังแสดงข้อมูลตัวอย่าง
        <small>(<?= htmlspecialchars($db_error) ?>)</small>
      <?php else: ?>
        ยังไม่มีข่าวในฐานข้อมูล — กำลังแสดงข้อมูลตัวอย่าง
      <?php endif; ?>
    </span>
  </div>
</div>
<?php endif; ?>

<!-- BREADCRUMB -->
<div class="breadcrumb">
  <div class="bc-inner">
    <a href="index.php"><i class="fas fa-home"></i> หน้าแรก</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>ข่าวประชาสัมพันธ์</span>
  </div>
</div>

<div class="nw">

  <!-- Stats bar -->
  <div class="stats-bar fade-up">
    <div class="stat-pill">
      <i class="fas fa-newspaper"></i>
      <div><div class="sv"><?= count($restNews) + ($featured ? 1 : 0) ?></div><div class="sl">ข่าวทั้งหมด</div></div>
    </div>
    <div class="stat-pill">
      <i class="fas fa-star"></i>
      <div><div class="sv"><?= $featured ? 1 : 0 ?></div><div class="sl">ข่าวเด่น</div></div>
    </div>
    <div class="stat-pill">
      <i class="fas fa-calendar-check"></i>
      <div><div class="sv"><?= date('d/m/') . (date('Y') + 543) ?></div><div class="sl">อัปเดตล่าสุด</div></div>
    </div>
  </div>

  <!-- Featured -->
  <?php if ($featured): ?>
  <div class="sec-bar">
    <h3><i class="fas fa-fire" style="color:var(--red)"></i> ข่าวเด่น</h3>
    <div class="line"></div>
  </div>
  <div class="featured fade-up">
    <div class="feat-img">
      <?php if (!empty($featured['image_url'])): ?>
        <img src="<?= htmlspecialchars($featured['image_url']) ?>" alt="">
      <?php else: ?>
        <i class="fas fa-newspaper no-img"></i>
      <?php endif; ?>
      <span class="feat-badge"><i class="fas fa-bolt"></i> ข่าวล่าสุด</span>
    </div>
    <div class="feat-body">
      <div class="feat-meta">
        <span class="cat"><i class="fas fa-tag"></i> ประชาสัมพันธ์</span>
        <span class="date">
          <i class="fas fa-calendar-alt"></i>
          <?= $featured['start_date'] ? thaiDate($featured['start_date']) : thaiDate($featured['created_at']) ?>
        </span>
      </div>
      <h2><?= htmlspecialchars($featured['title']) ?></h2>
      <p><?= nl2br(htmlspecialchars(mb_substr($featured['content'], 0, 220))) ?>...</p>
      <?php if (!empty($featured['link_url'])): ?>
        <a href="<?= htmlspecialchars($featured['link_url']) ?>" class="btn-read">
          อ่านเพิ่มเติม <i class="fas fa-arrow-right"></i>
        </a>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Grid -->
  <?php if (!empty($restNews)): ?>
  <div class="sec-bar">
    <h3><i class="fas fa-list-ul"></i> ข่าวทั้งหมด</h3>
    <div class="line"></div>
  </div>
  <div class="news-grid">
    <?php foreach ($restNews as $i => $n): ?>
    <div class="nc fade-up" style="animation-delay:<?= ($i % 3) * .1 ?>s">
      <div class="nc-thumb">
        <?php if (!empty($n['image_url'])): ?>
          <img src="<?= htmlspecialchars($n['image_url']) ?>" alt="">
        <?php else: ?>
          <i class="fas fa-newspaper nc-noimg"></i>
        <?php endif; ?>
        <span class="nc-num"><?= $i + 2 ?></span>
        <span class="nc-date-badge">
          <?= $n['start_date'] ? thaiDate($n['start_date']) : thaiDate($n['created_at']) ?>
        </span>
      </div>
      <div class="nc-body">
        <h4><?= htmlspecialchars($n['title']) ?></h4>
        <p><?= htmlspecialchars(mb_substr($n['content'], 0, 160)) ?></p>
      </div>
      <div class="nc-foot">
        <span class="cat-tag"><i class="fas fa-folder"></i> ประชาสัมพันธ์</span>
        <?php if (!empty($n['link_url'])): ?>
          <a href="<?= htmlspecialchars($n['link_url']) ?>">อ่านต่อ <i class="fas fa-chevron-right"></i></a>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php elseif (!$featured): ?>
    <div class="empty-state">
      <i class="fas fa-newspaper"></i>
      <p>ยังไม่มีข่าวในขณะนี้</p>
    </div>
  <?php endif; ?>

</div>

<?php include '_footer.php'; ?>