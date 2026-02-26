<?php
require_once 'auth.php';
require_once 'db.php';
require_once 'config.php';
requireLogin('admin');
$pageTitle  = 'จัดการระบบ – ' . SITE_NAME;
$activePage = 'admin';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $id  = (int)($_POST['id'] ?? 0);
    $act = $_POST['action'];
    if (in_array($act, ['approved','rejected','pending']) && $id > 0) {
        $pdo->prepare('UPDATE member SET status=? WHERE id_member=?')->execute([$act, $id]);
    }
    if ($act === 'delete_member' && $id > 0) {
        $pdo->prepare('DELETE FROM member WHERE id_member=?')->execute([$id]);
    }
    header('Location: admin.php?tab=members');
    exit;
}

// Handle news
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['news_action'])) {
    $na = $_POST['news_action'];
    if ($na === 'add') {
        $pdo->prepare('INSERT INTO news (title,content,image_url,link_url,start_date,end_date,is_active,created_by) VALUES (?,?,?,?,?,?,1,?)')
            ->execute([
                trim($_POST['title'] ?? ''),
                trim($_POST['content'] ?? ''),
                trim($_POST['image_url'] ?? ''),
                trim($_POST['link_url'] ?? ''),
                $_POST['start_date'] ?: null,
                $_POST['end_date'] ?: null,
                $_SESSION['id_account'],
            ]);
    } elseif ($na === 'delete') {
        $pdo->prepare('DELETE FROM news WHERE id_news=?')->execute([(int)$_POST['news_id']]);
    } elseif ($na === 'toggle') {
        $pdo->prepare('UPDATE news SET is_active = 1-is_active WHERE id_news=?')->execute([(int)$_POST['news_id']]);
    }
    header('Location: admin.php?tab=news');
    exit;
}

$tab = $_GET['tab'] ?? 'overview';

// Stats
$totalMembers  = $pdo->query('SELECT COUNT(*) FROM member')->fetchColumn();
$pendingCount  = $pdo->query('SELECT COUNT(*) FROM member WHERE status="pending"')->fetchColumn();
$approvedCount = $pdo->query('SELECT COUNT(*) FROM member WHERE status="approved"')->fetchColumn();
$totalAccounts = $pdo->query('SELECT COUNT(*) FROM account')->fetchColumn();
$totalNews     = $pdo->query('SELECT COUNT(*) FROM news')->fetchColumn();

// Data
$members = $pdo->query('SELECT m.*,a.username_account,a.email_account FROM member m JOIN account a ON a.id_account=m.id_account ORDER BY m.created_at DESC')->fetchAll();
$newsList = $pdo->query('SELECT n.*,a.username_account FROM news n JOIN account a ON a.id_account=n.created_by ORDER BY n.created_at DESC')->fetchAll();

include '_header.php';
?>

<style>
.page-banner{background:linear-gradient(135deg,var(--navy3) 0%,var(--navy) 50%,var(--navy2) 100%);}

.aw{max-width:1280px;margin:0 auto;padding:28px 20px;}

/* Tab nav */
.tab-nav{
  display:flex;gap:6px;margin-bottom:28px;flex-wrap:wrap;
  background:var(--white);padding:6px;border-radius:12px;
  box-shadow:var(--shadow);border:1px solid var(--border);
  width:fit-content;
}
.tab-btn{
  padding:9px 20px;border-radius:8px;font-size:13.5px;font-weight:700;
  color:var(--muted);border:none;background:none;cursor:pointer;
  display:flex;align-items:center;gap:7px;transition:.2s;font-family:var(--font);
}
.tab-btn:hover{color:var(--navy);background:rgba(10,31,68,.06);}
.tab-btn.active{background:var(--navy);color:var(--white);}
.tab-btn .badge{
  background:var(--red);color:var(--white);
  font-size:10px;padding:1px 6px;border-radius:8px;font-weight:700;
}

