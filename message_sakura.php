<?php
session_start();
require_once 'db_sakura.php';

// 実際のデータベースからメッセージを取得
try {
    $stmt = $pdo->query("
        SELECT 
            m.message, 
            m.created_at,
            sender.name as sender_name,
            receiver.name as receiver_name
        FROM messages m
        JOIN users sender ON m.sender_id = sender.id
        JOIN users receiver ON m.receiver_id = receiver.id
        ORDER BY m.created_at DESC
        LIMIT 10
    ");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // エラー時はダミーデータを表示
    $messages = [
        ['sender_name' => 'テストユーザー', 'receiver_name' => '山田太郎', 'message' => 'キャリア相談をしたいです。', 'created_at' => date('Y-m-d H:i:s')],
        ['sender_name' => '山田太郎', 'receiver_name' => 'テストユーザー', 'message' => 'ご相談ありがとうございます。', 'created_at' => date('Y-m-d H:i:s')],
    ];
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>メッセージ一覧</title>
</head>
<body>
    <h1>メッセージ一覧</h1>
    <?php if (empty($messages)): ?>
        <p>まだメッセージはありません。</p>
    <?php else: ?>
        <div>
            <?php foreach ($messages as $m): ?>
                <div style="border: 1px solid #ddd; padding: 10px; margin: 5px 0; border-radius: 3px;">
                    <p><strong><?php echo htmlspecialchars($m['sender_name']); ?></strong> → <strong><?php echo htmlspecialchars($m['receiver_name']); ?></strong></p>
                    <p><?php echo htmlspecialchars($m['message']); ?></p>
                    <small>送信日時: <?php echo htmlspecialchars($m['created_at']); ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <p><a href="index_sakura.php">トップへ戻る</a></p>
</body>
</html>
