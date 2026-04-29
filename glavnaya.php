<?php
require_once 'db_connect.php';
$reviews_sql = "SELECT * FROM reviews WHERE is_approved = 1 ORDER BY created_at DESC LIMIT 3";
$reviews_result = $conn->query($reviews_sql);
$tours_sql = "SELECT * FROM tours WHERE is_hit = 1 AND is_active = 1 LIMIT 3";
$tours_result = $conn->query($tours_sql);
$total_tours_sql = "SELECT COUNT(*) as total FROM tours WHERE is_active = 1";
$total_tours_result = $conn->query($total_tours_sql);
$total_tours = $total_tours_result->fetch_assoc()['total'];
$clients_sql = "SELECT COUNT(DISTINCT client_email) as total FROM bookings WHERE status != 'отменено'";
$clients_result = $conn->query($clients_sql);
$total_clients = $clients_result->fetch_assoc()['total'];
?>



<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>От края до края - Туристическое агентство</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background-image: url('fon.webp');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        min-height: 100vh;
        padding-top: 120px;
    }

    /* Фиксированная шапка */
    .fixed-header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        transition: all 0.3s ease;
    }
    
    header {
        background-size: cover;
        background-position: center;
    }
    
    /* Общий стиль для блоков */
    .content-block {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        margin: 20px 0;
        transition: all 0.3s ease;
        border: 1px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(5px);
    }
    
    .content-block:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }

    /* Герой-секция */
    .hero-section {
        background: linear-gradient(135deg, rgba(0,123,255,0.9), rgba(0,86,179,0.9));
        border-radius: 20px;
        padding: 60px 40px;
        color: white;
        text-align: center;
        margin-bottom: 30px;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255,255,255,0.2);
    }
    
    .hero-section h1 {
        font-size: 3rem;
        font-weight: bold;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .hero-section p {
        font-size: 1.3rem;
        margin-bottom: 30px;
        opacity: 0.95;
    }

    /* Карточки преимуществ */
    .advantage-card {
        background: white;
        border-radius: 15px;
        padding: 30px 20px;
        height: 100%;
        transition: all 0.3s ease;
        text-align: center;
        border: 1px solid #eee;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    
    .advantage-card:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 20px 30px rgba(0,123,255,0.2);
        border-color: #007bff;
    }
    
    .advantage-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #007bff, #00a0ff);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 35px;
        transition: all 0.3s ease;
    }
    
    .advantage-card:hover .advantage-icon {
        transform: rotate(360deg);
        background: linear-gradient(135deg, #0056b3, #007bff);
    }

    /* Карточки туров */
    .tour-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    
    .tour-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 30px rgba(0,0,0,0.15);
    }
    
    .tour-img {
        height: 200px;
        background-size: cover;
        background-position: center;
        position: relative;
    }
    
    .tour-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #ffc107;
        color: #000;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }
    
    .tour-price {
        font-size: 24px;
        font-weight: bold;
        color: #007bff;
    }
    
    /* Карточки отзывов */
    .review-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        height: 100%;
        transition: all 0.3s ease;
        border-left: 4px solid #007bff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    
    .review-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 30px rgba(0,123,255,0.15);
        border-left-width: 8px;
    }
    
    .review-author {
        display: flex;
        align-items: center;
        margin-top: 15px;
    }
    
    .review-author i {
        font-size: 40px;
        color: #007bff;
        margin-right: 15px;
    }
    
    .rating-stars {
        color: #ffc107;
        font-size: 14px;
        margin-top: 5px;
    }

    /* Список преимуществ */
    .features-list {
        background: white;
        border-radius: 15px;
        padding: 25px;
        transition: all 0.3s ease;
    }
    
    .features-list:hover {
        transform: translateX(10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    
    .feature-item {
        padding: 15px;
        border-bottom: 1px solid #eee;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }
    
    .feature-item:last-child {
        border-bottom: none;
    }
    
    .feature-item:hover {
        background: linear-gradient(90deg, #f8f9fa, white);
        transform: translateX(15px);
        border-radius: 10px;
    }
    
    .feature-item i {
        color: #007bff;
        font-size: 24px;
        margin-right: 15px;
        transition: all 0.3s ease;
    }
    
    .feature-item:hover i {
        transform: scale(1.2);
        color: #0056b3;
    }

    /* Форма обратной связи */
    .contact-form {
        background: white;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.3rem rgba(0,123,255,0.15);
        transform: translateY(-2px);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #007bff, #0056b3);
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,123,255,0.3);
        background: linear-gradient(135deg, #0056b3, #003d80);
    }
    
    .btn-outline-primary {
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-outline-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,123,255,0.2);
    }

    #form-message {
        display: none;
        margin-top: 15px;
        padding: 10px;
        border-radius: 10px;
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        font-weight: normal;
    }
    
    .navbar-toggler {
        border: none;
        outline: none;
    }

    /* Футер */
    footer {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
        padding: 50px 0 20px;
        margin-top: 60px;
        position: relative;
    }
    
    footer::before {
        content: '';
        position: absolute;
        top: -20px;
        left: 0;
        width: 100%;
        height: 20px;
        background: linear-gradient(135deg, #007bff, #0056b3);
        clip-path: polygon(0 0, 100% 0, 50% 100%);
    }
    
    .footer-links a {
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        padding: 5px 0;
    }
    
    .footer-links a:hover {
        color: #ffd700;
        transform: translateX(8px);
    }
    
    .footer-title {
        font-size: 1.2rem;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 10px;
    }
    
    .footer-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 2px;
        background: #ffd700;
    }
    
    .social-icons a {
        display: inline-block;
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        text-align: center;
        line-height: 40px;
        margin-right: 10px;
        transition: all 0.3s ease;
    }
    
    .social-icons a:hover {
        background: #ffd700;
        transform: translateY(-5px) rotate(360deg);
    }
    
    .social-icons a i {
        color: white;
        font-size: 1.2rem;
    }
    
    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.1);
        margin-top: 40px;
        padding-top: 20px;
    }

    /* Адаптивность */
    @media (max-width: 768px) {
        body {
            padding-top: 200px;
        }
        
        .hero-section h1 {
            font-size: 2rem;
        }
        
        .hero-section p {
            font-size: 1.1rem;
        }
        
        .content-block {
            padding: 20px;
            margin: 15px 0;
        }
        .fixed-header .container {
            flex-direction: column !important;
            text-align: center;
        }
    
        .fixed-header .navbar {
            width: 100%;
            justify-content: center;
        }
    
        .navbar-nav .nav-item {
            padding: 5px 0;
        }
    }

    /* Анимация появления */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .content-block {
        animation: fadeInUp 0.6s ease-out;
    }
    
    .hero-section {
        animation: fadeInUp 0.8s ease-out;
    }
    .navbar-nav .nav-link {
    font-size: 1rem;
    font-weight: 500;
    padding: 8px 16px;
    transition: all 0.3s ease;
    border-radius: 8px;
}
    </style>
