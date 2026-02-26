<?php
require_once 'auth.php';
require_once 'db.php';
require_once 'config.php';
requireLogin();
$pageTitle  = 'รายชื่อสมาชิก – ' . SITE_NAME;
$activePage = 'members';

$stmt    = $pdo->query('SELECT m.*,a.username_account,a.email_account FROM member m JOIN account a ON a.id_account=m.id_account WHERE m.status="approved" ORDER BY m.created_at DESC');
$members = $stmt->fetchAll();

include '_header.php';
?>

<style>
.page-banner{background:linear-gradient(135deg,var(--navy3) 0%,var(--navy) 50%,var(--navy2) 100%);}

.mw{max-width:1200px;margin:0 auto;padding:32px 20px;}

.toolbar{
  display:flex;align-items:center;justify-content:space-between;
  flex-wrap:wrap;gap:12px;margin-bottom:26px;
}
.count-pill{
  background:linear-gradient(135deg,var(--navy),var(--navy2));color:var(--white);
  padding:8px 18px;border-radius:20px;font-size:14px;font-weight:700;
  display:inline-flex;align-items:center;gap:7px;font-family:var(--font2);
}
.search-wrap{position:relative;}
.search-wrap input{
  padding:10px 38px 10px 14px;border-radius:10px;
  border:2px solid var(--border);font-size:14px;font-family:var(--font);
  outline:none;background:var(--white);width:240px;transition:.25s;
}
.search-wrap input:focus{border-color:var(--navy);width:280px;box-shadow:0 0 0 4px rgba(10,31,68,.06);}
.search-wrap i{position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--muted);}

.mem-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:18px;}

.mc{
  background:var(--white);border-radius:14px;overflow:hidden;
  box-shadow:var(--shadow);border:1.5px solid var(--border);
  transition:.3s;
  animation:fadeUp .5s ease both;
}
.mc:nth-child(1){animation-delay:.05s;}
.mc:nth-child(2){animation-delay:.1s;}
.mc:nth-child(3){animation-delay:.15s;}
.mc:nth-child(4){animation-delay:.2s;}
.mc:nth-child(5){animation-delay:.25s;}
.mc:nth-child(6){animation-delay:.3s;}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
.mc:hover{transform:translateY(-5px);box-shadow:var(--shadow2);}

.mc-top{
  background:linear-gradient(135deg,var(--navy3),var(--navy));
  padding:20px;display:flex;align-items:center;gap:14px;color:var(--white);
  position:relative;overflow:hidden;
}
.mc-top::after{
  content:'';position:absolute;top:-20px;right:-20px;
  width:80px;height:80px;border-radius:50%;background:rgba(240,165,0,.1);
}
.mc-avatar{
  width:50px;height:50px;border-radius:50%;flex-shrink:0;
  background:rgba(240,165,0,.2);border:2px solid rgba(240,165,0,.5);
  display:flex;align-items:center;justify-content:center;
  font-family:var(--font2);font-size:1.3em;font-weight:800;color:var(--gold2);
}
.mc-name{font-family:var(--font2);font-weight:700;font-size:.97em;line-height:1.3;}
.mc-class{font-size:11.5px;opacity:.7;margin-top:3px;}

.mc-body{padding:16px 18px;}
.mc-row{display:flex;align-items:flex-start;gap:10px;margin-bottom:9px;font-size:.86em;}
.mc-row i{color:var(--navy);width:15px;text-align:center;flex-shrink:0;margin-top:2px;font-size:12px;}
.mc-row span{color:var(--muted);}
.mc-row strong{color:var(--text);}

.mc-foot{
  padding:10px 18px;border-top:1px solid var(--border);
  display:flex;align-items:center;justify-content:space-between;
}
.badge-ok{
  background:#ecfdf5;color:#065f46;padding:4px 11px;
  border-radius:20px;font-size:12px;font-weight:700;
  display:inline-flex;align-items:center;gap:5px;
}
.mc-date{font-size:11.5px;color:var(--muted);}

