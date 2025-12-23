<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Редактирование карточки - Буквоежка';
$this->params['breadcrumbs'][] = ['label' => 'Панель администратора', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Редактирование карточки';

$this->registerCss(<<<CSS
    .update-card-container {
        max-width: 800px;
        margin: 0 auto;
        animation: fadeIn 0.5s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .card-form {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        padding: 30px;
    }
    .form-group {
        margin-bottom: 25px;
    }
    .form-label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #2d3748;
        display: block;
    }
    .form-control, .form-select {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: white;
    }
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }
    .form-control.error, .form-select.error {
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
        display: block;
        opacity: 0;
        animation: fadeIn 0.3s ease-out forwards;
        animation-delay: 0.5s;
    }
    .btn-update {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 15px 40px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 50px;
    }
    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }
    .btn-update:active {
        transform: translateY(0);
    }
    .radio-group {
        display: flex;
        gap: 20px;
        margin-top: 10px;
    }
    .radio-label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        padding: 10px 20px;
        border-radius: 8px;
        border: 2px solid #e0e0e0;
        transition: all 0.3s ease;
    }
    .radio-label:hover {
        border-color: #667eea;
    }
    .radio-label.selected {
        border-color: #667eea;
        background: rgba(102, 126, 234, 0.1);
    }
    .radio-input {
        display: none;
    }
    .radio-custom {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #e0e0e0;
        position: relative;
        transition: all 0.3s ease;
    }
    .radio-label.selected .radio-custom {
        border-color: #667eea;
        background: #667eea;
    }
    .radio-label.selected .radio-custom::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: white;
    }
    .form-section {
        margin-bottom: 40px;
        padding-bottom: 40px;
        border-bottom: 1px solid #e0e0e0;
    }
    .form-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .form-section-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #667eea;
        display: inline-block;
    }
    .required-field::after {
        content: ' *';
        color: #f56565;
    }
    .help-text {
        font-size: 0.9rem;
        color: #718096;
        margin-top: 5px;
        display: block;
    }
    .back-link {
        margin-bottom: 30px;
    }
    .card-info {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 30px;
    }
    .info-row {
        display: flex;
        margin-bottom: 10px;
    }
    .info-label {
        font-weight: 600;
        min-width: 150px;
        color: #4a5568;
    }
    .info-value {
        color: #2d3748;
    }
    .admin-only {
        border-left: 4px solid #667eea;
        padding-left: 15px;
        margin-top: 20px;
    }
CSS
);
?>

