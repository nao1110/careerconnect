<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareerConnect - あなたの未来を一緒に考える</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Hiragino Sans', 'Hiragino Kaku Gothic ProN', 'Yu Gothic', 'Meiryo', sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #667eea;
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
        }
        
        .nav-links a {
            text-decoration: none;
            color: #666;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: #667eea;
        }
        
        .hero {
            text-align: center;
            padding: 4rem 0;
            color: white;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #ff6b6b, #ffa726);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        .features {
            background: white;
            padding: 4rem 0;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .feature-card h3 {
            margin-bottom: 1rem;
            color: #333;
        }
        
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .section-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 3rem;
        }
        
        .stats {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 3rem 0;
            color: white;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 2rem 0;
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .nav-links {
                display: none;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-compass"></i> CareerConnect
                </div>
                <nav class="nav-links">
                    <a href="#features">サービス</a>
                    <a href="#about">About</a>
                    <a href="consultant_list_sakura.php">コンサルタント</a>
                    <a href="register_sakura.php">登録</a>
                    <a href="login_sakura.php">ログイン</a>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <h1>あなたの未来を一緒に考える</h1>
                <p>キャリアの悩み、転職への不安、新しい挑戦への迷い。<br>
                いつでもどこでも、あなたの味方がここにいます。</p>
                <div class="cta-buttons">
                    <a href="register_sakura.php" class="btn btn-primary">
                        <i class="fas fa-rocket"></i> 今すぐ始める
                    </a>
                    <a href="consultant_list_sakura.php" class="btn btn-secondary">
                        <i class="fas fa-users"></i> コンサルタントを見る
                    </a>
                </div>
            </div>
        </section>

        <section class="features" id="features">
            <div class="container">
                <h2 class="section-title">なぜCareerConnectなのか</h2>
                <p class="section-subtitle">あなたのキャリアを次のステージへ導く、3つの特徴</p>
                
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3>経験豊富なコンサルタント</h3>
                        <p>IT、営業、マーケティングなど、各分野の専門家があなたの相談に乗ります。実務経験に基づいた具体的なアドバイスを提供します。</p>
                        <a href="consultant_list_sakura.php" class="btn btn-primary" style="margin-top: 1rem;">
                            コンサルタント一覧
                        </a>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h3>24/7 メッセージサポート</h3>
                        <p>忙しい毎日でも大丈夫。メッセージ機能でいつでも相談できます。深夜でも休日でも、あなたのペースで相談を進められます。</p>
                        <a href="message_sakura.php" class="btn btn-primary" style="margin-top: 1rem;">
                            メッセージを見る
                        </a>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>あなただけのキャリアプラン</h3>
                        <p>画一的なアドバイスではなく、あなたの経験、スキル、目標に合わせたオーダーメイドのキャリアプランを一緒に作成します。</p>
                        <a href="profile_sakura.php" class="btn btn-primary" style="margin-top: 1rem;">
                            プロフィール作成
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="stats">
            <div class="container">
                <div class="stats-grid">
                    <div>
                        <div class="stat-number">1,000+</div>
                        <div>相談実績</div>
                    </div>
                    <div>
                        <div class="stat-number">50+</div>
                        <div>専門コンサルタント</div>
                    </div>
                    <div>
                        <div class="stat-number">95%</div>
                        <div>満足度</div>
                    </div>
                    <div>
                        <div class="stat-number">24h</div>
                        <div>サポート体制</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 CareerConnect. あなたの挑戦を応援します。</p>
            <p><a href="debug_complete_sakura.php" style="color: #bdc3c7;">システム診断</a></p>
        </div>
    </footer>
</body>
</html>
