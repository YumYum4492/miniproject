<?php
session_start();
require_once 'connect.php';
mysqli_set_charset($con, 'utf8mb4');

$user = null;
if (!empty($_SESSION['user_id'])) {
    $sql = "SELECT Cus_ID, Username, role FROM customers WHERE Cus_ID=? LIMIT 1";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $res  = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
}

// ดึงล็อกทั้งหมด
$sqlStalls = "SELECT * FROM market_stalls ORDER BY Stall_No";
$result    = mysqli_query($con, $sqlStalls);

// จัดกลุ่มเป็นแถว A–E
$rows = ['A','B','C','D','E'];
$stallsByRow = [];
foreach ($rows as $r) $stallsByRow[$r] = [];

while ($row = mysqli_fetch_assoc($result)) {
    $letter = substr($row['Stall_No'], 0, 1);   // A, B, C ...
    $stallsByRow[$letter][] = $row;
}
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<title>แผนผังตลาด</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  min-height:100vh;
  margin:0;
  font-family:'Prompt',system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
  background:radial-gradient(circle at top left,#4f46e5 0,#1e293b 40%,#020617 100%);
  color:#e5e7eb;
  padding-top:72px;
}
.navbar-custom{
  background:radial-gradient(circle at top left,#0f172a 0,#020617 55%,#020617 100%);
  box-shadow:0 10px 30px rgba(15,23,42,.8);
  border-bottom:1px solid rgba(15,23,42,.9);
}
.page-wrap{
  max-width:1100px;
  margin:24px auto;
  padding:0 16px;
}
.card-map{
  background:rgba(15,23,42,.96);
  border-radius:20px;
  border:1px solid rgba(148,163,184,.25);
  box-shadow:0 22px 60px rgba(15,23,42,.9);
  padding:20px 24px;
}

/* ปุ่มล็อก */
.stall-btn{
  width:56px;
  height:56px;
  border-radius:16px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:600;
  cursor:pointer;
  border:none;
  color:#f9fafb;
  transition:.15s;
  font-size:.9rem;
}
.stall-free{
  background:#10b981;
}
.stall-booked{
  background:#ef4444;
}
.stall-hold{
  background:#3b82f6;
}
.stall-btn:hover{
  transform:translateY(-2px);
  box-shadow:0 10px 25px rgba(15,23,42,.7);
}
.stall-btn.disabled, .stall-btn[disabled]{
  cursor:default;
  opacity:.7;
  box-shadow:none;
  transform:none;
}

/* layout แถว/คอลัมน์ */
.row-label{
  width:40px;
  font-weight:600;
  display:flex;
  align-items:center;
  justify-content:center;
  color:#e5e7eb;
}
.stall-row{
  display:flex;
  align-items:center;
  gap:10px;
  margin-bottom:12px;
}
.legend-dot{
  width:14px;
  height:14px;
  border-radius:50%;
  display:inline-block;
  margin-right:6px;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
  <div class="container-fluid px-4">
    <a class="navbar-brand" href="index.php">ระบบจองล็อคสินค้า</a>
    <div class="d-flex align-items-center gap-2">
      <?php if($user): ?>
        <span class="text-light small d-none d-md-inline"><?php echo htmlspecialchars($user['Username']); ?></span>
        <a href="profile.php" class="btn btn-sm btn-light">โปรไฟล์ของฉัน</a>
        <a href="logout.php" class="btn btn-sm btn-danger">ออกจากระบบ</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-sm btn-light">เข้าสู่ระบบ</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="page-wrap">
  <div class="card-map mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h5 class="mb-1">🧾 แผนผังตลาด</h5>
        <small class="text-muted">เลือกดูสถานะของล็อกแต่ละแถว และคลิกเพื่อจอง (สำหรับผู้ขาย / แอดมิน)</small>
      </div>
      <a href="admin_market.php" class="btn btn-outline-success btn-sm">
        อัปเดตแผนผังล่าสุด
      </a>
    </div>

    <!-- Legend -->
    <div class="mb-3">
      <span class="me-3">
        <span class="legend-dot" style="background:#10b981;"></span> ว่าง
      </span>
      <span class="me-3">
        <span class="legend-dot" style="background:#ef4444;"></span> มีผู้จองแล้ว
      </span>
      <span>
        <span class="legend-dot" style="background:#3b82f6;"></span> ล็อกที่ทีมงานจองให้
      </span>
    </div>

    <!-- GRID A–E, 1–10 -->
    <?php foreach ($rows as $letter): ?>
      <div class="stall-row">
        <div class="row-label"><?php echo $letter; ?></div>
        <?php
          // เรียงตามเลขท้าย 1–10
          usort($stallsByRow[$letter], function($a,$b){
            return ((int)substr($a['Stall_No'],1)) - ((int)substr($b['Stall_No'],1));
          });

          foreach ($stallsByRow[$letter] as $stall):
            $status = $stall['Status']; // free / booked / hold
            $class  = 'stall-free';
            if ($status === 'booked') $class = 'stall-booked';
            if ($status === 'hold')   $class = 'stall-hold';

            // สิทธิ์จอง: admin หรือ role = seller (ถ้าอยากเพิ่ม)
            $canBook = ($user && ($user['role'] === 'admin' /*|| $user['role'] === 'seller'*/));
        ?>
          <form method="POST" action="book_stall.php" class="m-0">
            <input type="hidden" name="stall_id" value="<?php echo (int)$stall['Stall_ID']; ?>">
            <button
              type="<?php echo ($canBook ? 'submit' : 'button'); ?>"
              class="stall-btn <?php echo $class; ?> <?php echo (!$canBook ? 'disabled' : ''); ?>"
              <?php echo (!$canBook ? 'title="ล็อกนี้ดูได้อย่างเดียว"' : ''); ?>
            >
              <?php echo htmlspecialchars($stall['Stall_No']); ?>
            </button>
          </form>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

  </div>
</div>

</body>
</html>