<div class="container py-4">
    <div class="back-link">
        <?= Html::a('<i class="fas fa-arrow-left me-2"></i>Вернуться к списку', ['index'], [
            'class' => 'text-decoration-none'
        ]) ?>
    </div>
    
    <div class="update-card-container">
        <div class="card-form">
            <h1 class="h2 fw-bold mb-4">
                <i class="fas fa-edit me-2"></i>Редактирование карточки #<?= $model->id ?>
            </h1>
            
            <!-- Информация о карточке -->
            <div class="card-info">
                <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Информация о карточке</h5>
                <div class="info-row">
                    <div class="info-label">Пользователь:</div>
                    <div class="info-value">
                        <?= Html::encode($model->user->full_name ?? '') ?> 
                        (<?= Html::encode($model->user->email ?? '') ?>)
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Дата создания:</div>
                    <div class="info-value"><?= Yii::$app->formatter->asDatetime($model->created_at) ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Статус:</div>
                    <div class="info-value">
                        <?php
                        $statusClasses = [
                            1 => 'badge bg-primary',
                            2 => 'badge bg-success', 
                            3 => 'badge bg-danger',
                            4 => 'badge bg-secondary'
                        ];
                        ?>
                        <span class="<?= $statusClasses[$model->status_id] ?? 'badge bg-secondary' ?>">
                            <?= Html::encode($model->statusName) ?>
                        </span>
                    </div>
                </div>
                <?php if ($model->admin_comment): ?>
                <div class="info-row">
                    <div class="info-label">Комментарий админа:</div>
                    <div class="info-value text-danger"><?= nl2br(Html::encode($model->admin_comment)) ?></div>
                </div>
                <?php endif; ?>
            </div>
            
            <?php $form = ActiveForm::begin([
                'id' => 'update-card-form',
                'enableClientValidation' => true,
                'enableAjaxValidation' => false,
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{error}",
                    'labelOptions' => ['class' => 'form-label'],
                    'errorOptions' => ['class' => 'error-message'],
                ],
            ]); ?>
            
            <!-- Основная информация -->
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="fas fa-info-circle me-2"></i>Основная информация
                </h3>
                
                <?= $form->field($model, 'author')
                    ->textInput([
                        'placeholder' => 'Например: Лев Толстой',
                        'class' => 'form-control' . ($model->hasErrors('author') ? ' error' : ''),
                        'maxlength' => 200
                    ])
                    ->label('Автор книги <span class="required-field"></span>') ?>
                
                <?= $form->field($model, 'title')
                    ->textInput([
                        'placeholder' => 'Например: Война и мир',
                        'class' => 'form-control' . ($model->hasErrors('title') ? ' error' : ''),
                        'maxlength' => 200
                    ])
                    ->label('Название книги <span class="required-field"></span>') ?>
                
                <!-- Тип карточки (радиокнопки) -->
                <div class="form-group">
                    <label class="form-label">Тип карточки <span class="required-field"></span></label>
                    <div class="radio-group">
                        <?php foreach ($model->getCardTypeOptions() as $value => $label): ?>
                            <label class="radio-label <?= $model->card_type == $value ? 'selected' : '' ?>">
                                <input type="radio" 
                                       name="<?= $model->formName() ?>[card_type]" 
                                       value="<?= $value ?>" 
                                       class="radio-input" 
                                       <?= $model->card_type == $value ? 'checked' : '' ?>
                                       required>
                                <span class="radio-custom"></span>
                                <span><?= $label ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($model->hasErrors('card_type')): ?>
                        <div class="error-message" style="opacity: 1;">
                            <?= Html::encode($model->getFirstError('card_type')) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Дополнительная информация -->
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="fas fa-book-open me-2"></i>Дополнительная информация
                </h3>
                
                <?= $form->field($model, 'publisher')
                    ->textInput([
                        'placeholder' => 'Например: АСТ',
                        'class' => 'form-control' . ($model->hasErrors('publisher') ? ' error' : ''),
                        'maxlength' => 200
                    ])
                    ->label('Издательство') ?>
                
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'publication_year')
                            ->textInput([
                                'placeholder' => 'Например: 2020',
                                'class' => 'form-control' . ($model->hasErrors('publication_year') ? ' error' : ''),
                                'type' => 'number',
                                'min' => 1800,
                                'max' => date('Y'),
                                'oninput' => "if(this.value.length > 4) this.value = this.value.slice(0,4)"
                            ])
                            ->label('Год издания') ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'binding')
                            ->dropDownList(
                                $model->getBindingOptions(),
                                [
                                    'class' => 'form-select' . ($model->hasErrors('binding') ? ' error' : '')
                                ]
                            )
                            ->label('Переплет') ?>
                    </div>
                </div>
                
                <?= $form->field($model, 'condition_id')
                    ->dropDownList(
                        ['' => 'Выберите состояние книги...'] + $conditions,
                        [
                            'class' => 'form-select' . ($model->hasErrors('condition_id') ? ' error' : '')
                        ]
                    )
                    ->label('Состояние книги') ?>
            </div>
            
            <!-- Административные поля -->
            <div class="form-section admin-only">
                <h3 class="form-section-title">
                    <i class="fas fa-user-shield me-2"></i>Административные настройки
                </h3>
                
                <?= $form->field($model, 'status_id')
                    ->dropDownList(
                        $statuses,
                        [
                            'class' => 'form-select' . ($model->hasErrors('status_id') ? ' error' : '')
                        ]
                    )
                    ->label('Статус карточки') ?>
                
                <?= $form->field($model, 'admin_comment')
                    ->textarea([
                        'rows' => 4,
                        'placeholder' => 'Комментарий администратора...',
                        'class' => 'form-control' . ($model->hasErrors('admin_comment') ? ' error' : '')
                    ])
                    ->label('Комментарий администратора') ?>
                
                <?= $form->field($model, 'is_active')
                    ->checkbox([
                        'template' => "<div class=\"form-check\">{input} {label}</div>\n{error}",
                        'class' => 'form-check-input',
                        'labelOptions' => ['class' => 'form-check-label']
                    ])
                    ->label('Карточка активна') ?>
            </div>
            
            <!-- Кнопки -->
            <div class="form-group text-center pt-4">
                <?= Html::submitButton('<i class="fas fa-save me-2"></i>Сохранить изменения', [
                    'class' => 'btn-update',
                    'name' => 'update-button'
                ]) ?>
                
                <?= Html::a('<i class="fas fa-times me-2"></i>Отмена', ['index'], [
                    'class' => 'btn btn-outline-secondary ms-3'
                ]) ?>
            </div>
            
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    // Анимация при выборе радиокнопок
    document.querySelectorAll('.radio-input').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.radio-label').forEach(label => {
                label.classList.remove('selected');
            });
            this.closest('.radio-label').classList.add('selected');
        });
    });
    
    // Валидация формы
    const form = document.getElementById('update-card-form');
    const requiredInputs = form.querySelectorAll('[required]');
    
    requiredInputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('error');
                const errorDiv = this.parentNode.querySelector('.error-message');
                if (errorDiv) errorDiv.style.opacity = '0';
            }
        });
    });
    
    // Валидация радиокнопок
    const radioGroup = form.querySelector('.radio-group');
    if (radioGroup) {
        const radios = radioGroup.querySelectorAll('.radio-input');
        
        // Проверяем при отправке формы
        form.addEventListener('submit', function(e) {
            let hasSelected = false;
            radios.forEach(radio => {
                if (radio.checked) hasSelected = true;
            });
            
            if (!hasSelected) {
                e.preventDefault();
                const errorDiv = radioGroup.parentNode.querySelector('.error-message');
                if (errorDiv) {
                    errorDiv.textContent = 'Пожалуйста, выберите тип карточки';
                    errorDiv.style.opacity = '1';
                }
                
                // Анимация для группы радиокнопок
                radioGroup.style.animation = 'none';
                setTimeout(() => {
                    radioGroup.style.animation = 'shake 0.5s ease-in-out';
                }, 10);
            }
        });
    }
    
    function validateField(field) {
        const value = field.value.trim();
        let isValid = true;
        let errorMessage = '';
        
        if (field.hasAttribute('required') && value === '') {
            isValid = false;
            errorMessage = 'Это поле обязательно для заполнения';
        } else {
            // Дополнительные проверки
            switch(field.name) {
                case 'BookCard[publication_year]':
                    if (value && (parseInt(value) < 1800 || parseInt(value) > new Date().getFullYear())) {
                        isValid = false;
                        errorMessage = 'Введите корректный год издания (от 1800 до текущего года)';
                    }
                    break;
                case 'BookCard[author]':
                case 'BookCard[title]':
                    if (value.length > 200) {
                        isValid = false;
                        errorMessage = 'Максимальная длина - 200 символов';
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
            if (errorDiv) errorDiv.style.opacity = '0';
        }
        
        return isValid;
    }
    
    // Валидация при отправке формы
    form.addEventListener('submit', function(e) {
        let hasErrors = false;
        
        requiredInputs.forEach(input => {
            if (!validateField(input)) {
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
    
    // Подсказки для полей
    const yearInput = form.querySelector('[name="BookCard[publication_year]"]');
    if (yearInput) {
        yearInput.addEventListener('focus', function() {
            const helpText = document.createElement('small');
            helpText.className = 'help-text';
            helpText.textContent = 'Введите год от 1800 до ' + new Date().getFullYear();
            if (!this.parentNode.querySelector('.help-text')) {
                this.parentNode.appendChild(helpText);
            }
        });
        
        yearInput.addEventListener('blur', function() {
            const helpText = this.parentNode.querySelector('.help-text');
            if (helpText) helpText.remove();
        });
    }
    
    // Обработка статуса - показываем/скрываем поле комментария
    const statusSelect = form.querySelector('[name="BookCard[status_id]"]');
    const commentField = form.querySelector('[name="BookCard[admin_comment]"]');
    
    if (statusSelect && commentField) {
        function updateCommentField() {
            const status = parseInt(statusSelect.value);
            const commentContainer = commentField.closest('.form-group');
            
            if (status === 3) { // Отклонено
                commentContainer.style.display = 'block';
                commentField.setAttribute('required', 'required');
            } else {
                commentContainer.style.display = 'block'; // Всегда показываем, но не обязательно
                commentField.removeAttribute('required');
            }
        }
        
        statusSelect.addEventListener('change', updateCommentField);
        updateCommentField(); // Инициализация
    }
JS
);
?>