<?php
session_start();
session_unset();
session_destroy();
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>ออกจากระบบสำเร็จ | ระบบจองล็อคสินค้า</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --accent:   #6366f1;
      --accent2:  #22c55e;
      --bg-main:  #020617;
      --card-bg:  rgba(15,23,42,0.96);
      --border:   rgba(148,163,184,.3);
      --text-main:#e5e7eb;
    }

    *{ box-sizing:border-box; }

    body{
      margin:0;
      min-height:100vh;
      font-family:'Prompt',system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
      background:
        radial-gradient(circle at top left, #4f46e5 0, #1e293b 40%, #020617 100%);
      display:flex;
      align-items:center;
      justify-content:center;
      padding:16px;
      color:var(--text-main);
    }

    .logout-card{
      max-width:460px;
      width:100%;
      background:var(--card-bg);
      border-radius:24px;
      border:1px solid var(--border);
      box-shadow:0 24px 60px rgba(15,23,42,.9);
      padding:26px 28px 24px;
      text-align:center;
      position:relative;
      overflow:hidden;
      animation:fadeInUp .6s ease-out forwards;
    }

    .logout-card::before{
      content:'';
      position:absolute;
      inset:0;
      background-image:
        radial-gradient(circle at 10% 0, rgba(255,255,255,.18) 0, transparent 45%),
        radial-gradient(circle at 90% 120%, rgba(56,189,248,.25) 0, transparent 50%);
      opacity:.4;
      pointer-events:none;
    }

    .logout-inner{
      position:relative;
      z-index:1;
    }

    .logout-icon{
      width:64px;
      height:64px;
      border-radius:999px;
      margin:0 auto 12px;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:2rem;
      font-weight:700;
      color:#bbf7d0;
      background: radial-gradient(circle at 30% 0, var(--accent2) 0, #16a34a 45%, #022c22 100%);
      box-shadow:0 14px 30px rgba(22,163,74,.6);
      border:3px solid #022c22;
    }

    .logout-title{
      font-weight:600;
      font-size:1.35rem;
      margin-bottom:.4rem;
    }

    .logout-text{
      font-size:.95rem;
      color:#9ca3af;
      margin-bottom:1.3rem;
    }

    .btn-tech-primary{
      border-radius:999px;
      border:1px solid rgba(129,140,248,.9);
      background:linear-gradient(135deg,#6366f1,#4f46e5);
      color:#f9fafb;
      font-size:.95rem;
      padding:.6rem 1.6rem;
      font-weight:500;
      box-shadow:0 12px 30px rgba(79,70,229,.5);
    }
    .btn-tech-primary:hover{
      filter:brightness(1.06);
      color:#ffffff;
    }

    .logout-sub{
      margin-top:1rem;
      font-size:.8rem;
      color:#6b7280;
    }

    @keyframes fadeInUp{
      0%{opacity:0;transform:translateY(24px) scale(.97);}
      100%{opacity:1;transform:translateY(0) scale(1);}
    }
  </style>
</head>
<body>

<div class="logout-card">
  <div class="logout-inner">
    <div class="logout-icon">✓</div>
    <h1 class="logout-title">ออกจากระบบเรียบร้อยแล้ว</h1>
    <p class="logout-text">
      ขอบคุณที่ใช้งานระบบจองล็อคสินค้า<br>
      คุณสามารถเข้าสู่ระบบใหม่ได้ทุกเวลา
    </p>

    <a href="login.php" class="btn btn-tech-primary">
      กลับไปหน้าเข้าสู่ระบบ
    </a>

    <div class="logout-sub">
      ระบบจองล็อคสินค้าในตลาด • กลับมาเมื่อไหร่ก็ได้ 😊
    </div>
  </div>
</div>

</body>
</html>
