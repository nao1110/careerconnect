<?php
session_start();
require_once 'db.php';

// テスト用：ログインしていない場合はダミー表示
$user_name = $_SESSION['name'] ?? 'テストユーザー';
$user_role = $_SESSION['role'] ?? 'client';

?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>プロフィール画面（テスト）</title>
</head>
<body>
    <h1>プロフィール画面（テスト）</h1>
    <p>名前: <?php echo htmlspecialchars($user_name); ?></p>
    <p>区分: <?php echo htmlspecialchars($user_role == 'consultant' ? 'コンサルタント' : 'クライアント（学生・社会人）'); ?></p>
    <p><a href="index.php">トップへ戻る</a></p>
</body>
</html>
