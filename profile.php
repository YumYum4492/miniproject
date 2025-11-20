<?php
session_start();
require_once 'connect.php';
mysqli_set_charset($con, 'utf8mb4');

// ต้องล็อกอินก่อน
if (empty($_SESSION['user_id'])) {
  header('Location: login.php'); exit;
}

// ดึงข้อมูลล่าสุดจาก DB
$sql  = "SELECT `Cus_ID`,`Username`,`FullName`,`Phone`,`role`,`created_at`,`avatar_path`
         FROM `customers` WHERE `Cus_ID`=? LIMIT 1";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

// ตัวอักษรแรกสำหรับ Avatar + path รูป
$avatarText = 'U';
$avatarPath = null;

if ($user) {
    if (!empty($user['FullName'])) {
        $avatarText = mb_strtoupper(mb_substr($user['FullName'], 0, 1, 'UTF-8'), 'UTF-8');
    } elseif (!empty($user['Username'])) {
        $avatarText = mb_strtoupper(mb_substr($user['Username'], 0, 1, 'UTF-8'), 'UTF-8');
    }

    $avatarPath = !empty($user['avatar_path']) ? $user['avatar_path'] : null;
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>โปรไฟล์ผู้ใช้ | ระบบจองล็อคสินค้า</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- THEME TECH + LAYOUT -->
  <style>
    :root{
      --bg-main:        #020617;
      --bg-main-soft:   #030712;
      --bg-card-soft:   rgba(15,23,42,0.92);
      --bg-chip:        rgba(15,23,42,.18);
      --bg-input:       #020617;

      --border-soft:    rgba(148,163,184,.25);
      --border-strong:  rgba(148,163,184,.5);

      --accent:         #6366f1;
      --accent-2:       #22c55e;
      --danger-deep:    #b91c1c;

      --text-main:      #e5e7eb;
      --text-muted:     #9ca3af;
      --text-soft:      #6b7280;
      --text-strong:    #f9fafb;

      --shadow-deep:    0 24px 60px rgba(15,23,42,.9);
      --radius-card:    24px;
      --radius-pill:    999px;
    }

    *{ box-sizing:border-box; }

    body{
      min-height:100vh;
      margin:0;
      font-family:'Prompt', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      background: radial-gradient(circle at top left, #4f46e5 0, #1e293b 40%, #020617 100%);
      color: var(--text-main);
      padding:24px;
      padding-top:88px; /* เว้นที่ให้ navbar fixed-top */
      display:flex;
      align-items:flex-start;
      justify-content:center;
    }

    /* NAVBAR TECH */
    .navbar-custom{
      background: radial-gradient(circle at top left, #0f172a 0, #020617 55%, #020617 100%);
      box-shadow:0 10px 30px rgba(15,23,42,.8);
      border-bottom:1px solid rgba(15,23,42,.9);
    }
    .navbar-custom .navbar-brand{
      font-weight:600;
      letter-spacing:.03em;
      color:var(--text-strong);
    }
    .navbar-custom .navbar-brand:hover{
      color:#c7d2fe;
    }
    .navbar-custom .nav-link{
      color:var(--text-muted);
      font-weight:400;
    }
    .navbar-custom .nav-link:hover,
    .navbar-custom .nav-link.active{
      color:#e5e7eb;
    }

    .btn-tech-primary{
      border-radius:var(--radius-pill);
      border:1px solid rgba(129,140,248,.8);
      background:linear-gradient(135deg,#6366f1,#4f46e5);
      color:var(--text-strong);
      font-size:.9rem;
      padding:.38rem 1.1rem;
      box-shadow:0 0 0 1px rgba(15,23,42,.6);
    }
    .btn-tech-primary:hover{
      filter:brightness(1.05);
      box-shadow:0 10px 30px rgba(79,70,229,.45);
      color:#fff;
    }

    .btn-tech-danger{
      border-radius:var(--radius-pill);
      border:1px solid rgba(248,113,113,.8);
      background:rgba(127,29,29,.5);
      color:#fee2e2;
      font-size:.9rem;
      padding:.38rem 1.1rem;
    }
    .btn-tech-danger:hover{
      background:var(--danger-deep);
      color:#fff;
    }

    /* PROFILE CARD */
    .profile-card{
      max-width: 960px;
      width: 100%;
      border-radius:var(--radius-card);
      overflow: hidden;
      border:1px solid rgba(148,163,184,.16);
      background:var(--bg-card-soft);
      backdrop-filter:blur(16px);
      color:var(--text-main);
      box-shadow:var(--shadow-deep);
    }

    .profile-header{
      position:relative;
      padding:24px 28px 72px;
      background: linear-gradient(135deg,var(--accent),var(--accent-2));
      color:var(--text-strong);
    }
    .profile-header::after{
      content:'';
      position:absolute; inset:0;
      background-image:
        radial-gradient(circle at 10% 20%, rgba(255,255,255,.25) 0, transparent 55%),
        radial-gradient(circle at 80% 10%, rgba(15,23,42,.35) 0, transparent 55%);
      mix-blend-mode:soft-light;
      opacity:.5;
      pointer-events:none;
    }

    .header-inner{
      position:relative;
      z-index:1;
    }

    .chip{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:2px 10px;
      border-radius:var(--radius-pill);
      background:var(--bg-chip);
      font-size:.8rem;
      font-weight:500;
      color:var(--text-strong);
    }
    .chip-dot{
      width:8px;height:8px;
      border-radius:50%;
      background:var(--accent-2);
      box-shadow:0 0 0 4px rgba(34,197,94,.35);
    }

    .profile-avatar-wrap{
      position:relative;
      margin-top:-52px;
      padding:0 28px 24px;
    }

    .profile-avatar{
      width:110px;height:110px;
      border-radius:999px;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:2.8rem;
      font-weight:700;
      color:var(--text-strong);
      background: radial-gradient(circle at 30% 0, var(--accent-2) 0, #16a34a 45%, #0f172a 100%);
      border:4px solid #020617;
      box-shadow:0 18px 40px rgba(15,23,42,.9);
    }

    .profile-body{
      padding:0 28px 24px;
    }

    .info-label{
      font-size:.8rem;
      text-transform:uppercase;
      letter-spacing:.06em;
      color:var(--text-soft);
      margin-bottom:4px;
    }
    .info-value{
      font-weight:500;
      color:var(--text-main);
      word-wrap:break-word;
    }

    .badge-id{
      font-size:.75rem;
      background:#020617;
      border-radius:var(--radius-pill);
      padding:2px 9px;
      border:1px solid var(--border-strong);
      color:var(--text-muted);
    }

    .role-badge{
      font-size:.8rem;
      padding:.18rem .6rem;
      border-radius:var(--radius-pill);
      text-transform:uppercase;
      letter-spacing:.04em;
      font-weight:600;
    }
    .role-admin{
      background:rgba(59,130,246,.12);
      color:#bfdbfe;
      border:1px solid rgba(59,130,246,.6);
    }
    .role-user{
      background:rgba(148,163,184,.12);
      color:#e5e7eb;
      border:1px solid rgba(148,163,184,.5);
    }

    .divider-dot{
      width:4px;
      height:4px;
      border-radius:50%;
      background:#6b7280;
      margin:0 10px;
    }

    .btn-soft{
      border-radius:999px;
      font-size:.9rem;
      padding:.45rem 1rem;
      border-width:1px;
    }
    .btn-soft-light{
      border-color:rgba(148,163,184,.5);
      color:#e5e7eb;
      background:rgba(15,23,42,.6);
    }
    .btn-soft-light:hover{
      background:rgba(31,41,55,.9);
      color:#f9fafb;
    }
    .btn-soft-danger{
      border-color:rgba(248,113,113,.45);
      background:rgba(127,29,29,.35);
      color:#fecaca;
    }
    .btn-soft-danger:hover{
      background:rgba(153,27,27,.8);
      color:#fee2e2;
    }

    .profile-help-text{
      color:var(--text-muted);
    }
    .profile-help-link{
      color:#c7d2fe;
      font-weight:500;
    }

    /* ---------- USER META (ใต้ Avatar) ---------- */
    .user-meta{
      min-width: 180px;
    }

    .user-name-main{
      font-size: 1.05rem;
      font-weight: 600;
      color: var(--text-strong);
    }

    .user-status-pill{
      font-size: .7rem;
      padding: 2px 8px;
      border-radius: 999px;
      text-transform: uppercase;
      letter-spacing: .08em;
      background: rgba(34,197,94,.12);
      color: #bbf7d0;
      border: 1px solid rgba(34,197,94,.55);
    }

    .user-handle{
      font-size: .9rem;
      font-weight: 500;
      background: linear-gradient(135deg, #a5b4fc, #22c55e);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .user-meta-row{
      font-size: .8rem;
    }

    .user-meta-label{
      text-transform: uppercase;
      letter-spacing: .08em;
      color: var(--text-soft);
    }

    .user-meta-value{
      color: var(--text-main);
      font-weight: 500;
    }

    /* รูปโปรไฟล์เป็นรูปภาพ */
    .avatar-img{
      width:100%;
      height:100%;
      border-radius:999px;
      object-fit:cover;
      display:block;
    }

    /* ปุ่มกล้องเปลี่ยนรูป */
    .avatar-change-btn{
      position:absolute;
      bottom:0;
      right:0;
      transform:translate(20%, 20%);
      width:32px;
      height:32px;
      border-radius:999px;
      border:1px solid rgba(15,23,42,.9);
      background:rgba(15,23,42,.9);
      color:#e5e7eb;
      font-size:16px;
      display:flex;
      align-items:center;
      justify-content:center;
      cursor:pointer;
      box-shadow:0 6px 18px rgba(15,23,42,.9);
      transition:.18s;
    }
    .avatar-change-btn:hover{
      background:#4f46e5;
      color:#fff;
      transform:translate(20%, 20%) scale(1.05);
    }
    /* ข้อความแนะนำรหัสผ่านใน Modal */
.pw-hint{
  display: block;
  margin-top: .25rem;
  font-size: .8rem;
  line-height: 1.4;
  color: #c7d2fe;       /* ฟ้าอ่อน อ่านง่ายบนพื้นดำ */
  opacity: 0.95;
}
.form-control::placeholder {
  color: #9ca3af;
  opacity: .9;
}



    @media (max-width: 768px){
      body{
        padding:16px;
        padding-top:88px;
      }
      .profile-body{
        padding:0 20px 20px;
      }
      .profile-header{
        padding:18px 20px 68px;
      }
      .profile-avatar-wrap{
        padding:0 20px 20px;
      }
      .profile-avatar{
        width:94px;
        height:94px;
        font-size:2.2rem;
      }
    }
  </style>
</head>

<body>

<!-- NAVBAR ด้านบน -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
  <div class="container-fluid px-4">
    <a class="navbar-brand" href="index.php">
      ระบบจองล็อคสินค้า
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">

      <!-- ⭐️ ตรงนี้คือส่วนที่คุณแทนที่ใหม่ ⭐️ -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
              <a class="nav-link" href="index.php">หน้าหลัก</a>
          </li>

          <!-- เมนูเฉพาะ ADMIN -->
          <?php if (!empty($user) && $user['role'] === 'admin'): ?>
              <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle text-info" href="#" id="adminMenu" role="button" data-bs-toggle="dropdown">
    🛡️ ผู้ดูแลระบบ
  </a>
  <ul class="dropdown-menu dropdown-menu-dark shadow">
    <li><a class="dropdown-item" href="admin_users.php">👥 จัดการผู้ใช้</a></li>
  </ul>
</li>


          <?php endif; ?>
      </ul>
      <!-- ⭐️ จบส่วนเมนู admin ⭐️ -->

      <div class="d-flex align-items-center gap-2">
        <?php if ($user): ?>
          <span class="text-light small d-none d-md-inline">
            <?php echo htmlspecialchars($user['Username']); ?>
          </span>
        <?php endif; ?>

        <button type="button" class="btn btn-tech-primary" id="btnProfile">
          โปรไฟล์ของฉัน
        </button>

        <a href="logout.php" class="btn btn-tech-danger">
          ออกจากระบบ
        </a>
      </div>
    </div>
  </div>
</nav>


<!-- การ์ดโปรไฟล์ (ซ่อนตอนเริ่ม) -->
<div id="profileCard" class="profile-card d-none">
  <!-- Header -->
  <div class="profile-header">
    <div class="header-inner d-flex justify-content-between align-items-start gap-3">
      <div>
        <div class="chip mb-2">
          <span class="chip-dot"></span>
          <span>บัญชีของฉัน</span>
        </div>
        <h3 class="mb-1 fw-semibold">
          <?php echo $user ? htmlspecialchars($user['FullName'] ?: $user['Username']) : 'โปรไฟล์ผู้ใช้'; ?>
        </h3>
        <div class="d-flex flex-wrap align-items-center small">
          <span class="me-2">ยินดีต้อนรับกลับมา 🎉</span>
        </div>
      </div>

      <div class="text-end">
        <?php if ($user): ?>
          <span class="badge-id">ID : <?php echo (int)$user['Cus_ID']; ?></span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Avatar + Actions -->
  <div class="profile-avatar-wrap d-flex justify-content-between align-items-end flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3 position-relative">
      <!-- ฟอร์มอัปโหลดรูป -->
      <form id="avatarForm" action="upload_avatar.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="avatar" id="avatarInput" class="d-none" accept="image/*"
               onchange="document.getElementById('avatarForm').submit();">

        <div class="profile-avatar position-relative">
          <?php if (!empty($avatarPath)): ?>
            <img src="<?php echo htmlspecialchars($avatarPath); ?>" alt="avatar" class="avatar-img">
          <?php else: ?>
            <?php echo htmlspecialchars($avatarText); ?>
          <?php endif; ?>

          <button type="button" class="avatar-change-btn"
                  onclick="document.getElementById('avatarInput').click();">
            &#128247;
          </button>
        </div>
      </form>

      <?php if ($user): ?>
        <div class="user-meta">
          <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <span class="user-name-main">
              <?php echo htmlspecialchars($user['FullName'] ?: $user['Username']); ?>
            </span>
            <span class="user-status-pill">ACTIVE</span>
          </div>

          <div class="user-handle">
            @<?php echo htmlspecialchars($user['Username']); ?>
          </div>

          <div class="d-flex flex-wrap align-items-center gap-2 mt-1 user-meta-row">
            <span class="user-meta-label">สมัครเมื่อ</span>
            <span class="divider-dot"></span>
            <span class="user-meta-value">
              <?php echo htmlspecialchars($user['created_at']); ?>
            </span>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <div class="d-flex gap-2">
      <a href="index.php" class="btn btn-soft btn-soft-light">
        หน้าแรก
      </a>
      <a href="logout.php" class="btn btn-soft btn-soft-danger">
        ออกจากระบบ
      </a>
    </div>
  </div>

  <!-- Body -->
  <div class="profile-body">
    <?php if ($user): ?>
      <div class="row g-3">
        <div class="col-md-6">
          <div class="info-label">ชื่อ-นามสกุล</div>
          <div class="info-value">
            <?php echo htmlspecialchars($user['FullName']); ?>
          </div>
        </div>

        <div class="col-md-6">
          <div class="info-label">เบอร์โทรศัพท์</div>
          <div class="info-value">
            <?php echo htmlspecialchars($user['Phone']); ?>
          </div>
        </div>

        <div class="col-md-6">
          <div class="info-label">สิทธิ์การใช้งาน</div>
          <div class="d-flex align-items-center gap-2">
            <?php
              $role = $user['role'];
              $roleClass = ($role === 'admin') ? 'role-admin' : 'role-user';
              $roleText = ($role === 'admin') ? 'ผู้ดูแลระบบ' : 'ผู้ใช้งานทั่วไป';
            ?>
            <span class="role-badge <?php echo $roleClass; ?>">
              <?php echo htmlspecialchars($roleText); ?>
            </span>
          </div>
        </div>

        <div class="col-md-6">
          <div class="info-label">ชื่อในระบบ (USERNAME)</div>
          <div class="info-value">
            <?php echo htmlspecialchars($user['Username']); ?>
          </div>
        </div>
      </div>

      <hr class="border-secondary border-opacity-25 my-4">

      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="small profile-help-text">
          มีปัญหาเกี่ยวกับบัญชีของคุณ?
          <span class="profile-help-link"> ติดต่อผู้ดูแลระบบได้ตลอดเวลา</span>
        </div>

        <!-- ปุ่มเปิด Modal เปลี่ยนรหัสผ่าน -->
        <button type="button"
                class="btn btn-soft btn-soft-light btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#changePasswordModal">
          เปลี่ยนรหัสผ่าน
        </button>
      </div>

    <?php else: ?>
      <div class="alert alert-danger mb-0 mt-2">
        ไม่พบข้อมูลผู้ใช้ กรุณาเข้าสู่ระบบใหม่อีกครั้ง
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal เปลี่ยนรหัสผ่าน (อยู่นอกการ์ด) -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background:#020617;border-radius:20px;border:1px solid rgba(148,163,184,.4);color:#e5e7eb;">
      <div class="modal-header border-0">
        <h5 class="modal-title">เปลี่ยนรหัสผ่าน</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="change_password.php" method="POST" id="changePasswordForm">
        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label">รหัสผ่านเดิม</label>
            <input type="password" name="current_password" class="form-control" required placeholder="รหัสผ่านปัจจุบันของคุณ">
          </div>

          <div class="mb-3">
            <label class="form-label">รหัสผ่านใหม่</label>
            <input type="password" name="new_password" class="form-control" required placeholder="อย่างน้อย 6 ตัวอักษร">
          </div>

          <div class="mb-2">
            <label class="form-label">ยืนยันรหัสผ่านใหม่</label>
            <input type="password" 
       name="confirm_password" 
       class="form-control" 
       required 
       placeholder="พิมพ์รหัสผ่านใหม่อีกครั้ง">
          </div>

          <small class="pw-hint">
  เพื่อความปลอดภัย แนะนำให้ใช้ตัวอักษรพิมพ์เล็ก พิมพ์ใหญ่ ตัวเลข และสัญลักษณ์ร่วมกัน
</small>

        </div>

        <div class="modal-footer border-0">
          <button type="button" class="btn btn-soft btn-soft-light" data-bs-dismiss="modal">ยกเลิก</button>
          <button type="submit" class="btn btn-soft btn-soft-danger">บันทึกการเปลี่ยนแปลง</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const btnProfile = document.getElementById('btnProfile');
    const card       = document.getElementById('profileCard');

    if (btnProfile && card) {
      btnProfile.addEventListener('click', function () {
        card.classList.toggle('d-none');
        if (!card.classList.contains('d-none')) {
          card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    }

    const changeForm = document.getElementById('changePasswordForm');
    if (changeForm) {
      changeForm.addEventListener('submit', function(e){
        const newPw = this.new_password.value.trim();
        const cPw   = this.confirm_password.value.trim();

        if (newPw.length < 6) {
          e.preventDefault();
          alert('รหัสผ่านใหม่ควรมีอย่างน้อย 6 ตัวอักษร');
          return;
        }
        if (newPw !== cPw) {
          e.preventDefault();
          alert('รหัสผ่านใหม่และยืนยันรหัสผ่านไม่ตรงกัน');
          return;
        }
      });
    }
  });
</script>

</body>
</html>
