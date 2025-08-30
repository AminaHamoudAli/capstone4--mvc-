
<?php
require_once BASE_PATH . '/core/Database.php';
require_once BASE_PATH . '/app/models/User.php';

$userModel = new User();
$user = $userModel->findByEmail('amina@mmc.com');

if ($user) {
    echo "تم العثور على المستخدم: " . $user['name'] . "<br>";
    if (password_verify('123456', $user['password'])) {
        echo "كلمة المرور صحيحة ✅";
    } else {
        echo "كلمة المرور غير صحيحة ❌";
    }
} else {
    echo "المستخدم غير موجود ❌";
}

 $title = 'تسجيل الدخول'; $config = require BASE_PATH . '/config/config.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">charset
<head>
    <meta ="UTF-8">
    <title><?= $title ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 350px;
        }
        .field {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .btn {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background: #0056b3;
        }
        .alert {
            background: #f8d7da;
            color: #842029;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <form method="POST" action="<?= $config['app']['base_url'] ?>/login">
        <h2 style="text-align:center;margin-bottom:20px;">تسجيل الدخول</h2>
        <?php if (!empty($error)): ?>
          <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <div class="field">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" placeholder="your@email.com" required>
        </div>
        <div class="field">
            <label>كلمة المرور</label>
            <input type="password" name="password" placeholder="******" required>
        </div>
        <button class="btn" type="submit">دخول</button>
    </form>
</body>
</html>
