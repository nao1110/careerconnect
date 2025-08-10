<?php
require_once 'db_sakura.php';

// ユーザー登録処理
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($name && $email && $password && $role) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
        try {
            $stmt->execute([$name, $email, $hash, $role]);
            $message = '登録が完了しました。ログインしてください。';
        } catch (PDOException $e) {
            $message = '登録に失敗しました: ' . $e->getMessage();
        }
    } else {
        $message = '全ての項目を入力してください。';
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新規登録 - CareerConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Hiragino Sans', 'Hiragino Kaku Gothic ProN', 'Yu Gothic', 'Meiryo', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-container {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo h1 {
            color: #667eea;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .logo p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }
        
        .input-container {
            position: relative;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 15px 20px 15px 50px;
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
            background: #f8f9fa;
        }
        
        select {
            cursor: pointer;
        }
        
        input:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
        }
        
        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }
        
        .role-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        
        .role-card {
            position: relative;
        }
        
        .role-card input {
            position: absolute;
            opacity: 0;
        }
        
        .role-card label {
            display: block;
            padding: 1.5rem;
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #f8f9fa;
        }
        
        .role-card input:checked + label {
            border-color: #667eea;
            background: linear-gradient(45deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            color: #667eea;
        }
        
        .role-card .role-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 1rem;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .message.error {
            background: #ffe6e6;
            color: #d63031;
            border: 1px solid #fab1a0;
        }
        
        .message.success {
            background: #e6f7e6;
            color: #00b894;
            border: 1px solid #81ecec;
        }
        
        .links {
            text-align: center;
        }
        
        .links a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .links a:hover {
            color: #764ba2;
        }
        
        .divider {
            margin: 2rem 0;
            text-align: center;
            position: relative;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e1e8ed;
        }
        
        .divider span {
            background: white;
            padding: 0 1rem;
            color: #666;
        }
        
        .back-home {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            transition: color 0.3s;
        }
        
        .back-home:hover {
            color: #fff;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    <a href="index_sakura.php" class="back-home">
        <i class="fas fa-arrow-left"></i> ホームに戻る
    </a>

    <div class="register-container">
        <div class="logo">
            <h1><i class="fas fa-compass"></i> CareerConnect</h1>
            <p>新しい挑戦への第一歩を踏み出そう</p>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, '完了') !== false ? 'success' : 'error'; ?>">
                <i class="fas fa-<?php echo strpos($message, '完了') !== false ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="name">お名前</label>
                <div class="input-container">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="name" name="name" required placeholder="山田 太郎">
                </div>
            </div>

            <div class="form-group">
                <label for="email">メールアドレス</label>
                <div class="input-container">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" required placeholder="your@email.com">
                </div>
            </div>

            <div class="form-group">
                <label for="password">パスワード</label>
                <div class="input-container">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" required placeholder="安全なパスワードを入力">
                </div>
            </div>

            <div class="form-group">
                <label>あなたの立場を選択してください</label>
                <div class="role-cards">
                    <div class="role-card">
                        <input type="radio" id="client" name="role" value="client" required>
                        <label for="client">
                            <i class="fas fa-graduation-cap role-icon"></i>
                            <div>学生・社会人</div>
                            <small>キャリア相談を受けたい</small>
                        </label>
                    </div>
                    <div class="role-card">
                        <input type="radio" id="consultant" name="role" value="consultant" required>
                        <label for="consultant">
                            <i class="fas fa-user-tie role-icon"></i>
                            <div>コンサルタント</div>
                            <small>キャリア支援をしたい</small>
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn">
                <i class="fas fa-rocket"></i> アカウントを作成
            </button>
        </form>

        <div class="divider">
            <span>すでにアカウントをお持ちの方</span>
        </div>

        <div class="links">
            <a href="login_sakura.php">
                <i class="fas fa-sign-in-alt"></i> ログインはこちら
            </a>
        </div>
    </div>
</body>
</html>
