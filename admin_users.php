<?php
// admin_users.php
session_start();
require_once 'connect.php';
mysqli_set_charset($con, 'utf8mb4');

/* ---------- ต้องล็อกอิน + ต้องเป็น admin ---------- */
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$sql  = "SELECT * FROM customers WHERE Cus_ID = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$res  = mysqli_stmt_get_result($stmt);
$me   = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$me || $me['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

/* ---------- ฟังก์ชันช่วย redirect พร้อมข้อความ ---------- */
function redirect_with_msg($msg) {
    header('Location: admin_users.php?msg=' . urlencode($msg));
    exit;
}

/* ---------- จัดการ action จากฟอร์ม / ลิงก์ ---------- */

// อัปเดตข้อมูลผู้ใช้ (ชื่อ, เบอร์, role)
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['action']) &&
    $_POST['action'] === 'update_user'
) {
    $id       = (int)$_POST['Cus_ID'];
    $fullname = trim($_POST['FullName']);
    $phone    = trim($_POST['Phone']);
    $role     = ($_POST['role'] === 'admin') ? 'admin' : 'user';

    // กันเผลอเปลี่ยน role ของตัวเองให้ไม่ใช่ admin
    if ($id === (int)$me['Cus_ID'] && $role !== 'admin') {
        redirect_with_msg('ไม่สามารถเปลี่ยนสิทธิ์ของตัวเองให้ไม่ใช่ผู้ดูแลระบบได้');
    } else {
        $sql  = "UPDATE customers SET FullName=?, Phone=?, role=? WHERE Cus_ID=?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $fullname, $phone, $role, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        redirect_with_msg('บันทึกข้อมูลผู้ใช้เรียบร้อยแล้ว');
    }
}

// รีเซ็ตรหัสผ่าน (ตั้งเป็น 123456)
if (isset($_GET['action']) && $_GET['action'] === 'resetpw' && !empty($_GET['id'])) {
    $id = (int)$_GET['id'];

    // ไม่ให้ reset ของตัวเองง่าย ๆ (กันพลาด)
    if ($id !== (int)$me['Cus_ID']) {
        $newHash = password_hash('123456', PASSWORD_DEFAULT);
        $sql  = "UPDATE customers SET Password = ? WHERE Cus_ID=?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "si", $newHash, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        redirect_with_msg('รีเซ็ตรหัสผ่านเป็น 123456 เรียบร้อยแล้ว');
    } else {
        redirect_with_msg('ไม่สามารถรีเซ็ตรหัสผ่านของตัวเองจากหน้านี้ได้');
    }
}

// ลบผู้ใช้
if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])) {
    $id = (int)$_GET['id'];

    // ห้ามลบตัวเอง
    if ($id === (int)$me['Cus_ID']) {
        redirect_with_msg('ไม่สามารถลบบัญชีของตัวเองได้');
    } else {
        $sql  = "DELETE FROM customers WHERE Cus_ID=?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        redirect_with_msg('ลบผู้ใช้เรียบร้อยแล้ว');
    }
}

/* ---------- เตรียมข้อความแจ้งเตือน (ถ้ามี) ---------- */
$msg = '';
if (!empty($_GET['msg'])) {
    $msg = $_GET['msg'];
}

/* ---------- ดึงรายชื่อผู้ใช้ทั้งหมด ---------- */
$sql          = "SELECT Cus_ID, Username, FullName, Phone, role, created_at FROM customers ORDER BY Cus_ID ASC";
$resultUsers  = mysqli_query($con, $sql);
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>จัดการผู้ใช้ | ระบบจองล็อคสินค้า</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="theme-dark.css">

<style>

/* --------------------------------------------------
🔥 THEME VARIABLES
-------------------------------------------------- */
:root{
    --bg-main:#020617;
    --bg-card-soft:rgba(15,23,42,.96);
    --accent:#6366f1;
    --accent-2:#22c55e;
    --text-main:#e5e7eb;
    --text-muted:#9ca3af;
    --radius-card:20px;
}

