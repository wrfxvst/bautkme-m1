<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'Вход в систему - Буквоежка';
$this->registerCss(<<<CSS
    .login-container {
        max-width: 400px;
        margin: 100px auto;
        padding: 40px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        animation: slideIn 0.5s ease-out;
    }
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .form-group {
        margin-bottom: 25px;
    }
    .form-control {
        height: 50px;
        border-radius: 10px;
        border: 2px solid #e0e0e0;
        padding: 0 15px;
        transition: all 0.3s ease;
        font-size: 16px;
    }
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    .form-control.error {
        border-color: #f56565;
        animation: shake 0.5s ease-in-out;
    }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    .error-message {
        color: #f56565;
        font-size: 14px;
        margin-top: 5px;
        opacity: 0;
        animation: fadeIn 0.3s ease-out forwards;
        animation-delay: 0.5s;
    }
    @keyframes fadeIn {
        to { opacity: 1; }
    }
    .btn-login {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        height: 50px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 16px;
        width: 100%;
        transition: all 0.3s ease;
    }
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }
    .btn-login:active {
        transform: translateY(0);
    }
    .login-logo {
        text-align: center;
        margin-bottom: 30px;
        color: #667eea;
        font-size: 36px;
    }
    .back-link {
        text-align: center;
        margin-top: 20px;
    }
CSS
);
?>

<div class="login-container">
    <div class="login-logo">
        <i class="fas fa-book"></i> Буквоежка
    </div>
    
    <h2 class="text-center mb-4">Вход в систему</h2>
    
    <?php $form = ActiveForm::begin([
        'id' => 'login-form',
        'enableClientValidation' => true,
        'enableAjaxValidation' => false,
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'form-label'],
            'errorOptions' => ['class' => 'error-message'],
        ],
    ]); ?>

    <?= $form->field($model, 'username')
        ->textInput([
            'autofocus' => true,
            'placeholder' => 'Введите ваш логин',
            'class' => 'form-control' . ($model->hasErrors('username') ? ' error' : '')
        ])
        ->label('Логин') ?>

    <?= $form->field($model, 'password')
        ->passwordInput([
            'placeholder' => 'Введите ваш пароль',
            'class' => 'form-control' . ($model->hasErrors('password') ? ' error' : '')
        ])
        ->label('Пароль') ?>

    <?= $form->field($model, 'rememberMe')->checkbox([
        'template' => "<div class=\"form-check\">{input} {label}</div>\n{error}",
        'class' => 'form-check-input'
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Войти', ['class' => 'btn-login', 'name' => 'login-button']) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <div class="back-link">
        <p>Нет аккаунта? <?= Html::a('Зарегистрируйтесь', ['site/register']) ?></p>
        <p><?= Html::a('← На главную', ['site/index']) ?></p>
    </div>
    
    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= Yii::$app->session->getFlash('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
</div>

<?php
$this->registerJs(<<<JS
    // Анимация ошибок валидации
    const form = document.getElementById('login-form');
    const inputs = form.querySelectorAll('input');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '' && this.hasAttribute('required')) {
                this.classList.add('error');
                const errorDiv = this.parentNode.querySelector('.error-message');
                if (errorDiv) errorDiv.textContent = 'Это поле обязательно для заполнения';
            }
        });
        
        input.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('error');
                const errorDiv = this.parentNode.querySelector('.error-message');
                if (errorDiv) errorDiv.textContent = '';
            }
        });
    });
    
    // Валидация при отправке
    form.addEventListener('submit', function(e) {
        let hasErrors = false;
        
        inputs.forEach(input => {
            if (input.hasAttribute('required') && input.value.trim() === '') {
                input.classList.add('error');
                const errorDiv = input.parentNode.querySelector('.error-message');
                if (errorDiv) {
                    errorDiv.textContent = 'Это поле обязательно для заполнения';
                    errorDiv.style.opacity = '1';
                }
                hasErrors = true;
            }
        });
        
        if (hasErrors) {
            e.preventDefault();
            // Анимация для всей формы при ошибке
            form.style.animation = 'none';
            setTimeout(() => {
                form.style.animation = 'shake 0.5s ease-in-out';
            }, 10);
        }
    });
JS
);
?>