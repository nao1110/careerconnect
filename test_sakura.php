<?php
// test_sakura.php - さくらサーバー用データベース接続テスト

require_once 'db_sakura.php';

echo "<h1>さくらサーバー データベース接続テスト</h1>";

try {
    // データベース接続テスト
    echo "<h2>✅ データベース接続成功</h2>";
    echo "<p>サーバー情報: " . $pdo->getAttribute(PDO::ATTR_SERVER_INFO) . "</p>";
    
    // テーブル確認
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>📋 作成されたテーブル:</h3>";
    if (empty($tables)) {
        echo "<p style='color: red;'>⚠️ テーブルが見つかりません。SQLファイルをインポートしてください。</p>";
    } else {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
        
        // データの確認
        if (in_array('users', $tables)) {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
            $userCount = $stmt->fetch()['count'];
            echo "<h3>👥 ユーザー数: $userCount</h3>";
        }
        
        if (in_array('consultants', $tables)) {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM consultants");
            $consultantCount = $stmt->fetch()['count'];
            echo "<h3>👨‍💼 コンサルタント数: $consultantCount</h3>";
        }
        
        if (in_array('messages', $tables)) {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM messages");
            $messageCount = $stmt->fetch()['count'];
            echo "<h3>💬 メッセージ数: $messageCount</h3>";
        }
    }
    
    echo "<h2>🎉 さくらサーバーでの動作確認完了！</h2>";
    
} catch (Exception $e) {
    echo "<h2>❌ エラーが発生しました: " . $e->getMessage() . "</h2>";
    echo "<p>データベース接続情報を確認してください。</p>";
}
?>

<style>
body { 
    font-family: 'Hiragino Sans', 'Hiragino Kaku Gothic ProN', Arial, sans-serif; 
    margin: 20px; 
    background-color: #f5f5f5;
}
h1 { color: #333; border-bottom: 2px solid #4CAF50; padding-bottom: 10px; }
h2 { color: #4CAF50; }
h3 { color: #2196F3; }
table { margin: 10px 0; background-color: white; }
th, td { padding: 8px; text-align: left; }
th { background-color: #f2f2f2; }
ul { background-color: white; padding: 15px; border-radius: 5px; }
p { background-color: white; padding: 10px; border-radius: 5px; }
</style>
