<?php
use yii\helpers\Html;
use yii\widgets\ListView;
use yii\data\ActiveDataProvider;
use yii\widgets\Pjax;

$this->title = 'Мои карточки - Буквоежка';
$this->params['breadcrumbs'][] = 'Мои карточки';

$this->registerCss(<<<CSS
    .card-container {
        animation: fadeIn 0.5s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .book-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 15px 20px;
    }
    .status-badge {
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    .status-new { background: #4299e1; color: white; }
    .status-published { background: #48bb78; color: white; }
    .status-rejected { background: #f56565; color: white; }
    .status-unrelevant { background: #a0aec0; color: white; }
    .card-type {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 12px;
        margin-left: 10px;
    }
    .type-share { background: rgba(102, 126, 234, 0.1); color: #667eea; }
    .type-want { background: rgba(72, 187, 120, 0.1); color: #48bb78; }
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #718096;
    }
    .empty-state i {
        font-size: 60px;
        margin-bottom: 20px;
        color: #cbd5e0;
    }
    .tab-content {
        animation: slideUp 0.3s ease-out;
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .btn-action {
        padding: 5px 15px;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    .btn-action:hover {
        transform: translateY(-2px);
    }
CSS
);
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2 fw-bold">
                <i class="fas fa-address-card me-2"></i>Мои карточки
            </h1>
            <p class="text-muted">Здесь вы можете управлять своими карточками книг</p>
        </div>
        <div class="col-md-4 text-end">
            <?= Html::a('<i class="fas fa-plus me-2"></i>Создать карточку', ['create'], [
                'class' => 'btn btn-primary btn-lg px-4'
            ]) ?>
        </div>
    </div>
    
    <ul class="nav nav-tabs mb-4" id="cardTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button" role="tab">
                Активные карточки <span class="badge bg-primary ms-2"><?= $dataProvider->totalCount ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="archive-tab" data-bs-toggle="tab" data-bs-target="#archive" type="button" role="tab">
                Архив <span class="badge bg-secondary ms-2"><?= $archivedProvider->totalCount ?></span>
            </button>
        </li>
    </ul>
    
    <div class="tab-content" id="cardTabsContent">
        <div class="tab-pane fade show active" id="active" role="tabpanel">
            <?php Pjax::begin(['id' => 'active-cards']); ?>
            
            <?php if ($dataProvider->totalCount > 0): ?>
                <div class="row">
                    <?= ListView::widget([
                        'dataProvider' => $dataProvider,
                        'itemView' => '_card_item',
                        'layout' => "{items}\n<div class='row'><div class='col-12'>{pager}</div></div>",
                        'options' => ['class' => 'card-container'],
                        'itemOptions' => ['class' => 'col-md-6 col-lg-4'],
                        'pager' => [
                            'options' => ['class' => 'pagination justify-content-center mt-4'],
                            'linkContainerOptions' => ['class' => 'page-item'],
                            'linkOptions' => ['class' => 'page-link'],
                            'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],
                        ],
                    ]) ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h4>Нет активных карточек</h4>
                    <p>Создайте свою первую карточку книги</p>
                    <?= Html::a('Создать карточку', ['create'], [
                        'class' => 'btn btn-primary mt-3'
                    ]) ?>
                </div>
            <?php endif; ?>
            
            <?php Pjax::end(); ?>
        </div>
        
        <div class="tab-pane fade" id="archive" role="tabpanel">
            <?php Pjax::begin(['id' => 'archived-cards']); ?>
            
            <?php if ($archivedProvider->totalCount > 0): ?>
                <div class="row">
                    <?= ListView::widget([
                        'dataProvider' => $archivedProvider,
                        'itemView' => '_card_item_archived',
                        'layout' => "{items}\n<div class='row'><div class='col-12'>{pager}</div></div>",
                        'options' => ['class' => 'card-container'],
                        'itemOptions' => ['class' => 'col-md-6 col-lg-4'],
                        'pager' => [
                            'options' => ['class' => 'pagination justify-content-center mt-4'],
                            'linkContainerOptions' => ['class' => 'page-item'],
                            'linkOptions' => ['class' => 'page-link'],
                            'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],
                        ],
                    ]) ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-archive"></i>
                    <h4>Архив пуст</h4>
                    <p>Здесь появятся отклоненные или неактуальные карточки</p>
                </div>
            <?php endif; ?>
            
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    // Обработка удаления карточек с подтверждением
    $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        
        Swal.fire({
            title: 'Удалить карточку?',
            text: 'Вы уверены, что хотите удалить эту карточку? Это действие нельзя отменить.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Да, удалить',
            cancelButtonText: 'Отмена'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post(url, {}, function(response) {
                    $.pjax.reload({container: '#active-cards', timeout: 1000});
                    Swal.fire('Удалено!', 'Карточка успешно удалена.', 'success');
                }).fail(function() {
                    Swal.fire('Ошибка!', 'Не удалось удалить карточку.', 'error');
                });
            }
        });
    });
    
    // Обработка отметки как неактуальной
    $(document).on('click', '.btn-unrelevant', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        
        Swal.fire({
            title: 'Сделать неактуальной?',
            text: 'Карточка будет перемещена в архив и станет невидимой для других пользователей.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Да, переместить в архив',
            cancelButtonText: 'Отмена'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post(url, {}, function(response) {
                    $.pjax.reload({container: '#active-cards', timeout: 1000});
                    $.pjax.reload({container: '#archived-cards', timeout: 1000});
                    Swal.fire('Перемещено!', 'Карточка перемещена в архив.', 'success');
                }).fail(function() {
                    Swal.fire('Ошибка!', 'Не удалось обновить карточку.', 'error');
                });
            }
        });
    });
JS
);
?>