<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'Регистрация - Буквоежка';
$this->registerCss(<<<CSS
    .register-container {
        max-width: 500px;
        margin: 50px auto;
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
    .btn-register {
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
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }
    .btn-register:active {
        transform: translateY(0);
    }
    .register-logo {
        text-align: center;
        margin-bottom: 30px;
        color: #667eea;
        font-size: 36px;
    }
    .back-link {
        text-align: center;
        margin-top: 20px;
    }
    .password-strength {
        height: 4px;
        background: #e0e0e0;
        border-radius: 2px;
        margin-top: 5px;
        overflow: hidden;
    }
    .strength-bar {
        height: 100%;
        width: 0%;
        transition: width 0.3s ease;
    }
    .strength-weak { background: #f56565; }
    .strength-medium { background: #ed8936; }
    .strength-strong { background: #48bb78; }
    .phone-input {
        font-family: monospace;
    }
CSS
);
?>

<div class="register-container">
    <div class="register-logo">
        <i class="fas fa-book"></i> Буквоежка
    </div>
    
    <h2 class="text-center mb-4">Регистрация</h2>
    
    <?php $form = ActiveForm::begin([
        'id' => 'register-form',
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
            'placeholder' => 'Придумайте логин (латиница, минимум 6 символов)',
            'class' => 'form-control' . ($model->hasErrors('username') ? ' error' : ''),
            'pattern' => '[a-zA-Z0-9_]{6,}',
            'title' => 'Только латинские буквы, цифры и подчеркивания, минимум 6 символов'
        ])
        ->label('Логин *') ?>

    <?= $form->field($model, 'password_input')
        ->passwordInput([
            'placeholder' => 'Придумайте пароль (минимум 6 символов)',
            'class' => 'form-control' . ($model->hasErrors('password') ? ' error' : ''),
            'minlength' => 6
        ])
        ->label('Пароль *') ?>

    <?= $form->field($model, 'password_repeat')
        ->passwordInput([
            'placeholder' => 'Повторите пароль',
            'class' => 'form-control' . ($model->hasErrors('password_repeat') ? ' error' : '')
        ])
        ->label('Повторите пароль *') ?>

    <?= $form->field($model, 'full_name')
        ->textInput([
            'placeholder' => 'Иванов Иван Иванович',
            'class' => 'form-control' . ($model->hasErrors('full_name') ? ' error' : ''),
            'pattern' => '[А-Яа-яёЁ\s]+',
            'title' => 'Только кириллические буквы и пробелы'
        ])
        ->label('ФИО *') ?>

    <?= $form->field($model, 'phone')
        ->textInput([
            'placeholder' => '+7(999)-123-45-67',
            'class' => 'form-control phone-input' . ($model->hasErrors('phone') ? ' error' : ''),
            'pattern' => '\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}',
            'title' => 'Формат: +7(XXX)-XXX-XX-XX'
        ])
        ->label('Телефон *') ?>

    <?= $form->field($model, 'email')
        ->input('email', [
            'placeholder' => 'example@mail.ru',
            'class' => 'form-control' . ($model->hasErrors('email') ? ' error' : '')
        ])
        ->label('Email *') ?>

    <div class="form-group">
        <?= Html::submitButton('Зарегистрироваться', [
            'class' => 'btn-register',
            'name' => 'register-button'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <div class="back-link">
        <p>Уже есть аккаунт? <?= Html::a('Войдите', ['site/login']) ?></p>
        <p><?= Html::a('← На главную', ['site/index']) ?></p>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    // Маска для телефона
    const phoneInput = document.getElementById('user-phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            
            if (value.length > 0) {
                if (!value.startsWith('7')) {
                    value = '7' + value;
                }
                
                let formatted = '+7(';
                if (value.length > 1) formatted += value.substring(1, 4);
                if (value.length >= 4) formatted += ')-' + value.substring(4, 7);
                if (value.length >= 7) formatted += '-' + value.substring(7, 9);
                if (value.length >= 9) formatted += '-' + value.substring(9, 11);
                
                this.value = formatted.substring(0, 17);
            }
        });
    }
    
    // Проверка сложности пароля
    const passwordInput = document.getElementById('user-password_input');
    const strengthBar = document.createElement('div');
    strengthBar.className = 'strength-bar';
    const strengthContainer = document.createElement('div');
    strengthContainer.className = 'password-strength';
    strengthContainer.appendChild(strengthBar);
    
    if (passwordInput) {
        passwordInput.parentNode.appendChild(strengthContainer);
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 6) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;
            
            let width = strength * 25;
            if (width > 100) width = 100;
            
            strengthBar.style.width = width + '%';
            strengthBar.className = 'strength-bar ';
            
            if (strength < 2) {
                strengthBar.classList.add('strength-weak');
            } else if (strength < 4) {
                strengthBar.classList.add('strength-medium');
            } else {
                strengthBar.classList.add('strength-strong');
            }
        });
    }
    
    // Валидация формы
    const form = document.getElementById('register-form');
    const inputs = form.querySelectorAll('input[required]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('error');
                const errorDiv = this.parentNode.querySelector('.error-message');
                if (errorDiv) errorDiv.textContent = '';
            }
        });
    });
    
    function validateField(field) {
        const value = field.value.trim();
        let isValid = true;
        let errorMessage = '';
        
        if (value === '') {
            isValid = false;
            errorMessage = 'Это поле обязательно для заполнения';
        } else {
            switch(field.id) {
                case 'user-username':
                    if (!/^[a-zA-Z0-9_]{6,}$/.test(value)) {
                        isValid = false;
                        errorMessage = 'Логин: только латиница, цифры и _, минимум 6 символов';
                    }
                    break;
                case 'user-password':
                    if (value.length < 6) {
                        isValid = false;
                        errorMessage = 'Пароль должен содержать минимум 6 символов';
                    }
                    break;
                case 'user-full_name':
                    if (!/^[А-Яа-яёЁ\s]+$/.test(value)) {
                        isValid = false;
                        errorMessage = 'ФИО должно содержать только кириллические буквы и пробелы';
                    }
                    break;
                case 'user-phone':
                    if (!/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/.test(value)) {
                        isValid = false;
                        errorMessage = 'Телефон должен быть в формате +7(XXX)-XXX-XX-XX';
                    }
                    break;
                case 'user-email':
                    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                        isValid = false;
                        errorMessage = 'Введите корректный email адрес';
                    }
                    break;
            }
        }
        
        if (!isValid) {
            field.classList.add('error');
            const errorDiv = field.parentNode.querySelector('.error-message');
            if (errorDiv) {
                errorDiv.textContent = errorMessage;
                errorDiv.style.opacity = '1';
            }
        } else {
            field.classList.remove('error');
            const errorDiv = field.parentNode.querySelector('.error-message');
            if (errorDiv) errorDiv.textContent = '';
        }
        
        return isValid;
    }
    
    // Проверка повторного пароля
    const passwordRepeat = document.getElementById('user-password_repeat');
    if (passwordRepeat && passwordInput) {
        passwordRepeat.addEventListener('blur', function() {
            if (this.value !== passwordInput.value) {
                this.classList.add('error');
                const errorDiv = this.parentNode.querySelector('.error-message');
                if (errorDiv) {
                    errorDiv.textContent = 'Пароли не совпадают';
                    errorDiv.style.opacity = '1';
                }
            }
        });
    }
    
    form.addEventListener('submit', function(e) {
        let hasErrors = false;
        
        inputs.forEach(input => {
            if (!validateField(input)) {
                hasErrors = true;
            }
        });
        
        // Проверка паролей
        if (passwordInput && passwordRepeat && 
            passwordInput.value !== passwordRepeat.value) {
            passwordRepeat.classList.add('error');
            const errorDiv = passwordRepeat.parentNode.querySelector('.error-message');
            if (errorDiv) {
                errorDiv.textContent = 'Пароли не совпадают';
                errorDiv.style.opacity = '1';
            }
            hasErrors = true;
        }
        
        if (hasErrors) {
            e.preventDefault();
            form.style.animation = 'none';
            setTimeout(() => {
                form.style.animation = 'shake 0.5s ease-in-out';
            }, 10);
        }
    });
JS
);
?>