/* Stat cards */
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px;}
.sc{
  background:var(--white);border-radius:14px;padding:22px 20px;
  box-shadow:var(--shadow);border:1.5px solid var(--border);
  display:flex;align-items:center;gap:14px;transition:.25s;
}
.sc:hover{transform:translateY(-3px);box-shadow:var(--shadow2);}
.sc-icon{
  width:50px;height:50px;border-radius:12px;flex-shrink:0;
  display:flex;align-items:center;justify-content:center;font-size:22px;
}
.sc-navy{background:rgba(10,31,68,.1);color:var(--navy);}
.sc-red{background:rgba(192,57,43,.1);color:var(--red);}
.sc-gold{background:rgba(240,165,0,.14);color:#a07000;}
.sc-green{background:#ecfdf5;color:#065f46;}
.sc-num{font-family:var(--font2);font-size:1.8em;font-weight:800;color:var(--navy);line-height:1;}
.sc-lbl{font-size:12.5px;color:var(--muted);margin-top:4px;}

/* Table */
.tcard{background:var(--white);border-radius:14px;box-shadow:var(--shadow);border:1.5px solid var(--border);overflow:hidden;margin-bottom:24px;}
.tcard-head{padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;}
.tcard-head h3{font-family:var(--font2);font-size:1.05em;font-weight:700;color:var(--navy);}
.t-search{position:relative;}
.t-search input{padding:8px 32px 8px 12px;border:1.5px solid var(--border);border-radius:8px;font-size:13px;outline:none;width:200px;transition:.2s;font-family:var(--font);}
.t-search input:focus{border-color:var(--navy);width:240px;}
.t-search i{position:absolute;right:10px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:13px;}

table{width:100%;border-collapse:collapse;}
th{background:rgba(10,31,68,.04);padding:12px 16px;text-align:left;font-size:12.5px;font-weight:700;color:var(--muted);border-bottom:1px solid var(--border);}
td{padding:13px 16px;font-size:13.5px;border-bottom:1px solid var(--border);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:rgba(10,31,68,.02);}

.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700;}
.badge-pending{background:#fef9c3;color:#854d0e;}
.badge-approved{background:#dcfce7;color:#166534;}
.badge-rejected{background:#fee2e2;color:#991b1b;}

.action-btns{display:flex;gap:6px;flex-wrap:wrap;}
.btn-sm{
  padding:5px 12px;border-radius:7px;font-size:12px;font-weight:700;border:none;cursor:pointer;
  display:inline-flex;align-items:center;gap:4px;transition:.2s;font-family:var(--font);
}
.btn-approve{background:#dcfce7;color:#166534;}
.btn-approve:hover{background:#22c55e;color:var(--white);}
.btn-reject{background:#fee2e2;color:#991b1b;}
.btn-reject:hover{background:var(--red);color:var(--white);}
.btn-delete{background:#f1f5f9;color:var(--muted);}
.btn-delete:hover{background:#ef4444;color:var(--white);}
.btn-toggle{background:rgba(10,31,68,.06);color:var(--navy);}
.btn-toggle:hover{background:var(--navy);color:var(--white);}

/* News form */
.news-form{
  background:var(--white);border-radius:14px;padding:26px;
  box-shadow:var(--shadow);border:1.5px solid var(--border);margin-bottom:24px;
}
.news-form h3{font-family:var(--font2);font-size:1em;font-weight:700;color:var(--navy);margin-bottom:18px;}
.f2{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.fw{margin-bottom:14px;}
.fw label{display:block;font-size:12.5px;font-weight:700;color:#374151;margin-bottom:5px;}
.fw input,.fw textarea,.fw select{
  width:100%;padding:10px 12px;border:2px solid var(--border);border-radius:9px;
  font-size:13.5px;font-family:var(--font);outline:none;background:#fafbff;transition:.2s;
}
.fw input:focus,.fw textarea:focus{border-color:var(--navy);box-shadow:0 0 0 3px rgba(10,31,68,.07);}
.fw textarea{resize:vertical;min-height:80px;}
.btn-primary{
  padding:10px 24px;background:linear-gradient(135deg,var(--navy),var(--navy2));
  color:var(--white);border:none;border-radius:9px;font-size:13.5px;font-weight:700;
  cursor:pointer;display:inline-flex;align-items:center;gap:7px;transition:.2s;font-family:var(--font2);
}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(10,31,68,.3);}

@media(max-width:900px){.stat-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:600px){
  .stat-grid{grid-template-columns:1fr 1fr;}
  .f2{grid-template-columns:1fr;}
  .tab-nav{gap:4px;}
  .tab-btn{padding:8px 12px;font-size:12px;}
  table{display:block;overflow-x:auto;}
}
</style>

<div class="page-banner">
  <h1><i class="fas fa-cog"></i> จัดการระบบ Admin</h1>
  <p>ระบบบริหารจัดการ <?= SITE_NAME ?></p>
  <span class="accent-line"></span>
</div>

<div class="aw">
  <!-- Tab Nav -->
  <div class="tab-nav">
    <button class="tab-btn <?= $tab==='overview'?'active':'' ?>" onclick="location='admin.php?tab=overview'">
      <i class="fas fa-tachometer-alt"></i> ภาพรวม
    </button>
    <button class="tab-btn <?= $tab==='members'?'active':'' ?>" onclick="location='admin.php?tab=members'">
      <i class="fas fa-users"></i> สมาชิก
      <?php if ($pendingCount > 0): ?><span class="badge"><?= $pendingCount ?></span><?php endif; ?>
    </button>
    <button class="tab-btn <?= $tab==='news'?'active':'' ?>" onclick="location='admin.php?tab=news'">
      <i class="fas fa-newspaper"></i> ข่าวสาร
    </button>
    <button class="tab-btn <?= $tab==='accounts'?'active':'' ?>" onclick="location='admin.php?tab=accounts'">
      <i class="fas fa-user-cog"></i> บัญชีผู้ใช้
    </button>
  </div>

  <!-- OVERVIEW -->
  <?php if ($tab === 'overview'): ?>
  <div class="stat-grid">
    <div class="sc fade-up fade-up-1">
      <div class="sc-icon sc-navy"><i class="fas fa-users"></i></div>
      <div><div class="sc-num"><?= $totalMembers ?></div><div class="sc-lbl">สมาชิกทั้งหมด</div></div>
    </div>
    <div class="sc fade-up fade-up-2">
      <div class="sc-icon sc-red"><i class="fas fa-clock"></i></div>
      <div><div class="sc-num"><?= $pendingCount ?></div><div class="sc-lbl">รอการอนุมัติ</div></div>
    </div>
    <div class="sc fade-up fade-up-3">
      <div class="sc-icon sc-green"><i class="fas fa-check-circle"></i></div>
      <div><div class="sc-num"><?= $approvedCount ?></div><div class="sc-lbl">อนุมัติแล้ว</div></div>
    </div>
    <div class="sc fade-up fade-up-4">
      <div class="sc-icon sc-gold"><i class="fas fa-newspaper"></i></div>
      <div><div class="sc-num"><?= $totalNews ?></div><div class="sc-lbl">ข่าวทั้งหมด</div></div>
    </div>
  </div>

  <!-- Quick pending -->
  <?php if ($pendingCount > 0):
    $pending = array_filter($members, fn($m) => $m['status'] === 'pending');
  ?>
  <div class="tcard fade-up">
    <div class="tcard-head"><h3><i class="fas fa-exclamation-circle" style="color:var(--red)"></i> รายการรอการอนุมัติ (<?= $pendingCount ?>)</h3></div>
    <table>
      <tr><th>ชื่อ-สกุล</th><th>สาขา</th><th>ระดับ</th><th>วันที่สมัคร</th><th>การดำเนินการ</th></tr>
      <?php foreach ($pending as $m): ?>
      <tr>
        <td><strong><?= htmlspecialchars($m['prefix'].$m['fullname']) ?></strong></td>
        <td><?= htmlspecialchars($m['major']) ?></td>
        <td><?= htmlspecialchars($m['class_level']) ?></td>
        <td><?= date('d/m/Y', strtotime($m['created_at'])) ?></td>
        <td>
          <div class="action-btns">
            <form method="POST" style="display:inline">
              <input type="hidden" name="id" value="<?= $m['id_member'] ?>">
              <input type="hidden" name="action" value="approved">
              <button type="submit" class="btn-sm btn-approve"><i class="fas fa-check"></i> อนุมัติ</button>
            </form>
            <form method="POST" style="display:inline">
              <input type="hidden" name="id" value="<?= $m['id_member'] ?>">
              <input type="hidden" name="action" value="rejected">
              <button type="submit" class="btn-sm btn-reject"><i class="fas fa-times"></i> ปฏิเสธ</button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
  <?php endif; ?>

  <!-- MEMBERS TAB -->
  <?php elseif ($tab === 'members'): ?>
  <div class="tcard fade-up">
    <div class="tcard-head">
      <h3><i class="fas fa-users"></i> รายชื่อสมาชิกทั้งหมด (<?= count($members) ?>)</h3>
      <div class="t-search"><input type="text" id="mSearch" placeholder="ค้นหา..." oninput="filterTable('mTable','mSearch')"><i class="fas fa-search"></i></div>
    </div>
    <table id="mTable">
      <tr><th>ชื่อ-สกุล</th><th>สาขา</th><th>ระดับ</th><th>อีเมล</th><th>สถานะ</th><th>การดำเนินการ</th></tr>
      <?php foreach ($members as $m): ?>
      <tr>
        <td><strong><?= htmlspecialchars($m['prefix'].$m['fullname']) ?></strong></td>
        <td><?= htmlspecialchars($m['major']) ?></td>
        <td><?= htmlspecialchars($m['class_level']) ?></td>
        <td style="font-size:12px"><?= htmlspecialchars($m['email_account']) ?></td>
        <td>
          <span class="badge badge-<?= $m['status'] ?>">
            <?= ['pending'=>'รอ','approved'=>'อนุมัติ','rejected'=>'ปฏิเสธ'][$m['status']] ?? $m['status'] ?>
          </span>
        </td>
        <td>
          <div class="action-btns">
            <?php if ($m['status'] !== 'approved'): ?>
            <form method="POST" style="display:inline">
              <input type="hidden" name="id" value="<?= $m['id_member'] ?>">
              <input type="hidden" name="action" value="approved">
              <button class="btn-sm btn-approve"><i class="fas fa-check"></i></button>
            </form>
            <?php endif; ?>
            <?php if ($m['status'] !== 'rejected'): ?>
            <form method="POST" style="display:inline">
              <input type="hidden" name="id" value="<?= $m['id_member'] ?>">
              <input type="hidden" name="action" value="rejected">
              <button class="btn-sm btn-reject"><i class="fas fa-times"></i></button>
            </form>
            <?php endif; ?>
            <form method="POST" style="display:inline" onsubmit="return confirm('ลบสมาชิกนี้?')">
              <input type="hidden" name="id" value="<?= $m['id_member'] ?>">
              <input type="hidden" name="action" value="delete_member">
              <button class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <!-- NEWS TAB -->
  <?php elseif ($tab === 'news'): ?>
  <div class="news-form fade-up">
    <h3><i class="fas fa-plus-circle"></i> เพิ่มข่าวใหม่</h3>
    <form method="POST">
      <input type="hidden" name="news_action" value="add">
      <div class="fw"><label>หัวข้อข่าว *</label><input type="text" name="title" required placeholder="ระบุหัวข้อข่าว..."></div>
      <div class="fw"><label>เนื้อหา *</label><textarea name="content" required placeholder="เนื้อหาข่าว..."></textarea></div>
      <div class="f2">
        <div class="fw"><label>URL รูปภาพ</label><input type="text" name="image_url" placeholder="https://..."></div>
        <div class="fw"><label>ลิงก์อ่านเพิ่มเติม</label><input type="text" name="link_url" placeholder="https://..."></div>
        <div class="fw"><label>วันเริ่ม</label><input type="date" name="start_date"></div>
        <div class="fw"><label>วันสิ้นสุด</label><input type="date" name="end_date"></div>
      </div>
      <button type="submit" class="btn-primary"><i class="fas fa-plus"></i> เพิ่มข่าว</button>
    </form>
  </div>

  <div class="tcard fade-up">
    <div class="tcard-head"><h3><i class="fas fa-newspaper"></i> รายการข่าวทั้งหมด</h3></div>
    <table>
      <tr><th>หัวข้อข่าว</th><th>สร้างโดย</th><th>วันที่</th><th>สถานะ</th><th>จัดการ</th></tr>
      <?php foreach ($newsList as $n): ?>
      <tr>
        <td><strong><?= htmlspecialchars(mb_substr($n['title'],0,60)) ?></strong></td>
        <td><?= htmlspecialchars($n['username_account']) ?></td>
        <td><?= date('d/m/Y', strtotime($n['created_at'])) ?></td>
        <td><span class="badge <?= $n['is_active']?'badge-approved':'badge-rejected' ?>"><?= $n['is_active']?'เผยแพร่':'ปิด' ?></span></td>
        <td>
          <div class="action-btns">
            <form method="POST" style="display:inline">
              <input type="hidden" name="news_action" value="toggle">
              <input type="hidden" name="news_id" value="<?= $n['id_news'] ?>">
              <button class="btn-sm btn-toggle"><i class="fas fa-eye"></i> <?= $n['is_active']?'ซ่อน':'แสดง' ?></button>
            </form>
            <form method="POST" style="display:inline" onsubmit="return confirm('ลบข่าวนี้?')">
              <input type="hidden" name="news_action" value="delete">
              <input type="hidden" name="news_id" value="<?= $n['id_news'] ?>">
              <button class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <!-- ACCOUNTS TAB -->
  <?php elseif ($tab === 'accounts'):
    $accounts = $pdo->query('SELECT * FROM account ORDER BY created_at DESC')->fetchAll();
  ?>
  <div class="tcard fade-up">
    <div class="tcard-head">
      <h3><i class="fas fa-user-cog"></i> บัญชีผู้ใช้ทั้งหมด (<?= count($accounts) ?>)</h3>
      <div class="t-search"><input type="text" id="aSearch" placeholder="ค้นหา..." oninput="filterTable('aTable','aSearch')"><i class="fas fa-search"></i></div>
    </div>
    <table id="aTable">
      <tr><th>ชื่อผู้ใช้</th><th>อีเมล</th><th>สิทธิ์</th><th>ล็อกอิน</th><th>วันที่สมัคร</th></tr>
      <?php foreach ($accounts as $a): ?>
      <tr>
        <td><strong><?= htmlspecialchars($a['username_account']) ?></strong></td>
        <td><?= htmlspecialchars($a['email_account']) ?></td>
        <td><span class="badge <?= $a['role_account']==='admin'?'badge-approved':'badge-pending' ?>"><?= $a['role_account'] ?></span></td>
        <td><?= (int)$a['login_count_account'] ?> ครั้ง</td>
        <td><?= date('d/m/Y', strtotime($a['created_at'])) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
  <?php endif; ?>
</div>

<script>
function filterTable(tableId, inputId) {
  const q = document.getElementById(inputId).value.toLowerCase();
  document.querySelectorAll('#' + tableId + ' tr:not(:first-child)').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}
</script>

<?php include '_footer.php'; ?>