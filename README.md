# CareerConnect - キャリア相談マッチングアプリ

## 🎯 課題名
キャリアコンサルタントとキャリア相談者が気軽に相談ができるマッチングアプリ

## 📝 課題内容（どんな作品か）
ユーザー登録・ログイン後、キャリア相談をキャリアコンサルタントまたはキャリア相談者に分けて登録しマッチングができるアプリケーション。

このアプリケーションは、クライアントとキャリアコンサルタントをマッチングするWebアプリケーションです。

## 🌐 アプリのデプロイURL
**本番環境**: https://gsacademy.sakura.ne.jp/career/index_sakura.php

## 🔑 アプリのログイン用IDまたはPassword
```
ID: test@gmail.com
PW: TEST
※学生・社会人でログイン
```

## ✨ 工夫した点・こだわった点
- PHP＋MySQLで基本的なCRUD（登録・表示・編集・削除）を実装
- モダンで親しみやすいUI/UXデザイン
- レスポンシブデザイン（スマホ対応）
- グラデーション背景とアイコンを使用した視覚的なデザイン
- ユーザータイプ別の機能分離（クライアント/コンサルタント）

## 🚧 難しかった点・次回トライしたいこと
**難しかった点**:
- データベース連携・エラー対応
- さくらサーバーでのデータベース設定

**次回トライしたいこと**:
- 画像アップロード機能
- タグ機能（専門分野のタグ付け）
- リアルタイムチャット機能
- 評価・レビューシステム
- カレンダー機能（相談予約）

## 💭 フリー項目（感想、シェアしたいこと等）
PHPとMySQLの連携を通じてWebアプリの仕組みを理解できました。特にデータベース設計とユーザー認証の実装を通じて、実際のWebアプリケーション開発の基礎を学ぶことができました。


## 🚀 機能
- ✅ ユーザー登録・ログイン機能
- ✅ コンサルタント一覧表示
- ✅ メッセージ機能
- ✅ プロフィール管理
- ✅ 相談セッション管理
- ✅ レスポンシブデザイン

## 📁 ファイル構成
```
career/
├── index_sakura.php        # メインページ（本番環境用）
├── login_sakura.php        # ログインページ（本番環境用）
├── register_sakura.php     # 新規登録ページ（本番環境用）
├── profile_sakura.php      # プロフィールページ（本番環境用）
├── consultant_list_sakura.php # コンサルタント一覧（本番環境用）
├── message_sakura.php      # メッセージページ（本番環境用）
├── index.php               # メインページ（ローカル用）
├── login.php               # ログインページ（ローカル用）
├── register.php            # 新規登録ページ（ローカル用）
├── profile.php             # プロフィールページ（ローカル用）
├── consultant_list.php     # コンサルタント一覧（ローカル用）
├── message.php             # メッセージページ（ローカル用）
├── db.php                  # ローカル用DB接続設定
├── db_sakura.php           # さくらサーバー用DB接続設定（.gitignoreで除外）
├── test_db.php             # ローカル用テストページ
├── test_sakura.php         # さくらサーバー用テストページ
├── debug_complete_sakura.php # 完全版デバッグページ
├── design_test.php         # デザインテストページ
├── career_database.sql     # ローカル用SQLファイル
├── career_database_sakura.sql # さくらサーバー用SQLファイル
├── .gitignore              # Git除外設定
└── README.md               # このファイル
```

## 🛠 使用技術
- **バックエンド**: PHP 8.x
- **データベース**: MySQL 8.x
- **フロントエンド**: HTML5, CSS3
- **アイコン**: Font Awesome 6.0
- **データベース接続**: PDO (PHP Data Objects)
- **デザイン**: モダンなグラデーション、レスポンシブデザイン

## 🗄 データベース構造
### テーブル一覧
1. **users** - ユーザー情報（クライアント・コンサルタント共通）
2. **consultants** - コンサルタント詳細情報
3. **messages** - メッセージデータ
4. **consultation_sessions** - 相談セッション情報

## 🚀 セットアップ手順

### ローカル環境
1. XAMPPまたはMAMPを起動
2. `career_database.sql` をMySQLにインポート
3. `db.php` の接続情報を確認
4. `http://localhost/career/index.php` でアクセス

### 本番環境（さくらサーバー）
1. ファイルをFTPでアップロード
2. `career_database_sakura.sql` をphpMyAdminでインポート
3. `db_sakura.php` の接続情報を設定
4. デプロイURLでアクセス

## 👥 作成者
**開発者**: nao1110  
**作成日**: 2025年8月10日

## 📄 ライセンス
MIT License