/* --------------------------------------------------
🔥 GLOBAL
-------------------------------------------------- */
*{box-sizing:border-box;}
body{
    min-height:100vh;
    margin:0;
    font-family:'Prompt',system-ui;
    background:radial-gradient(circle at top left,#4f46e5 0,#1e293b 40%,#020617 100%);
    color:var(--text-main);
    padding-top:72px;
}

/* --------------------------------------------------
🔥 NAVBAR
-------------------------------------------------- */
.navbar-custom{
    background:radial-gradient(circle at top left,#0f172a 0,#020617 55%);
    box-shadow:0 10px 30px rgba(15,23,42,.8);
    border-bottom:1px solid rgba(15,23,42,.9);
}
.navbar-custom .navbar-brand{
    color:#fff;
    font-weight:600;
}
.navbar-custom .nav-link{
    color:#cbd5f5;
}
.navbar-custom .nav-link:hover,
.navbar-custom .nav-link.active{
    color:#fff;
}

/* --------------------------------------------------
🔥 BUTTONS
-------------------------------------------------- */
.btn-tech-primary{
    border-radius:999px;
    border:1px solid rgba(129,140,248,.8);
    background:linear-gradient(135deg,#6366f1,#4f46e5);
    color:#fff;
    padding:.35rem 1.1rem;
}
.btn-tech-danger{
    border-radius:999px;
    border:1px solid rgba(248,113,113,.8);
    background:rgba(127,29,29,.7);
    color:#fee2e2;
    padding:.35rem 1.1rem;
}

/* --------------------------------------------------
🔥 PAGE WRAPPER + CARD
-------------------------------------------------- */
.page-wrap{
    max-width:1100px;
    margin:24px auto;
    padding:0 16px;
}
.card-admin{
    background:var(--bg-card-soft);
    border-radius:var(--radius-card);
    border:1px solid rgba(148,163,184,.25);
    padding:24px;
    margin-bottom:20px;
    box-shadow:0 22px 60px rgba(15,23,42,.9);
}
.card-admin h4,
.card-admin h5{
    color:#f9fafb;
    font-weight:600;
    text-shadow:0 0 8px rgba(255,255,255,.08);
}

/* --------------------------------------------------
🔥 TABLE SHELL (เลื่อนเฉพาะตาราง)
-------------------------------------------------- */
.user-table-shell{
    border-radius:18px;
    border:1px solid rgba(148,163,184,.35);
    background:radial-gradient(circle at top left,#0f172a,#020617 60%);
    overflow:hidden;
}
.user-table-scroll{
    max-height:420px;
    overflow-y:auto;
}
.user-table-scroll::-webkit-scrollbar{
    width:6px;
}
.user-table-scroll::-webkit-scrollbar-track{
    background:rgba(15,23,42,.9);
}
.user-table-scroll::-webkit-scrollbar-thumb{
    background:#4b5563;
    border-radius:10px;
}
.user-table-scroll::-webkit-scrollbar-thumb:hover{
    background:#9ca3af;
}

/* --------------------------------------------------
🔥 DARK TABLE STYLE
-------------------------------------------------- */
.table-dark-custom{
    width:100%;
    border-collapse:separate;
    background:transparent;
}
.table-dark-custom > :not(caption) > * > * {
    background-color:transparent !important;
    box-shadow:inset 0 -1px 0 rgba(30,64,175,.35);
}
.table-dark-custom thead th{
    position:sticky;
    top:0;
    z-index:3;
    background:rgba(15,23,42,.95) !important;
    color:#e5e7eb;
    font-weight:600;
    text-transform:uppercase;
    font-size:.85rem;
    padding:12px 10px;
    border-bottom:1px solid rgba(148,163,184,.6);
}
.table-dark-custom tbody tr{
    background:rgba(15,23,42,.92);
}
.table-dark-custom tbody tr:nth-child(even){
    background:rgba(15,23,42,.78);
}
.table-dark-custom tbody tr:hover{
    background:#1e293b;
}
.table-dark-custom td{
    color:#e2e8f0;
    font-size:.95rem;
    padding:12px 10px;
}
.table-dark-custom td.text-center{
    text-align:center;
}

/* --------------------------------------------------
🔥 ROLE BADGES
-------------------------------------------------- */
.badge-role-admin{
    background:rgba(59,130,246,.3);
    color:#bfdbfe;
    padding:4px 10px;
    border-radius:999px;
}
.badge-role-user{
    background:rgba(148,163,184,.22);
    color:#e5e7eb;
    padding:4px 10px;
    border-radius:999px;
}

/* --------------------------------------------------
🔥 ACTION BUTTONS ROW (แนวนอน)
-------------------------------------------------- */
.user-actions{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:.4rem;
}
.user-actions .btn{
    border-radius:999px;
    padding:.2rem .75rem;
    font-size:.78rem;
    white-space:nowrap;
    box-shadow:0 4px 12px rgba(0,0,0,.25);
}

/* ปุ่มฟ้า */
.btn-outline-info{
    color:#93c5fd !important;
    border-color:#3b82f6 !important;
    background:rgba(15,23,42,.45);
}
.btn-outline-info:hover{
    background:linear-gradient(135deg,#60a5fa,#3b82f6) !important;
    color:#0f172a !important;
}

/* ปุ่มเหลือง */
.btn-outline-warning{
    color:#fde68a !important;
    border-color:#eab308 !important;
    background:rgba(35,30,10,.55);
}
.btn-outline-warning:hover{
    background:linear-gradient(135deg,#facc15,#eab308) !important;
    color:#0f172a !important;
}

/* ปุ่มแดง */
.btn-outline-danger{
    color:#fca5a5 !important;
    border-color:#ef4444 !important;
    background:rgba(45,10,10,.55);
}
.btn-outline-danger:hover{
    background:linear-gradient(135deg,#f87171,#ef4444) !important;
    color:#0f172a !important;
}

/* --------------------------------------------------
🔥 FORM STYLE
-------------------------------------------------- */
.form-label{
    color:#f1f5f9 !important;
    font-weight:500;
}
.form-control,
.form-select{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(148,163,184,.45);
    border-radius:10px;
    color:#f1f5f9 !important;
    transition:.2s;
}
.form-control:focus,
.form-select:focus{
    border-color:#6366f1;
    box-shadow:0 0 0 2px rgba(99,102,241,.4);
}
.form-control::placeholder{
    color:#94a3b8;
}
.text-muted{
    color:#cbd5e1 !important;
}

/* --------------------------------------------------
🔥 SELECT DROPDOWN (Dark Mode)
-------------------------------------------------- */
.form-select option{
    background:#0f172a !important;
    color:#e5e7eb !important;
}
.form-select option:hover{
    background:#334155 !important;
}
.form-select option:checked{
    background:#1e293b !important;
    color:#fff !important;
}

/* --------------------------------------------------
🔥 Chrome Autofill Fix — ป้องกันพื้นหลังขาว
-------------------------------------------------- */
input.form-control:-webkit-autofill{
    -webkit-box-shadow:0 0 0 1000px rgba(255,255,255,0.08) inset !important;
    -webkit-text-fill-color:#e5e7eb !important;
}
::-webkit-autofill,
::-webkit-autofill-preview,
::-webkit-autofill-selected{
    background:#0f172a !important;
    color:#e5e7eb !important;
}
/* ทำ input ให้เป็นดาร์ก & โปร่ง ทั้งปกติและตอนโฟกัส */
.form-control {
    background-color: rgba(255,255,255,0.06) !important; /* โปร่งนิด ๆ */
    border: 1px solid rgba(148,163,184,0.45) !important;
    color: #e5e7eb !important;
}

/* ตอนคลิก / พิมพ์ / โฟกัส ไม่ให้เปลี่ยนเป็นสีขาว */
.form-control:focus,
.form-control:active {
    background-color: rgba(255,255,255,0.08) !important;  /* ยังคงโปร่ง */
    color: #e5e7eb !important;
    border-color: #6366f1 !important;
    box-shadow: 0 0 0 2px rgba(99,102,241,0.4);            /* ขอบเรืองแสงม่วงเบา ๆ */
    outline: none;
}

/* กัน Chrome Autofill กลายเป็นพื้นหลังขาว */
.form-control:-webkit-autofill,
.form-control:-webkit-autofill:hover,
.form-control:-webkit-autofill:focus {
    -webkit-box-shadow: 0 0 0 1000px rgba(255,255,255,0.08) inset !important;
    -webkit-text-fill-color: #e5e7eb !important;
}

</style>


</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
  <div class="container-fluid px-4">
    <a class="navbar-brand" href="index.php">ระบบจองล็อคสินค้า</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">หน้าหลัก</a></li>

        <?php if (!empty($me) && $me['role'] === 'admin'): ?>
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

      <div class="d-flex align-items-center gap-2">
        <span class="text-light small d-none d-md-inline">
          <?php echo htmlspecialchars($me['Username']); ?>
        </span>
        <a href="profile.php" class="btn btn-tech-primary">โปรไฟล์ของฉัน</a>
        <a href="logout.php" class="btn btn-tech-danger">ออกจากระบบ</a>
      </div>
    </div>
  </div>
</nav>

<div class="page-wrap">
  <div class="card card-admin p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <div>
        <h4 class="mb-1">👥 จัดการผู้ใช้</h4>
        <small class="text-muted">ดูรายชื่อ แก้ไขสิทธิ์การใช้งาน รีเซ็ตรหัสผ่าน หรือลบผู้ใช้</small>
      </div>
      <!-- ช่องค้นหาผู้ใช้งาน -->
  <div style="min-width:240px;max-width:320px;">
    <input type="text"
           id="userSearch"
           class="form-control form-control-sm"
           placeholder="ค้นหาจากชื่อ, Username หรือเบอร์โทร">
  </div>
    </div>

    <?php if (!empty($msg)): ?>
      <div class="alert alert-info py-2 mb-3">
        <?php echo htmlspecialchars($msg); ?>
      </div>
    <?php endif; ?>

    <div class="user-table-shell">
  <div class="user-table-scroll">
    <table class="table table-sm align-middle table-dark-custom mb-0">
      <thead>
        <tr>
          <th class="text-center">ID</th>
          <th>Username</th>
          <th>ชื่อ-นามสกุล</th>
          <th>เบอร์โทรศัพท์</th>
          <th class="text-center">สิทธิ์</th>
          <th>สมัครเมื่อ</th>
          <th class="text-center">จัดการ</th>
        </tr>
      </thead>
      <tbody id="userTableBody">
      <?php while ($u = mysqli_fetch_assoc($resultUsers)): ?>
        <tr>
          <td class="text-center"><?php echo (int)$u['Cus_ID']; ?></td>
          <td><?php echo htmlspecialchars($u['Username']); ?></td>
          <td><?php echo htmlspecialchars($u['FullName']); ?></td>
          <td><?php echo htmlspecialchars($u['Phone']); ?></td>
          <td class="text-center">
            <?php if ($u['role'] === 'admin'): ?>
              <span class="badge badge-role-admin">Admin</span>
            <?php else: ?>
              <span class="badge badge-role-user">User</span>
            <?php endif; ?>
          </td>
          <td><?php echo htmlspecialchars($u['created_at']); ?></td>

          <!-- ปุ่มจัดการ (แนวนอน) -->
          <td class="text-center">
            <div class="user-actions">
              <button class="btn btn-sm btn-outline-info"
                      onclick="openEdit(
                        <?php echo (int)$u['Cus_ID']; ?>,
                        '<?php echo htmlspecialchars($u['FullName'], ENT_QUOTES); ?>',
                        '<?php echo htmlspecialchars($u['Phone'], ENT_QUOTES); ?>',
                        '<?php echo $u['role']; ?>'
                      )">
                แก้ไข
              </button>

              <?php if ((int)$u['Cus_ID'] !== (int)$me['Cus_ID']): ?>
                <a href="admin_users.php?action=resetpw&id=<?php echo (int)$u['Cus_ID']; ?>"
                   class="btn btn-sm btn-outline-warning"
                   onclick="return confirm('ยืนยันรีเซ็ตรหัสผ่านของผู้ใช้นี้เป็น 123456 ?');">
                  รีเซ็ต
                </a>

                <a href="admin_users.php?action=delete&id=<?php echo (int)$u['Cus_ID']; ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('ต้องการลบผู้ใช้นี้จริงหรือไม่?');">
                  ลบ
                </a>
              <?php else: ?>
                <small class="text-muted">บัญชีของคุณเอง</small>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>


  <!-- ฟอร์มแก้ไขผู้ใช้ (ด้านล่าง) -->
  <div class="card card-admin p-4">
    <h5 class="mb-3">✏️ แก้ไขข้อมูลผู้ใช้</h5>
    <form method="POST" id="editUserForm">
      <input type="hidden" name="action" value="update_user">
      <input type="hidden" name="Cus_ID" id="edit_id">

      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">ชื่อ-นามสกุล</label>
          <input type="text" class="form-control" name="FullName" id="edit_fullname" required placeholder="เช่น สมชาย ใจดี">
        </div>
        <div class="col-md-4">
          <label class="form-label">เบอร์โทรศัพท์</label>
          <input type="text" class="form-control" name="Phone" id="edit_phone" placeholder="0XX-XXX-XXXX">
        </div>
        <div class="col-md-4">
          <label class="form-label">สิทธิ์การใช้งาน</label>
          <select class="form-select" name="role" id="edit_role">
            <option value="user">ผู้ใช้งานทั่วไป</option>
            <option value="admin">ผู้ดูแลระบบ</option>
          </select>
        </div>
      </div>

      <div class="mt-3 text-end">
        <button type="submit" class="btn btn-tech-primary">บันทึกการเปลี่ยนแปลง</button>
      </div>
    </form>
    <small class="text-muted d-block mt-2">
      * แนะนำให้มีผู้ดูแลระบบอย่างน้อย 1 บัญชีเสมอ และไม่ลบ / ลดสิทธิ์ของแอดมินคนสุดท้าย
    </small>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// เติมข้อมูลลงฟอร์มด้านล่างเมื่อกด “แก้ไข”
function openEdit(id, fullname, phone, role){
  document.getElementById('edit_id').value       = id;
  document.getElementById('edit_fullname').value = fullname;
  document.getElementById('edit_phone').value    = phone;
  document.getElementById('edit_role').value     = role;

  document.getElementById('editUserForm').scrollIntoView({
    behavior:'smooth',
    block:'start'
  });
}
</script>
<script>
// ค้นหาผู้ใช้แบบ real-time
const searchInput = document.getElementById('userSearch');
const userRows   = document.querySelectorAll('#userTableBody tr');

if (searchInput) {
  searchInput.addEventListener('input', function () {
    const keyword = this.value.toLowerCase().trim();

    userRows.forEach(row => {
      const rowText = row.innerText.toLowerCase();
      // ถ้ามี keyword อยู่ในข้อความของแถว → แสดง, ถ้าไม่มีก็ซ่อน
      if (rowText.includes(keyword)) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  });
}
</script>

</body>
</html>
