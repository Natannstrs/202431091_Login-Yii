<?php

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Login - Yii2';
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 420px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }
        .login-header h2 { 
            color: #333; 
            font-size: 28px;
            margin-bottom: 10px;
        }
        .badge { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; 
            padding: 6px 14px; 
            border-radius: 20px; 
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }
        .form-group { 
            margin-bottom: 25px; 
        }
        label { 
            display: block; 
            margin-bottom: 8px; 
            color: #555; 
            font-weight: 600;
            font-size: 14px;
        }
        input[type="text"], 
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        input[type="text"]:focus, 
        input[type="password"]:focus { 
            outline: none; 
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .has-error input {
            border-color: #ef4444;
        }
        .help-block {
            color: #ef4444;
            font-size: 13px;
            margin-top: 6px;
            display: block;
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-login:hover { 
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }
        .btn-login:active {
            transform: translateY(0);
        }
        .info-box {
            background: linear-gradient(135deg, #e0e7ff 0%, #f3e8ff 100%);
            padding: 18px;
            border-radius: 10px;
            margin-top: 25px;
            font-size: 13px;
            border-left: 4px solid #667eea;
        }
        .info-box strong {
            color: #667eea;
            display: block;
            margin-bottom: 8px;
        }
        .info-box p {
            margin: 4px 0;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h2>Login System</h2>
            <span class="badge">Yii2 Framework</span>
        </div>
        
        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'options' => ['class' => 'login-form'],
            'fieldConfig' => [
                'template' => '<div class="form-group">{label}{input}{error}</div>',
                'errorOptions' => ['class' => 'help-block'],
            ],
        ]); ?>

            <?= $form->field($model, 'username')->textInput([
                'autofocus' => true,
                'placeholder' => 'Masukkan username Anda'
            ])->label('Username') ?>

            <?= $form->field($model, 'password')->passwordInput([
                'placeholder' => 'Masukkan password Anda'
            ])->label('Password') ?>

            <div class="form-group">
                <?= Html::submitButton('Masuk', [
                    'class' => 'btn-login', 
                    'name' => 'login-button'
                ]) ?>
            </div>

        <?php ActiveForm::end(); ?>
    
    </div>
</body>
</html>