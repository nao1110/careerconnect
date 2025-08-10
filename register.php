<?php
require_once 'db.php';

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
    <title>ユーザー登録</title>
</head>
<body>
    <h1>ユーザー登録</h1>
    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <form method="post">
        <label>名前: <input type="text" name="name" required></label><br>
        <label>メール: <input type="email" name="email" required></label><br>
        <label>パスワード: <input type="password" name="password" required></label><br>
        <label>区分:
            <select name="role" required>
                <option value="client">学生・社会人</option>
                <option value="consultant">キャリアコンサルタント</option>
            </select>
        </label><br>
        <button type="submit">登録</button>
    </form>
    <p><a href="login.php">ログイン画面へ</a></p>
</body>
</html>
