<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>เข้าสู่ระบบ | ระบบจองล็อคสินค้า</title>

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root{
      --accent:   #6366f1;
      --accent2:  #22c55e;
      --bg-main:  #020617;
      --card-bg:  rgba(15,23,42,0.96);
      --text-main:#e5e7eb;
      --border:   rgba(148,163,184,.35);
    }

    body{
      margin:0;
      min-height:100vh;
      font-family:'Prompt', system-ui;
      display:flex;
      align-items:center;
      justify-content:center;
      background:
        radial-gradient(circle at top left, #4f46e5 0%, #1e293b 40%, #020617 100%);
      padding:20px;
    }

    .login-card{
      width:100%;
      max-width:400px;
      background:var(--card-bg);
      padding:32px 30px;
      border-radius:22px;
      border:1px solid var(--border);
      backdrop-filter:blur(16px);
      box-shadow:0 24px 60px rgba(15,23,42,.9);
      position:relative;
      overflow:hidden;
      animation:fadeIn .6s ease-out;
      color:var(--text-main);
    }

    .login-card::before{
      content:'';
      position:absolute;
      inset:0;
      background-image:
        radial-gradient(circle at 20% 0, rgba(255,255,255,.18) 0, transparent 45%),
        radial-gradient(circle at 90% 150%, rgba(56,189,248,.25) 0, transparent 50%);
      opacity:.45;
      pointer-events:none;
    }

    .login-title{
      font-size:1.6rem;
      font-weight:600;
      text-align:center;
      margin-bottom:22px;
      position:relative;
      z-index:1;
    }

    .form-control{
      background:#0f172a;
      border:1px solid rgba(148,163,184,.35);
      color:var(--text-main);
      padding:10px 14px;
      border-radius:10px;
    }
    .form-control:focus{
      border-color:var(--accent);
      box-shadow:0 0 0 .15rem rgba(99,102,241,.4);
      background:#0f172a;
      color:#fff;
    }

    .btn-login{
      width:100%;
      padding:11px;
      border-radius:999px;
      border:1px solid rgba(129,140,248,.85);
      background:linear-gradient(135deg, var(--accent), #4f46e5);
      color:#fff;
      font-weight:500;
      margin-top:10px;
      box-shadow:0 12px 32px rgba(79,70,229,.55);
      transition:.2s;
    }
    .btn-login:hover{
      filter:brightness(1.06);
      transform:scale(1.03);
    }

    .register-text{
      margin-top:16px;
      text-align:center;
      color:#9ca3af;
    }
    .register-text a{
      color:#c7d2fe;
      font-weight:500;
      text-decoration:none;
    }
    .register-text a:hover{
      text-decoration:underline;
    }

    @keyframes fadeIn{
      from{opacity:0;transform:translateY(20px);}
      to{opacity:1;transform:translateY(0);}
    }
  </style>
</head>

<body>

<div class="login-card">

  <h2 class="login-title">เข้าสู่ระบบ</h2>

  <form action="check_login.php" method="POST">
    
    <div class="mb-3">
      <label class="form-label">ชื่อผู้ใช้ (Username)</label>
      <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">รหัสผ่าน (Password)</label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-login">เข้าสู่ระบบ</button>

    <div class="register-text">
      ยังไม่มีบัญชี? <a href="register_form.php">สมัครสมาชิก</a>
    </div>

  </form>

</div>

</body>
</html>