.empty-state{text-align:center;padding:60px;color:var(--muted);}
.empty-state i{font-size:52px;opacity:.2;display:block;margin-bottom:12px;}

@media(max-width:600px){
  .mem-grid{grid-template-columns:1fr;}
  .search-wrap input{width:100%;}
  .toolbar{flex-direction:column;align-items:flex-start;}
}
</style>

<div class="page-banner">
  <h1 class="fade-up"><i class="fas fa-users"></i> รายชื่อสมาชิก อวท.</h1>
  <p class="fade-up fade-up-1">สมาชิกองค์การนักวิชาชีพในอนาคตแห่งประเทศไทย</p>
  <span class="accent-line"></span>
</div>

<div class="breadcrumb">
  <div class="bc-inner">
    <a href="index.php"><i class="fas fa-home"></i> หน้าแรก</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>รายชื่อสมาชิก</span>
  </div>
</div>

<div class="mw">
  <div class="toolbar">
    <span class="count-pill"><i class="fas fa-users"></i> สมาชิกทั้งหมด <?= count($members) ?> คน</span>
    <div class="search-wrap">
      <input type="text" id="search" placeholder="ค้นหาชื่อ สาขา ระดับชั้น..." oninput="filterCards()">
      <i class="fas fa-search"></i>
    </div>
  </div>

  <?php if (empty($members)): ?>
    <div class="empty-state">
      <i class="fas fa-user-slash"></i>
      <p>ยังไม่มีสมาชิกที่ได้รับการอนุมัติ</p>
    </div>
  <?php else: ?>
  <div class="mem-grid" id="grid">
    <?php foreach ($members as $m):
      $initial = mb_substr($m['fullname'], 0, 1);
    ?>
    <div class="mc" data-search="<?= htmlspecialchars(strtolower($m['prefix'].$m['fullname'].' '.$m['major'].' '.$m['class_level'])) ?>">
      <div class="mc-top">
        <div class="mc-avatar"><?= htmlspecialchars($initial) ?></div>
        <div>
          <div class="mc-name"><?= htmlspecialchars($m['prefix'].$m['fullname']) ?></div>
          <div class="mc-class"><i class="fas fa-graduation-cap"></i> ระดับ <?= htmlspecialchars($m['class_level']) ?></div>
        </div>
      </div>
      <div class="mc-body">
        <div class="mc-row"><i class="fas fa-book"></i><div><span>สาขาวิชา: </span><strong><?= htmlspecialchars($m['major']) ?></strong></div></div>
        <div class="mc-row"><i class="fas fa-tools"></i><div><span>สาขางาน: </span><strong><?= htmlspecialchars($m['major_work']) ?></strong></div></div>
        <?php if ($m['phone']): ?>
        <div class="mc-row"><i class="fas fa-phone"></i><div><strong><?= htmlspecialchars($m['phone']) ?></strong></div></div>
        <?php endif; ?>
      </div>
      <div class="mc-foot">
        <span class="badge-ok"><i class="fas fa-check-circle"></i> อนุมัติแล้ว</span>
        <span class="mc-date"><?= date('d/m/Y', strtotime($m['created_at'])) ?></span>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <p id="no-result" style="display:none;text-align:center;color:var(--muted);padding:40px;">ไม่พบสมาชิกที่ค้นหา</p>
  <?php endif; ?>
</div>

<script>
function filterCards() {
  const q = document.getElementById('search').value.toLowerCase();
  const cards = document.querySelectorAll('.mc');
  let found = 0;
  cards.forEach(c => {
    const show = c.dataset.search.includes(q);
    c.style.display = show ? '' : 'none';
    if (show) found++;
  });
  document.getElementById('no-result').style.display = found === 0 ? 'block' : 'none';
}
</script>

<?php include '_footer.php'; ?>