</head>
<body>
<header class="bg-primary text-white p-4 fixed-header">
  <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center" style="background-color: rgba(0, 0, 0, 0.4); padding: 10px; border-radius: 8px;">
    <a href="glavnaya.php" class="d-flex align-items-center mb-3 mb-md-0 text-decoration-none">
      <img src="1.png" alt="Логотип" style="height: 80px; width: auto; max-height: 80px;">
      <h1 class="h4 text-white mb-0 ms-3">От края до края</h1>
    </a>
    <nav class="navbar navbar-expand-md">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link text-white" href="about.php">О нас</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="tours.php">Туры</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="bron.php">Бронирование</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="contacts.php">Контакты</a></li>
        </ul>
      </div>
    </nav>
  </div>
</header>

<main class="container my-5">
    <!-- Герой-секция -->
    <div class="hero-section">
        <h1>Исследуйте Россию с "От края до края"!</h1>
        <p class="lead">Наши туры обеспечат вам уникальные моменты и комфортный отдых как для семей, так и для индивидуальных путешественников.</p>
        <a href="tours.php" class="btn btn-light btn-lg px-5 py-3 fw-bold">
            <i class="fas fa-search me-2"></i>Посмотреть туры
        </a>
        <a href="bron.php" class="btn btn-outline-light btn-lg px-5 py-3 fw-bold ms-3">
            <i class="fas fa-calendar-check me-2"></i>Забронировать
        </a>
    </div>

    <!-- Популярные туры из БД -->
    <div class="content-block">
        <h2 class="text-center mb-5">Популярные туры</h2>
        <div class="row g-4">
            <?php if ($tours_result && $tours_result->num_rows > 0): ?>
                <?php while($tour = $tours_result->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="tour-card">
                        <div class="tour-img" style="background-image: url('<?= htmlspecialchars($tour['image'] ?: 'default-tour.jpg') ?>')">
                            <?php if($tour['is_hot']): ?>
                                <div class="tour-badge">Горящий тур</div>
                            <?php elseif($tour['is_hit']): ?>
                                <div class="tour-badge" style="background: #28a745; color: white;">Хит</div>
                            <?php endif; ?>
                        </div>
                        <div class="p-3">
                            <h4><?= htmlspecialchars($tour['title']) ?></h4>
                            <p class="text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($tour['region']) ?> 
                                • <?= $tour['duration'] ?> дней
                            </p>
                            <div class="tour-price"><?= number_format($tour['price'], 0, '', ' ') ?> ₽</div>
                            <?php if($tour['old_price']): ?>
                                <small class="text-muted"><s><?= number_format($tour['old_price'], 0, '', ' ') ?> ₽</s></small>
                            <?php endif; ?>
                            <div class="mt-3">
                                <i class="fas fa-calendar-alt me-1"></i>
                                <?= date('d.m.Y', strtotime($tour['start_date'])) ?> - <?= date('d.m.Y', strtotime($tour['end_date'])) ?>
                            </div>
                            <a href="tour-detail.php?id=<?= $tour['id'] ?>" class="btn btn-primary w-100 mt-3">Подробнее</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">Туры временно недоступны</div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-4">
            <a href="tours.php" class="btn btn-outline-primary">
                <i class="fas fa-list me-2"></i>Все туры (<?= $total_tours ?>)
            </a>
        </div>
    </div>

    <!-- Преимущества в карточках -->
    <div class="content-block">
        <h2 class="text-center mb-5">Наши преимущества</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h4>Большой выбор туров</h4>
                    <p class="text-muted"><?= $total_tours ?> маршрутов по России для любого бюджета и интересов.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4>Онлайн бронирование</h4>
                    <p class="text-muted">Легко забронируйте тур и оплатите его через сайт в несколько кликов.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4>Круглосуточная поддержка</h4>
                    <p class="text-muted">Наши менеджеры готовы помочь вам в любое время 24/7.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Почему выбирают нас (список с иконками) -->
    <div class="content-block">
        <h2 class="text-center mb-5">Почему выбирают нас</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="features-list">
                    <div class="feature-item">
                        <i class="fas fa-user-tie"></i>
                        <div>
                            <h5 class="mb-1">Опытные гиды и организаторы</h5>
                            <p class="text-muted mb-0">Профессионалы с многолетним стажем</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <div>
                            <h5 class="mb-1">Гарантия качества и безопасности</h5>
                            <p class="text-muted mb-0">Все туры сертифицированы</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-heart"></i>
                        <div>
                            <h5 class="mb-1">Индивидуальный подход</h5>
                            <p class="text-muted mb-0">Учитываем все пожелания</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="features-list">
                    <div class="feature-item">
                        <i class="fas fa-tags"></i>
                        <div>
                            <h5 class="mb-1">Лучшие цены и скидки</h5>
                            <p class="text-muted mb-0">Постоянные акции и спецпредложения</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h5 class="mb-1">Работаем с 2010 года</h5>
                            <p class="text-muted mb-0">16 лет успешной работы</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-smile"></i>
                        <div>
                            <h5 class="mb-1">Довольных клиентов</h5>
                            <p class="text-muted mb-0">Более <?= number_format($total_clients, 0, '', ' ') ?> туристов выбрали нас</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Отзывы клиентов из БД -->
    <div class="content-block">
        <h2 class="text-center mb-5">Отзывы наших клиентов</h2>
        <div class="row g-4">
            <?php if ($reviews_result && $reviews_result->num_rows > 0): ?>
                <?php while($review = $reviews_result->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="review-card">
                        <i class="fas fa-quote-left text-primary opacity-50 mb-3" style="font-size: 30px;"></i>
                        <p class="mb-3">"<?= htmlspecialchars(mb_substr($review['comment'], 0, 150)) ?><?= strlen($review['comment']) > 150 ? '...' : '' ?>"</p>
                        <div class="review-author">
                            <i class="fas fa-user-circle"></i>
                            <div>
                                <strong><?= htmlspecialchars($review['author_name']) ?></strong>
                                <?php if($review['author_city']): ?>
                                    <small class="text-muted d-block"><?= htmlspecialchars($review['author_city']) ?></small>
                                <?php endif; ?>
                                <div class="rating-stars">
                                    <?php for($i = 1; $i <= $review['rating']; $i++): ?>
                                        <i class="fas fa-star"></i>
                                    <?php endfor; ?>
                                    <?php for($i = $review['rating']; $i < 5; $i++): ?>
                                        <i class="far fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>Отзывов пока нет. Будьте первым, кто поделится впечатлениями!</p>
                    <a href="contacts.php" class="btn btn-outline-primary">Оставить отзыв</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

<!-- Форма обратной связи (обновленная) -->
<div class="content-block">
    <h2 class="text-center mb-4">Свяжитесь с нами</h2>
    <p class="text-center text-muted mb-5">Оставьте заявку и мы подберем для вас идеальный тур</p>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form class="contact-form" id="contactForm" action="send-message.php" method="POST">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Ваше имя <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="Иван Иванов" required />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="ivan@mail.ru" required />
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Сообщение <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="message" id="message" rows="5" placeholder="Напишите ваш вопрос или пожелание..." required></textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="agree" name="agree" required>
                            <label class="form-check-label text-muted" for="agree">
                                Я согласен на обработку персональных данных <span class="text-danger">*</span>
                            </label>
                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary px-5 py-3">
                            <i class="fas fa-paper-plane me-2"></i>Отправить сообщение
                        </button>
                        <div id="form-message" class="mt-3"></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</main>

<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-4">
        <h5 class="footer-title">О компании</h5>
        <p>Туристическое агентство "От края до края" предлагает уникальные путешествия по России с 2010 года. Мы знаем о России всё и готовы показать вам самые красивые места нашей страны.</p>
        <div class="social-icons">
          <a href="#"><i class="fab fa-vk"></i></a>
          <a href="#"><i class="fab fa-telegram"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-youtube"></i></a>
          <a href="#"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>
      
      <div class="col-md-2 mb-4">
        <h5 class="footer-title">Навигация</h5>
        <ul class="list-unstyled footer-links">
          <li class="mb-2"><a href="glavnaya.php">Главная</a></li>
          <li class="mb-2"><a href="about.php">О нас</a></li>
          <li class="mb-2"><a href="tours.php">Туры</a></li>
          <li class="mb-2"><a href="bron.php">Бронирование</a></li>
          <li class="mb-2"><a href="contacts.php">Контакты</a></li>
        </ul>
      </div>
      
      <div class="col-md-3 mb-4">
        <h5 class="footer-title">Популярные туры</h5>
        <ul class="list-unstyled footer-links">
          <li class="mb-2"><a href="tours.php?region=Центральная%20Россия">Золотое кольцо</a></li>
          <li class="mb-2"><a href="tours.php?region=Сибирь">Байкал</a></li>
          <li class="mb-2"><a href="tours.php?region=Алтай">Алтай</a></li>
          <li class="mb-2"><a href="tours.php?region=Дальний%20Восток">Камчатка</a></li>
          <li class="mb-2"><a href="tours.php?region=Северо-Запад">Карелия</a></li>
        </ul>
      </div>
      
      <div class="col-md-3 mb-4">
        <h5 class="footer-title">Контакты</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> г. Ярославль, ул. Пушкина, д. 10</li>
          <li class="mb-2"><i class="fas fa-phone me-2"></i> +7 910 123-45-67</li>
          <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@otkraya.ru</li>
          <li class="mb-2"><i class="fas fa-clock me-2"></i> Пн-Пт: 10:00 - 20:00</li>
        </ul>
      </div>
    </div>
    
    <div class="footer-bottom">
      <div class="row">
        <div class="col-md-6 text-center text-md-start">
          <p class="mb-0">&copy; 2026 "От края до края". Все права защищены.</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
          <a href="#" class="text-white me-3 text-decoration-none">Политика конфиденциальности</a>
          <a href="#" class="text-white text-decoration-none">Пользовательское соглашение</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
    link.addEventListener('click', () => {
        const navbarCollapse = document.querySelector('.navbar-collapse');
        if (navbarCollapse.classList.contains('show')) {
            const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                toggle: false
            });
            bsCollapse.hide();
            }
        });
    });

    window.addEventListener('resize', function() {
        const navbarCollapse = document.querySelector('.navbar-collapse');
        if (window.innerWidth > 768 && navbarCollapse.classList.contains('show')) {
            const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                toggle: false
            });
            bsCollapse.hide();
        }
    });

