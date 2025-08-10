<?php
// test_db.php - データベース接続テスト

require_once 'db.php';

echo "<h1>データベース接続テスト</h1>";

try {
    // データベース接続テスト
    echo "<h2>✅ データベース接続成功</h2>";
    
    // テーブル確認
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>📋 作成されたテーブル:</h3>";
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";
    
    // ユーザーデータの確認
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $userCount = $stmt->fetch()['count'];
    
    echo "<h3>👥 ユーザー数: $userCount</h3>";
    
    // ユーザー一覧表示
    $stmt = $pdo->query("SELECT id, name, email, role FROM users");
    $users = $stmt->fetchAll();
    
    echo "<h3>ユーザー一覧:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>名前</th><th>メール</th><th>役割</th></tr>";
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>{$user['id']}</td>";
        echo "<td>{$user['name']}</td>";
        echo "<td>{$user['email']}</td>";
        echo "<td>{$user['role']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // コンサルタントデータの確認
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM consultants");
    $consultantCount = $stmt->fetch()['count'];
    
    echo "<h3>👨‍💼 コンサルタント数: $consultantCount</h3>";
    
    // メッセージデータの確認
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM messages");
    $messageCount = $stmt->fetch()['count'];
    
    echo "<h3>💬 メッセージ数: $messageCount</h3>";
    
    echo "<h2>🎉 すべてのテストが正常に完了しました！</h2>";
    
} catch (Exception $e) {
    echo "<h2>❌ エラーが発生しました: " . $e->getMessage() . "</h2>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { margin: 10px 0; }
th, td { padding: 8px; text-align: left; }
th { background-color: #f2f2f2; }
</style>
