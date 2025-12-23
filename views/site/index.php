<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Буквоежка - Обмен книгами';
$this->registerCss(<<<CSS
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .hero-section {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        padding: 40px;
        margin-top: 50px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .slider-container {
        width: 100%;
        height: 400px;
        overflow: hidden;
        position: relative;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    .slider-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0;
        left: 0;
        opacity: 0;
        transition: opacity 1s ease-in-out;
    }
    .slider-image.active {
        opacity: 1;
    }
    .slider-controls {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 10px;
        z-index: 10;
    }
    .slider-btn {
        background: rgba(255,255,255,0.8);
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        transition: all 0.3s ease;
    }
    .slider-btn:hover {
        background: white;
        transform: scale(1.1);
    }
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    .feature-icon {
        font-size: 50px;
        color: #667eea;
        margin-bottom: 20px;
    }
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }
CSS
);

$this->registerJs(<<<JS
    class ImageSlider {
        constructor(containerId, images, interval = 2000) {
            this.container = document.getElementById(containerId);
            this.images = images;
            this.interval = interval;
            this.currentIndex = 0;
            this.timer = null;
            this.init();
        }
        
        init() {
            this.createSlider();
            this.startAutoSlide();
            this.setupControls();
        }
        
        createSlider() {
            this.images.forEach((img, index) => {
                const imgElement = document.createElement('img');
                imgElement.src = img.src;
                imgElement.alt = img.alt;
                imgElement.className = 'slider-image';
                if (index === 0) imgElement.classList.add('active');
                this.container.appendChild(imgElement);
            });
        }
        
        showSlide(index) {
            const slides = this.container.querySelectorAll('.slider-image');
            slides.forEach(slide => slide.classList.remove('active'));
            slides[index].classList.add('active');
            this.currentIndex = index;
        }
        
        nextSlide() {
            let nextIndex = (this.currentIndex + 1) % this.images.length;
            this.showSlide(nextIndex);
        }
        
        prevSlide() {
            let prevIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
            this.showSlide(prevIndex);
        }
        
        startAutoSlide() {
            this.timer = setInterval(() => this.nextSlide(), this.interval);
        }
        
        stopAutoSlide() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        }
        
        setupControls() {
            const controlsDiv = document.createElement('div');
            controlsDiv.className = 'slider-controls';
            
            const prevBtn = document.createElement('button');
            prevBtn.className = 'slider-btn';
            prevBtn.innerHTML = '❮';
            prevBtn.onclick = () => {
                this.stopAutoSlide();
                this.prevSlide();
                this.startAutoSlide();
            };
            
            const nextBtn = document.createElement('button');
            nextBtn.className = 'slider-btn';
            nextBtn.innerHTML = '❯';
            nextBtn.onclick = () => {
                this.stopAutoSlide();
                this.nextSlide();
                this.startAutoSlide();
            };
            
            controlsDiv.appendChild(prevBtn);
            controlsDiv.appendChild(nextBtn);
            this.container.appendChild(controlsDiv);
            
            // Пауза при наведении
            this.container.addEventListener('mouseenter', () => this.stopAutoSlide());
            this.container.addEventListener('mouseleave', () => this.startAutoSlide());
        }
    }
    
    // Инициализация слайдера
    const sliderImages = [
        {src: '/images/slider/book1.jpg', alt: 'Классическая литература'},
        {src: '/images/slider/book2.jpg', alt: 'Современные бестселлеры'},
        {src: '/images/slider/book3.jpg', alt: 'Научная литература'},
        {src: '/images/slider/book4.jfif', alt: 'Детские книги'}
    ];
    
    new ImageSlider('slider-container', sliderImages, 2000);
JS
);
?>

<div class="container">
    <div class="hero-section">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold text-primary mb-4">
                    <i class="fas fa-book-reader"></i> Буквоежка
                </h1>
                <p class="lead mb-4">
                    Книжный портал для обмена литературой между читателями. 
                    Находите новые книги, делитесь своими и расширяйте кругозор!
                </p>
                
                <div class="slider-container" id="slider-container">
                    <!-- Слайдер будет создан через JavaScript -->
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 text-center p-4">
                            <div class="feature-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <h5>Обмен книгами</h5>
                            <p>Делитесь книгами, которые уже прочитали, и находите новые</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 text-center p-4">
                            <div class="feature-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h5>Сообщество</h5>
                            <p>Присоединяйтесь к сообществу любителей чтения</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-5">
                    <h3 class="mb-4">Начните прямо сейчас!</h3>
                    <?php if (Yii::$app->user->isGuest): ?>
                        <div class="d-flex gap-3">
                            <?= Html::a('Регистрация', ['site/register'], [
                                'class' => 'btn btn-primary btn-lg px-5'
                            ]) ?>
                            <?= Html::a('Вход', ['site/login'], [
                                'class' => 'btn btn-outline-primary btn-lg px-5'
                            ]) ?>
                        </div>
                    <?php else: ?>
                        <div class="d-flex gap-3">
                            <?= Html::a('Мои карточки', ['card/index'], [
                                'class' => 'btn btn-primary btn-lg px-5'
                            ]) ?>
                            <?= Html::a('Создать карточку', ['card/create'], [
                                'class' => 'btn btn-outline-primary btn-lg px-5'
                            ]) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card p-5">
                    <h3 class="mb-4 text-center">Преимущества платформы</h3>
                    
                    <div class="list-group list-group-flush">
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                    <i class="fas fa-check text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Бесплатный обмен</h6>
                                    <p class="mb-0 text-muted">Обменивайтесь книгами без комиссий</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                    <i class="fas fa-shield-alt text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Безопасность</h6>
                                    <p class="mb-0 text-muted">Все карточки проверяются администрацией</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                    <i class="fas fa-mobile-alt text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Адаптивный дизайн</h6>
                                    <p class="mb-0 text-muted">Удобно использовать на любых устройствах</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                    <i class="fas fa-search text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Поиск по категориям</h6>
                                    <p class="mb-0 text-muted">Находите книги по автору, жанру или году</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>