<?php /* Layout الرئيسي */ ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($title ?? 'MVC Demo', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Tajawal',sans-serif;background:#f6f7fb;margin:0}
    .container{max-width:960px;margin:40px auto;background:#fff;border-radius:14px;box-shadow:0 8px 24px rgba(0,0,0,.08);overflow:hidden}
    header,footer{padding:16px 22px;background:#0f172a;color:#fff}
    nav a{color:#fff;text-decoration:none;margin-inline:10px}
    main{padding:22px}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:start}
    .btn{display:inline-block;padding:10px 14px;border-radius:10px;border:0;background:#0ea5e9;color:#fff;text-decoration:none}
    .btn.outline{background:#fff;color:#0ea5e9;border:2px solid #0ea5e9}
    .alert{padding:12px 14px;border-radius:10px;margin-bottom:12px;background:#fee2e2;color:#991b1b}
    .field{display:flex;flex-direction:column;margin-bottom:12px}
    input{padding:10px 12px;border:1px solid #ddd;border-radius:10px}
  </style>
</head>
<body>
  <div class="container">
    <header>
      <strong><?= htmlspecialchars(($config['app']['name'] ?? 'MVC Demo'), ENT_QUOTES, 'UTF-8') ?></strong>
      <nav style="float:inline-end">
        <?php if (!empty($_SESSION['user'])): ?>
          <span>مرحبًا، <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
          <a href="<?= $baseUrl ?>/users">المستخدمون</a>
          <a href="<?= $baseUrl ?>/logout">تسجيل الخروج</a>
        <?php else: ?>
          <a href="<?= $baseUrl ?>/login">تسجيل الدخول</a>
        <?php endif; ?>
      </nav>
      <div style="clear:both"></div>
    </header>
    <main>
      <?php include $viewFile; ?>
    </main>
    <footer>
     
    </footer>
  </div>
</body>
</html>
