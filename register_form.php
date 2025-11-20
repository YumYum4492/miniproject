<!doctype html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>สมัครสมาชิก | ระบบจองล็อคสินค้า</title>

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root{
      --accent:   #6366f1;
      --accent2:  #22c55e;
      --text-main:#e5e7eb;
      --border:   rgba(148,163,184,.35);
      --card-bg:  rgba(15,23,42,0.92);
    }

    body{
      margin:0;
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      font-family:'Prompt',system-ui;
      background:
        radial-gradient(circle at top left, #4f46e5 0%, #1e293b 40%, #020617 100%);
      padding:20px;
      color:var(--text-main);
    }

    .register-card{
      width:100%;
      max-width:480px;
      background:var(--card-bg);
      border-radius:24px;
      border:1px solid var(--border);
      padding:30px 28px 26px;
      box-shadow:0 24px 60px rgba(15,23,42,.9);
      backdrop-filter:blur(16px);
      position:relative;
      overflow:hidden;
      animation:fadeIn .7s ease-out;
    }

    .register-card::before{
      content:'';
      position:absolute;
      inset:0;
      background-image:
        radial-gradient(circle at 20% 0, rgba(255,255,255,.18) 0, transparent 45%),
        radial-gradient(circle at 90% 120%, rgba(56,189,248,.2) 0, transparent 55%);
      opacity:.45;
      pointer-events:none;
    }

    .register-title{
      font-size:1.5rem;
      font-weight:600;
      text-align:center;
      margin-bottom:6px;
    }
    .register-sub{
      text-align:center;
      font-size:.9rem;
      color:#9ca3af;
      margin-bottom:20px;
    }

    .form-control{
      background:#0f172a;
      border:1px solid rgba(148,163,184,.35);
      color:var(--text-main) !important;
      padding:11px 14px;
      border-radius:12px;
    }
    .form-control:focus{
      border-color:var(--accent);
      box-shadow:0 0 0 .15rem rgba(99,102,241,.4);
    }

    .form-label{
      color:#cbd5e1;
      font-size:.88rem;
      margin-bottom:4px;
    }

    .btn-register{
      width:100%;
      padding:11px;
      border-radius:999px;
      background:linear-gradient(135deg, var(--accent), #4f46e5);
      border:1px solid rgba(129,140,248,.9);
      color:#fff;
      font-weight:500;
      margin-top:5px;
      box-shadow:0 14px 32px rgba(79,70,229,.55);
      transition:.2s;
    }
    .btn-register:hover{
      filter:brightness(1.07);
      transform:scale(1.03);
    }

    .footer-text{
      text-align:center;
      margin-top:18px;
      font-size:.85rem;
      color:#9ca3af;
    }
    .footer-text a{
      color:#c7d2fe;
      font-weight:500;
      text-decoration:none;
    }
    .footer-text a:hover{
      text-decoration:underline;
    }

    @keyframes fadeIn{
      0%{opacity:0;transform:translateY(25px);}
      100%{opacity:1;transform:translateY(0);}
    }
    /* ============================
   ปรับสี input ให้ชัด + มองเห็นตอนพิมพ์
   ============================ */
.form-control{
  background: rgba(255,255,255,0.08) !important;
  border: 1px solid rgba(148,163,184,0.35);
  color: #fff !important;
  padding: 12px 14px;
  border-radius: 12px;
  transition: 0.25s;
}

.form-control::placeholder{
  color: rgba(255,255,255,0.45);
}

/* เรืองแสงตอนโฟกัส */
.form-control:focus{
  background: rgba(255,255,255,0.12) !important;
  border-color: #818cf8;
  box-shadow: 0 0 12px rgba(99,102,241,0.55);
  color: #fff;
}

/* ============================
   ปิด autofill สีเหลือง/ดำของ Chrome
   ============================ */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus{
  -webkit-box-shadow: 0 0 0 50px rgba(255,255,255,0.10) inset !important;
  -webkit-text-fill-color: #fff !important;
  caret-color: #fff !important;
}

  </style>
</head>

<body>

  <div class="register-card">

    <h2 class="register-title">สมัครสมาชิก</h2>
    <div class="register-sub">กรอกข้อมูลให้ครบถ้วน</div>

    <form action="register_save.php" method="POST" id="registrationForm" novalidate>

      <div class="mb-3">
        <label class="form-label">ชื่อผู้ใช้ (Username)</label>
        <input type="text" name="username" class="form-control" required placeholder="ตั้งชื่อผู้ใช้">
      </div>

      <div class="mb-3">
        <label class="form-label">เบอร์โทรศัพท์</label>
        <input type="tel" name="phone" class="form-control" required placeholder="0XX-XXX-XXXX">
      </div>

      <div class="mb-3">
        <label class="form-label">ชื่อ–นามสกุล</label>
        <input type="text" name="full-name" class="form-control" required placeholder="เช่น กิตติชัย ใจดี">
      </div>

      <div class="mb-3">
        <label class="form-label">รหัสผ่าน</label>
        <input type="password" name="password" class="form-control" required placeholder="อย่างน้อย 6 ตัวอักษร">
      </div>

      <div class="mb-3">
        <label class="form-label">ยืนยันรหัสผ่าน</label>
        <input type="password" name="confirm_password" class="form-control" required placeholder="ใส่อีกครั้งให้ตรงกัน">
      </div>

      <button type="submit" class="btn-register">ลงทะเบียน</button>

      <div class="footer-text">
        มีบัญชีแล้ว? <a href="login.php">เข้าสู่ระบบ</a>
      </div>

    </form>

  </div>

<script>
  const form = document.getElementById('registrationForm');
  form.addEventListener('submit', (e)=>{
    const pw  = form.querySelector('input[name="password"]').value.trim();
    const cpw = form.querySelector('input[name="confirm_password"]').value.trim();

    if(pw.length < 6){
      e.preventDefault();
      alert('รหัสผ่านควรมีอย่างน้อย 6 ตัวอักษร');
    }
    else if(pw !== cpw){
      e.preventDefault();
      alert('รหัสผ่านไม่ตรงกัน');
    }
  });
</script>

</body>
</html>
