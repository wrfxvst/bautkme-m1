<?php
use yii\helpers\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" data-bs-theme="light">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="theme-color" content="#667eea">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> - Буквоежка</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<?php
NavBar::begin([
    'brandLabel' => '<i class="fas fa-book me-2"></i>Буквоежка',
    'brandUrl' => Yii::$app->homeUrl,
    'options' => [
        'class' => 'navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top',
        'style' => 'padding: 10px 0;'
    ],
    'innerContainerOptions' => ['class' => 'container-fluid'],
]);

$menuItems = [];

if (Yii::$app->user->isGuest) {
    $menuItems[] = ['label' => 'Главная', 'url' => ['/site/index']];
    $menuItems[] = ['label' => 'Регистрация', 'url' => ['/site/register']];
    $menuItems[] = ['label' => 'Вход', 'url' => ['/site/login']];
} else {
    if (Yii::$app->user->identity->isAdmin()) {
        $menuItems[] = ['label' => 'Панель администратора', 'url' => ['/admin/index']];
    } else {
        $menuItems[] = ['label' => 'Мои карточки', 'url' => ['/card/index']];
        $menuItems[] = ['label' => 'Создать карточку', 'url' => ['/card/create']];
    }
    
    $menuItems[] = '<li class="nav-item">'
        . Html::beginForm(['/site/logout'], 'post', ['class' => 'd-flex'])
        . Html::submitButton(
            'Выход (' . Yii::$app->user->identity->username . ')',
            ['class' => 'btn btn-link nav-link']
        )
        . Html::endForm()
        . '</li>';
}

echo Nav::widget([
    'options' => ['class' => 'navbar-nav ms-auto align-items-center'],
    'items' => $menuItems,
    'encodeLabels' => false,
]);

NavBar::end();
?>

<div class="container-fluid mt-5 pt-4">
    <div class="row">
        <div class="col-12">
            <?= Breadcrumbs::widget([
                'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                'homeLink' => [
                    'label' => '<i class="fas fa-home"></i> Главная',
                    'url' => ['/site/index'],
                    'encode' => false,
                ],
                'options' => ['class' => 'breadcrumb bg-light p-3 rounded mb-4'],
            ]) ?>
            
            <?php if (Yii::$app->session->hasFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= Yii::$app->session->getFlash('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (Yii::$app->session->hasFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?= Yii::$app->session->getFlash('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?= $content ?>
        </div>
    </div>
</div>

<footer class="footer mt-5 py-4 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="mb-0">
                    &copy; Буквоежка <?= date('Y') ?> - Портал обмена книгами
                </p>
            </div>
            <div class="col-md-6 text-end">
                <p class="mb-0">
                    <i class="fas fa-mobile-alt me-2"></i>Адаптивный дизайн
                    <span class="badge bg-primary ms-2">390px+</span>
                </p>
            </div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>

<!-- Мобильное меню -->
<div class="mobile-menu d-lg-none">
    <div class="mobile-menu-overlay"></div>
    <div class="mobile-menu-content">
        <div class="mobile-menu-header">
            <h5><i class="fas fa-book me-2"></i>Буквоежка</h5>
            <button class="mobile-menu-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="mobile-menu-body">
            <?= Nav::widget([
                'options' => ['class' => 'flex-column'],
                'items' => $menuItems,
                'encodeLabels' => false,
            ]); ?>
        </div>
    </div>
</div>

<script>
// Мобильное меню
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.navbar-toggler');
    const mobileMenu = document.querySelector('.mobile-menu');
    const closeBtn = document.querySelector('.mobile-menu-close');
    const overlay = document.querySelector('.mobile-menu-overlay');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            mobileMenu.classList.add('active');
        });
    }
    
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            mobileMenu.classList.remove('active');
        });
    }
    
    if (overlay) {
        overlay.addEventListener('click', function() {
            mobileMenu.classList.remove('active');
        });
    }
    
    // Предотвращение отправки пустых форм
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredInputs = this.querySelectorAll('input[required]');
            let isValid = true;
            
            requiredInputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('is-invalid');
                    
                    // Создаем сообщение об ошибке, если его нет
                    if (!input.nextElementSibling || !input.nextElementSibling.classList.contains('invalid-feedback')) {
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'invalid-feedback';
                        errorDiv.textContent = 'Это поле обязательно для заполнения';
                        input.parentNode.appendChild(errorDiv);
                    }
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                
                // Анимация ошибки
                this.style.animation = 'none';
                setTimeout(() => {
                    this.style.animation = 'shake 0.5s ease-in-out';
                }, 10);
            }
        });
    });
});
</script>

</body>
</html>
<?php $this->endPage() ?>