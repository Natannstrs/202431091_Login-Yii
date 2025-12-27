<?php

/** @var yii\web\View $this */
/** @var app\models\User $user */
/** @var string $loginTime */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Dashboard - Yii2';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Html::encode($this->title) ?></title>
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5; 
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .navbar h1 { 
            font-size: 26px;
            font-weight: 600;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px 24px;
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .navbar a:hover { 
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        .container { 
            max-width: 1200px; 
            margin: 50px auto; 
            padding: 0 30px; 
        }
        .welcome-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        .welcome-card h2 {
            color: #333;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
            font-size: 28px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 20px;
        }
        .info-row {
            display: contents;
        }
        .info-label { 
            font-weight: 600;
            color: #666;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .info-value { 
            color: #333;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        .badge-admin { 
            background: linear-gradient(135deg, #ff6b6b 0%, #ff8e53 100%);
            color: white; 
        }
        .badge-user { 
            background: linear-gradient(135deg, #51cf66 0%, #37b679 100%);
            color: white; 
        }
        .badge-yii2 { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; 
            margin-left: 10px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 35px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card .icon { 
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.95;
        }
        .stat-card h3 { 
            font-size: 20px;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .stat-card p { 
            opacity: 0.9;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>
            Dashboard 
            <span class="badge-yii2">Yii2</span>
        </h1>
        <?= Html::a('Logout', ['site/logout'], [
            'data-method' => 'post',
            'class' => 'logout-btn'
        ]) ?>
    </div>
    
    <div class="container">
        <div class="welcome-card">
            <h2>👋 Selamat Datang, <?= Html::encode($user->username) ?>!</h2>
            
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Username:</div>
                    <div class="info-value"><?= Html::encode($user->username) ?></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Email:</div>
                    <div class="info-value"><?= Html::encode($user->email) ?></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Role:</div>
                    <div class="info-value">
                        <span class="badge badge-<?= Html::encode($user->role) ?>">
                            <?= strtoupper(Html::encode($user->role)) ?>
                        </span>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Login Time:</div>
                    <div class="info-value"><?= Html::encode($loginTime) ?></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">User ID:</div>
                    <div class="info-value">#<?= Html::encode($user->id) ?></div>
                </div>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">✓</div>
                <h3>Login Berhasil</h3>
                <p>Autentikasi sukses dilakukan</p>
            </div>
            <div class="stat-card">
                <div class="icon">🔒</div>
                <h3>Session Aman</h3>
                <p>Protected dengan regeneration</p>
            </div>
            <div class="stat-card">
                <div class="icon">⚡</div>
                <h3>Yii2 Framework</h3>
                <p>Implementation berhasil</p>
            </div>
        </div>
    </div>
</body>
</html>