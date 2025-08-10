<?php
require_once 'db_sakura.php';

// 実際のデータベースからコンサルタント情報を取得
try {
    $stmt = $pdo->query("
        SELECT u.name, u.email, c.specialty, c.experience_years, c.description, c.hourly_rate 
        FROM users u 
        LEFT JOIN consultants c ON u.id = c.user_id 
        WHERE u.role = 'consultant'
    ");
    $consultants = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // エラー時はダミーデータを表示
    $consultants = [
        ['name' => '山田太郎', 'email' => 'taro@example.com', 'specialty' => 'IT転職', 'experience_years' => 5, 'description' => 'テストデータ', 'hourly_rate' => 5000],
        ['name' => '佐藤花子', 'email' => 'hanako@example.com', 'specialty' => '営業キャリア', 'experience_years' => 8, 'description' => 'テストデータ', 'hourly_rate' => 4500],
    ];
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>コンサルタント一覧</title>
</head>
<body>
    <h1>コンサルタント一覧</h1>
    <?php if (empty($consultants)): ?>
        <p>現在、登録されているコンサルタントはいません。</p>
    <?php else: ?>
        <div>
            <?php foreach ($consultants as $c): ?>
                <div style="border: 1px solid #ccc; padding: 15px; margin: 10px 0; border-radius: 5px;">
                    <h3><?php echo htmlspecialchars($c['name']); ?></h3>
                    <p><strong>メール:</strong> <?php echo htmlspecialchars($c['email']); ?></p>
                    <?php if ($c['specialty']): ?>
                        <p><strong>専門分野:</strong> <?php echo htmlspecialchars($c['specialty']); ?></p>
                    <?php endif; ?>
                    <?php if ($c['experience_years']): ?>
                        <p><strong>経験年数:</strong> <?php echo htmlspecialchars($c['experience_years']); ?>年</p>
                    <?php endif; ?>
                    <?php if ($c['description']): ?>
                        <p><strong>詳細:</strong> <?php echo htmlspecialchars($c['description']); ?></p>
                    <?php endif; ?>
                    <?php if ($c['hourly_rate']): ?>
                        <p><strong>時間料金:</strong> ¥<?php echo number_format($c['hourly_rate']); ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <p><a href="index_sakura.php">トップへ戻る</a></p>
</body>
</html>
