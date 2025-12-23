<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var $model \app\models\BookCard */
$statusClass = '';
switch($model->status_id) {
    case 1: $statusClass = 'status-new'; break;
    case 2: $statusClass = 'status-published'; break;
    case 3: $statusClass = 'status-rejected'; break;
    case 4: $statusClass = 'status-unrelevant'; break;
}
?>
<div class="book-card card h-100">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <span class="status-badge <?= $statusClass ?>">
                <?= Html::encode($model->statusName) ?>
            </span>
            <span class="card-type type-<?= $model->card_type ?>">
                <?= $model->card_type == 'share' ? 'Готов поделиться' : 'Хочу получить' ?>
            </span>
        </div>
        <div class="dropdown">
            <button class="btn btn-sm btn-light rounded-circle" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-ellipsis-v"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <?php if ($model->canDelete()): ?>
                <li>
                    <?= Html::a('<i class="fas fa-trash me-2"></i>Удалить', 
                        ['delete', 'id' => $model->id], 
                        [
                            'class' => 'dropdown-item btn-delete',
                            'data' => ['confirm' => 'Вы уверены?', 'method' => 'post']
                        ]
                    ) ?>
                </li>
                <?php endif; ?>
                <?php if ($model->canMarkUnrelevant()): ?>
                <li>
                    <?= Html::a('<i class="fas fa-archive me-2"></i>Не актуальна', 
                        ['mark-unrelevant', 'id' => $model->id], 
                        [
                            'class' => 'dropdown-item btn-unrelevant',
                            'data' => ['method' => 'post']
                        ]
                    ) ?>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    <div class="card-body">
        <h5 class="card-title text-truncate"><?= Html::encode($model->title) ?></h5>
        <h6 class="card-subtitle mb-3 text-muted">
            <i class="fas fa-user-edit me-1"></i>
            <?= Html::encode($model->author) ?>
        </h6>
        
        <div class="row mb-3">
            <?php if ($model->publisher): ?>
            <div class="col-12">
                <small class="text-muted">
                    <i class="fas fa-building me-1"></i>
                    <?= Html::encode($model->publisher) ?>
                    <?php if ($model->publication_year): ?>
                        , <?= $model->publication_year ?> г.
                    <?php endif; ?>
                </small>
            </div>
            <?php endif; ?>
            
            <?php if ($model->binding): ?>
            <div class="col-12 mt-2">
                <small class="text-muted">
                    <i class="fas fa-book me-1"></i>
                    Переплет: <?= $model->bindingName ?>
                </small>
            </div>
            <?php endif; ?>
            
            <?php if ($model->condition): ?>
            <div class="col-12 mt-2">
                <small class="text-muted">
                    <i class="fas fa-star me-1"></i>
                    Состояние: <?= Html::encode($model->condition->name) ?>
                </small>
            </div>
            <?php endif; ?>
        </div>
        
        <?php if ($model->admin_comment && $model->status_id == 3): ?>
        <div class="alert alert-warning p-3 mt-3" style="font-size: 0.9rem;">
            <strong><i class="fas fa-exclamation-triangle me-1"></i>Причина отклонения:</strong>
            <div class="mt-1"><?= nl2br(Html::encode($model->admin_comment)) ?></div>
        </div>
        <?php endif; ?>
    </div>
    <div class="card-footer bg-transparent">
        <small class="text-muted">
            <i class="far fa-clock me-1"></i>
            Создано: <?= Yii::$app->formatter->asDate($model->created_at, 'php:d.m.Y H:i') ?>
        </small>
    </div>
</div>