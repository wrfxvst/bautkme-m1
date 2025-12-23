<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;

$this->title = 'Панель администратора - Буквоежка';
$this->params['breadcrumbs'][] = 'Панель администратора';

$this->registerCss(<<<CSS
    .admin-container {
        animation: fadeIn 0.5s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .admin-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        padding: 25px;
        margin-bottom: 30px;
    }
    .stat-card {
        text-align: center;
        padding: 20px;
        border-radius: 10px;
        color: white;
        margin-bottom: 20px;
    }
    .stat-total { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-pending { background: linear-gradient(135deg, #ed8936 0%, #ed64a6 100%); }
    .stat-published { background: linear-gradient(135deg, #48bb78 0%, #38b2ac 100%); }
    .stat-rejected { background: linear-gradient(135deg, #f56565 0%, #ed64a6 100%); }
    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        margin: 10px 0;
    }
    .stat-label {
        font-size: 1rem;
        opacity: 0.9;
    }
    .filter-form {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
    }
    .table-responsive {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .table {
        margin-bottom: 0;
    }
    .table thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 15px;
        font-weight: 600;
    }
    .table tbody tr {
        transition: all 0.3s ease;
    }
    .table tbody tr:hover {
        background-color: rgba(102, 126, 234, 0.05);
    }
    .status-badge {
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    .status-pending { background: #4299e1; color: white; }
    .status-published { background: #48bb78; color: white; }
    .status-rejected { background: #f56565; color: white; }
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    .btn-sm {
        padding: 5px 15px;
        border-radius: 8px;
        font-size: 14px;
    }
CSS
);
?>

<div class="container-fluid py-4">
    <div class="admin-container">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h2 fw-bold">
                    <i class="fas fa-tachometer-alt me-2"></i>Панель администратора
                </h1>
                <p class="text-muted">Управление карточками пользователей</p>
            </div>
        </div>
        
        <!-- Статистика -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card stat-total">
                    <i class="fas fa-book fa-2x"></i>
                    <div class="stat-number"><?= $dataProvider->totalCount ?></div>
                    <div class="stat-label">Всего карточек</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card stat-pending">
                    <i class="fas fa-clock fa-2x"></i>
                    <div class="stat-number"><?= \app\models\BookCard::find()->where(['status_id' => 1, 'is_active' => 1])->count() ?></div>
                    <div class="stat-label">На рассмотрении</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card stat-published">
                    <i class="fas fa-check-circle fa-2x"></i>
                    <div class="stat-number"><?= \app\models\BookCard::find()->where(['status_id' => 2, 'is_active' => 1])->count() ?></div>
                    <div class="stat-label">Опубликовано</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card stat-rejected">
                    <i class="fas fa-times-circle fa-2x"></i>
                    <div class="stat-number"><?= \app\models\BookCard::find()->where(['status_id' => 3, 'is_active' => 1])->count() ?></div>
                    <div class="stat-label">Отклонено</div>
                </div>
            </div>
        </div>
        
        <!-- Фильтры -->
        <div class="admin-card filter-form">
            <h5 class="mb-3"><i class="fas fa-filter me-2"></i>Фильтрация карточек</h5>
            <?php $form = ActiveForm::begin([
                'method' => 'get',
                'action' => ['index'],
                'options' => ['class' => 'row g-3']
            ]); ?>
            
            <div class="col-md-4">
                <label class="form-label">Статус</label>
                <?= Html::dropDownList('status_id', 
                    Yii::$app->request->get('status_id'), 
                    ['' => 'Все статусы'] + $statuses,
                    ['class' => 'form-select']
                ) ?>
            </div>
            
            <div class="col-md-4">
                <label class="form-label">Тип карточки</label>
                <?= Html::dropDownList('card_type', 
                    Yii::$app->request->get('card_type'), 
                    ['' => 'Все типы'] + $cardTypes,
                    ['class' => 'form-select']
                ) ?>
            </div>
            
            <div class="col-md-4 d-flex align-items-end">
                <div class="d-flex gap-2 w-100">
                    <?= Html::submitButton('<i class="fas fa-search me-2"></i>Применить', ['class' => 'btn btn-primary flex-grow-1']) ?>
                    <?= Html::a('<i class="fas fa-redo me-2"></i>Сбросить', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
                </div>
            </div>
            
            <?php ActiveForm::end(); ?>
        </div>
        
        <!-- Таблица карточек -->
        <div class="admin-card">
            <h5 class="mb-4"><i class="fas fa-list me-2"></i>Список карточек</h5>
            
            <div class="table-responsive">
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'layout' => "{items}\n{pager}",
                    'tableOptions' => ['class' => 'table table-hover'],
                    'columns' => [
                        ['class' => 'yii\grid\SerialColumn'],
                        
                        [
                            'attribute' => 'user.full_name',
                            'label' => 'Пользователь',
                            'format' => 'html',
                            'value' => function($model) {
                                return Html::encode($model->user->full_name ?? '') . '<br><small class="text-muted">' . 
                                       Html::encode($model->user->email ?? '') . '</small>';
                            }
                        ],
                        
                        [
                            'attribute' => 'title',
                            'label' => 'Книга',
                            'format' => 'html',
                            'value' => function($model) {
                                return '<strong>' . Html::encode($model->title) . '</strong><br>' . 
                                       '<small>' . Html::encode($model->author) . '</small>';
                            }
                        ],
                        
                        [
                            'attribute' => 'card_type',
                            'label' => 'Тип',
                            'format' => 'html',
                            'value' => function($model) {
                                $badgeClass = $model->card_type == 'share' ? 'bg-info' : 'bg-warning';
                                $typeText = $model->card_type == 'share' ? 'Поделиться' : 'Получить';
                                return '<span class="badge ' . $badgeClass . '">' . $typeText . '</span>';
                            }
                        ],
                        
                        [
                            'attribute' => 'status_id',
                            'label' => 'Статус',
                            'format' => 'html',
                            'value' => function($model) {
                                $statusClasses = [
                                    1 => 'status-pending',
                                    2 => 'status-published',
                                    3 => 'status-rejected'
                                ];
                                return '<span class="status-badge ' . ($statusClasses[$model->status_id] ?? '') . '">' . 
                                       Html::encode($model->statusName) . '</span>';
                            }
                        ],
                        
                        [
                            'attribute' => 'created_at',
                            'label' => 'Дата',
                            'format' => 'datetime',
                            'contentOptions' => ['style' => 'white-space: nowrap;']
                        ],
                        
                        [
                            'class' => 'yii\grid\ActionColumn',
                            'header' => 'Действия',
                            'template' => '{view} {publish} {reject}',
                            'buttons' => [
                                'view' => function($url, $model) {
                                    return Html::a('<i class="fas fa-eye"></i>', 
                                        ['update', 'id' => $model->id], 
                                        [
                                            'class' => 'btn btn-sm btn-info',
                                            'title' => 'Просмотр'
                                        ]
                                    );
                                },
                                'publish' => function($url, $model) {
                                    if ($model->status_id == 1) { // На рассмотрении
                                        return Html::a('<i class="fas fa-check"></i>', 
                                            ['publish', 'id' => $model->id], 
                                            [
                                                'class' => 'btn btn-sm btn-success',
                                                'title' => 'Опубликовать',
                                                'data' => [
                                                    'confirm' => 'Опубликовать эту карточку?',
                                                    'method' => 'post'
                                                ]
                                            ]
                                        );
                                    }
                                    return '';
                                },
                                'reject' => function($url, $model) {
                                    if ($model->status_id == 1) { // На рассмотрении
                                        return Html::button('<i class="fas fa-times"></i>', 
                                            [
                                                'class' => 'btn btn-sm btn-danger btn-reject',
                                                'title' => 'Отклонить',
                                                'data-id' => $model->id
                                            ]
                                        );
                                    }
                                    return '';
                                },
                            ],
                            'contentOptions' => ['class' => 'action-buttons']
                        ],
                    ],
                    'pager' => [
                        'options' => ['class' => 'pagination justify-content-center mt-4'],
                        'linkContainerOptions' => ['class' => 'page-item'],
                        'linkOptions' => ['class' => 'page-link'],
                        'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно для отклонения -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Отклонение карточки</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="reject-form">
                    <input type="hidden" name="id" id="reject-card-id">
                    <div class="mb-3">
                        <label class="form-label">Причина отклонения</label>
                        <textarea name="admin_comment" class="form-control" rows="4" 
                                  placeholder="Укажите причину отклонения карточки..." required></textarea>
                        <div class="invalid-feedback">Пожалуйста, укажите причину отклонения.</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-danger" id="confirm-reject">Отклонить</button>
            </div>
        </div>
    </div>
</div>

<?php
$js = <<<JS
// Обработка отклонения карточки
$(document).on('click', '.btn-reject', function() {
    const cardId = $(this).data('id');
    $('#reject-card-id').val(cardId);
    $('#rejectModal').modal('show');
});

$('#confirm-reject').click(function() {
    const form = $('#reject-form');
    const comment = form.find('textarea[name="admin_comment"]').val().trim();
    
    if (!comment) {
        form.find('textarea').addClass('is-invalid');
        return;
    }
    
    const cardId = $('#reject-card-id').val();
    
    // Создаем форму для отправки
    const \$form = $('<form>', {
        method: 'post',
        action: '/admin/reject?id=' + cardId
    }).hide();
    
    // Добавляем CSRF токен
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    $('<input>').attr({
        type: 'hidden',
        name: '_csrf',
        value: csrfToken
    }).appendTo(\$form);
    
    // Добавляем комментарий
    $('<input>').attr({
        type: 'hidden',
        name: 'admin_comment',
        value: comment
    }).appendTo(\$form);
    
    // Добавляем форму на страницу и отправляем
    $('body').append(\$form);
    \$form.submit();
});

// Сброс формы при закрытии модального окна
$('#rejectModal').on('hidden.bs.modal', function() {
    $('#reject-form')[0].reset();
    $('#reject-form textarea').removeClass('is-invalid');
});
JS;

$this->registerJs($js);
?>