// Обработка формы обратной связи (AJAX отправка)
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Проверка чекбокса согласия
    var agreeCheckbox = document.getElementById('agree');
    if (!agreeCheckbox.checked) {
        var messageDiv = document.getElementById('form-message');
        messageDiv.style.display = 'block';
        messageDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>Необходимо согласие на обработку персональных данных';
        messageDiv.style.background = '#f8d7da';
        messageDiv.style.color = '#721c24';
        
        setTimeout(function() {
            messageDiv.style.display = 'none';
        }, 5000);
        return;
    }
    
    var formData = new FormData(this);
    var messageDiv = document.getElementById('form-message');
    
    fetch('send-message.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        messageDiv.style.display = 'block';
        if (data.success) {
            messageDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i>' + data.message;
            messageDiv.style.background = '#d4edda';
            messageDiv.style.color = '#155724';
            document.getElementById('contactForm').reset();
        } else {
            messageDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>' + data.message;
            messageDiv.style.background = '#f8d7da';
            messageDiv.style.color = '#721c24';
        }
        
        setTimeout(function() {
            messageDiv.style.display = 'none';
        }, 5000);
    })
    .catch(error => {
        messageDiv.style.display = 'block';
        messageDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>Ошибка отправки. Попробуйте позже.';
        messageDiv.style.background = '#f8d7da';
        messageDiv.style.color = '#721c24';
    });
});

    // Эффект тени при скролле для шапки
    window.addEventListener('scroll', function() {
        var header = document.querySelector('header');
        if (window.scrollY > 50) {
            header.style.boxShadow = '0 5px 20px rgba(0,0,0,0.3)';
        } else {
            header.style.boxShadow = 'none';
        }
    });
</script>
</body>
</html>

<?php $conn->close(); ?>