<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Контакты - Туристическое агентство "От края до края"</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    body {
        font-family: Arial, sans-serif;
        background-image: url('fon.webp');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        min-height: 100vh;
        padding-top: 120px;
    }
    
    .fixed-header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        transition: all 0.3s ease;
    }
    
    .contact-block {
        background: rgba(255,255,255,0.95);
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .contact-block:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    .info-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        height: 100%;
        transition: all 0.3s ease;
        border-left: 4px solid #007bff;
    }
    
    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .info-icon {
        width: 60px;
        height: 60px;
        background: #007bff;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }
    
    .info-card:hover .info-icon {
        transform: rotate(360deg);
        background: #0056b3;
    }
    
    .social-link {
        display: inline-block;
        width: 50px;
        height: 50px;
        background: #f8f9fa;
        color: #007bff;
        border-radius: 50%;
        text-align: center;
        line-height: 50px;
        margin-right: 10px;
        font-size: 20px;
        transition: all 0.3s ease;
    }
    
    .social-link:hover {
        background: #007bff;
        color: white;
        transform: translateY(-5px) rotate(360deg);
    }
    
    .map-container {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    
    .working-hours li {
        padding: 10px 0;
        border-bottom: 1px dashed #dee2e6;
        display: flex;
        justify-content: space-between;
    }
    
    .working-hours li:last-child {
        border-bottom: none;
    }
    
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
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid #dee2e6;
        padding: 12px;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
        transform: scale(1.02);
    }
    
    .btn-send {
        background: #007bff;
        color: white;
        padding: 12px 30px;
        border-radius: 10px;
        border: none;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    
    .btn-send:hover {
        background: #0056b3;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .alert-message {
        display: none;
        margin-top: 15px;
        border-radius: 10px;
    }

    .navbar-toggler {
        border: none;
        outline: none;
    }

    /* Адаптивность для мобильных устройств */
    @media (max-width: 768px) {
    body {
        padding-top: 200px;
    }
    
    /* Заголовок */
    .text-center.mb-5 {
        margin-bottom: 25px !important;
    }
    
    .text-center.mb-5 h2 {
        font-size: 1.5rem;
    }
    
    .text-center.mb-5 .lead {
        font-size: 0.95rem;
        padding: 0 10px;
    }
    
    /* Карточки контактов */
    .row.g-4.mb-5 {
        margin-bottom: 20px !important;
    }
    
    .info-card {
        padding: 20px;
        text-align: center;
    }
    
    .info-icon {
        width: 50px;
        height: 50px;
        font-size: 20px;
        margin: 0 auto 15px;
    }
    
    .info-card h5 {
        font-size: 1.1rem;
        margin-bottom: 10px;
    }
    
    .info-card p {
        font-size: 13px;
        margin-bottom: 5px;
    }
    
    .info-card .working-hours li {
        font-size: 12px;
        padding: 8px 0;
    }

    .rating-input {
    display: flex;
    flex-direction: column;
}

    .stars {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }

    .stars input {
        display: none;
    }

    .stars label {
        font-size: 30px;
        color: #ddd;
        cursor: pointer;
        transition: all 0.3s ease;
        padding: 0 3px;
    }

    .stars label:hover,
    .stars label:hover ~ label,
    .stars input:checked ~ label {
        color: #ffc107;
        transform: scale(1.1);
    }
    
    /* Блоки контактов */
    .contact-block {
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .contact-block h4 {
        font-size: 1.2rem;
        margin-bottom: 15px;
    }
    
    /* Карта */
    .map-container iframe {
        height: 250px;
    }
    
    /* Как добраться */
    .mt-4 h5 {
        font-size: 1rem;
    }
    
    .mt-4 ul {
        padding-left: 20px;
    }
    
    .mt-4 ul li {
        font-size: 12px;
        margin-bottom: 5px;
    }
    
    /* Форма обратной связи */
    .form-control, .form-select {
        padding: 8px 12px;
        font-size: 14px;
    }
    
    .form-label {
        font-size: 13px;
        margin-bottom: 5px;
    }
    
    .btn-send {
        padding: 10px 20px;
        font-size: 14px;
    }
    
    .form-check-label {
        font-size: 12px;
    }
    
    /* Социальные сети */
    .social-link {
        width: 40px;
        height: 40px;
        line-height: 40px;
        font-size: 18px;
        margin: 0 5px 10px;
    }
    
    /* Аккордеон FAQ */
    .accordion-button {
        padding: 12px 15px;
        font-size: 13px;
    }
    
    .accordion-body {
        padding: 12px 15px;
        font-size: 12px;
    }
    
    /* Сообщение об успехе */
    .alert-message {
        font-size: 12px;
        padding: 10px;
    }
}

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
    </style>
</head>
<body>
<header class="bg-primary text-white p-4 fixed-header">
  <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center" style="background-color: rgba(0, 0, 0, 0.4); padding: 10px; border-radius: 8px;">
    <a href="glavnaya.html" class="d-flex align-items-center mb-3 mb-md-0 text-decoration-none">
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
    <!-- Заголовок -->
    <div class="text-center mb-5" style="margin: 10px; text-shadow: 0 0 10px rgba(0, 0, 0, 0.7);">
        <h2 class="text-white mb-3">Наши контакты</h2>
        <p class="lead text-white">Всегда готовы ответить на ваши вопросы и помочь с выбором тура</p>
    </div>

    <!-- Контактная информация -->
    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h5>Адрес офиса</h5>
                <p class="mb-0">г. Ярославль, ул. Пушкина, д. 10</p>
                <p>офис 205 (2 этаж)</p>
                <small class="text-muted">Бизнес-центр "Плаза"</small>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h5>Телефоны</h5>
                <p class="mb-1"><strong>Отдел бронирования:</strong></p>
                <p>+7 910 123-45-67</p>
                <p class="mb-1"><strong>Горячая линия:</strong></p>
                <p>8 800 123-45-67</p>
                <small class="text-muted">Звонок по России бесплатный</small>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h5>Email</h5>
                <p class="mb-1"><strong>Общие вопросы:</strong></p>
                <p>info@otkraya.ru</p>
                <p class="mb-1"><strong>Бронирование:</strong></p>
                <p>booking@otkraya.ru</p>
                <p class="mb-1"><strong>Отдел туризма:</strong></p>
                <p>tours@otkraya.ru</p>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h5>График работы</h5>
                <ul class="list-unstyled working-hours">
                    <li><span>Понедельник-пятница:</span> <span>10:00 - 20:00</span></li>
                    <li><span>Суббота:</span> <span>11:00 - 17:00</span></li>
                    <li><span>Воскресенье:</span> <span>Выходной</span></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Карта и форма обратной связи -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="contact-block h-100">
                <h4 class="mb-4"><i class="fas fa-map me-2"></i>Как нас найти</h4>
                <div class="map-container">
                    <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A0a9b7a0b3c6c8e5c9c6c8e5c9c6c8e5&source=constructor" width="100%" height="400" frameborder="0"></iframe>
                </div>
                <div class="mt-4">
                    <h5>Как добраться:</h5>
                    <ul>
                        <li><strong>На автобусе:</strong> ост. "Площадь Пушкина" (автобусы 5, 12, 25)</li>
                        <li><strong>На автомобиле:</strong> парковка перед зданием (первые 30 минут бесплатно)</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
    <div class="contact-block h-100">
        <h4 class="mb-4"><i class="fas fa-star me-2"></i>Оставить отзыв</h4>
        <p class="text-muted mb-4">Поделитесь впечатлениями о нашем туре. Ваше мнение очень важно для нас!</p>
        
        <form id="reviewForm" action="submit_review.php" method="POST">
            <div class="row g-3">
                <!-- Выбор тура (tour_id) -->
                <div class="col-md-12">
                    <label class="form-label">Тур, который вы посетили *</label>
                    <select class="form-select" id="tour_id" name="tour_id" required>
                        <option value="">Выберите тур...</option>
                        <?php
                        // Подключение к БД для получения списка туров
                        require_once 'db_connect.php';
                        $tours_list_sql = "SELECT id, title FROM tours WHERE is_active = 1 ORDER BY start_date DESC";
                        $tours_list_result = $conn->query($tours_list_sql);
                        while($t = $tours_list_result->fetch_assoc()):
                        ?>
                            <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['title']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <!-- Имя автора (author_name) -->
                <div class="col-md-6">
                    <label class="form-label">Ваше имя *</label>
                    <input type="text" class="form-control" id="author_name" name="author_name" required>
                </div>
                
                <!-- Город (author_city) -->
                <div class="col-md-6">
                    <label class="form-label">Город</label>
                    <input type="text" class="form-control" id="author_city" name="author_city" placeholder="Например: Москва">
                </div>
                
                <!-- Рейтинг (rating) -->
                <div class="col-md-12">
                    <label class="form-label">Оценка тура *</label>
                    <div class="rating-input mb-2">
                        <div class="stars">
                            <input type="radio" name="rating" id="star5" value="5" required><label for="star5">★</label>
                            <input type="radio" name="rating" id="star4" value="4"><label for="star4">★</label>
                            <input type="radio" name="rating" id="star3" value="3"><label for="star3">★</label>
                            <input type="radio" name="rating" id="star2" value="2"><label for="star2">★</label>
                            <input type="radio" name="rating" id="star1" value="1"><label for="star1">★</label>
                        </div>
                    </div>
                </div>
                
                <!-- Заголовок отзыва (title) -->
                <div class="col-md-12">
                    <label class="form-label">Заголовок отзыва *</label>
                    <input type="text" class="form-control" id="review_title" name="review_title" placeholder="Коротко о главном" required>
                </div>
                
                <!-- Текст отзыва (comment) -->
                <div class="col-md-12">
                    <label class="form-label">Ваш отзыв *</label>
                    <textarea class="form-control" id="comment" name="comment" rows="5" placeholder="Расскажите о своих впечатлениях..." required></textarea>
                </div>
                
                <!-- Дата тура (tour_date) -->
                <div class="col-md-12">
                    <label class="form-label">Дата поездки</label>
                    <input type="date" class="form-control" id="tour_date" name="tour_date">
                    <small class="text-muted">Укажите примерную дату вашего путешествия</small>
                </div>
                
                <!-- Согласие -->
                <div class="col-md-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="agree" required>
                        <label class="form-check-label" for="agree">
                            Я согласен на обработку персональных данных и публикацию отзыва на сайте
                        </label>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <button type="submit" class="btn-send w-100">
                        <i class="fas fa-paper-plane me-2"></i>Отправить отзыв
                    </button>
                </div>
                <div class="col-md-12">
                    <div class="alert alert-success alert-message" id="successMessage" style="display: none;">
                        <i class="fas fa-check-circle me-2"></i>Спасибо за отзыв! Он будет опубликован после проверки модератором.
                    </div>
                    <div class="alert alert-danger alert-message" id="errorMessage" style="display: none;">
                        <i class="fas fa-exclamation-circle me-2"></i>Ошибка при отправке. Попробуйте позже.
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
    </div>

    <!-- Социальные сети -->
    <div class="contact-block text-center">
        <h4 class="mb-4">Мы в социальных сетях</h4>
        <p>Подписывайтесь, чтобы быть в курсе новых туров и акций</p>
        <div class="mt-4">
            <a href="#" class="social-link"><i class="fab fa-vk"></i></a>
            <a href="#" class="social-link"><i class="fab fa-telegram"></i></a>
            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
            <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
            <a href="#" class="social-link"><i class="fab fa-viber"></i></a>
        </div>
    </div>

    <!-- Часто задаваемые вопросы -->
    <div class="contact-block">
        <h4 class="mb-4"><i class="fas fa-question-circle me-2"></i>Часто задаваемые вопросы</h4>
        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        Как забронировать тур?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Вы можете забронировать тур онлайн на нашем сайте, по телефону +7 910 123-45-67 или лично в нашем офисе. После бронирования мы вышлем подтверждение на email.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                        Какие способы оплаты?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Мы принимаем наличные, банковские карты (Visa, Mastercard, МИР), а также безналичный расчет для юридических лиц.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                        Можно ли вернуть тур?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Да, возврат возможен согласно договору оферты. Подробные условия возврата указаны в разделе "Пользовательское соглашение".
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                        Нужна ли виза для путешествий по России?
                    </button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Для граждан России виза не требуется. Для иностранных граждан необходимо оформление визы в зависимости от страны происхождения.
                    </div>
                </div>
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

    // Фиксированная шапка
    window.addEventListener('scroll', function() {
        var header = document.querySelector('header');
        if (window.scrollY > 50) {
            header.style.boxShadow = '0 5px 20px rgba(0,0,0,0.3)';
        } else {
            header.style.boxShadow = 'none';
        }
    });

    // Обработка формы
    document.getElementById('reviewForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    var formData = new FormData(this);
    
    fetch('submit_review.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('successMessage').style.display = 'block';
            document.getElementById('errorMessage').style.display = 'none';
            document.getElementById('reviewForm').reset();
            
            // Сброс звезд рейтинга
            document.querySelectorAll('.stars input').forEach(radio => {
                radio.checked = false;
            });
            
            setTimeout(function() {
                document.getElementById('successMessage').style.display = 'none';
            }, 5000);
        } else {
            document.getElementById('errorMessage').style.display = 'block';
            document.getElementById('successMessage').style.display = 'none';
            
            setTimeout(function() {
                document.getElementById('errorMessage').style.display = 'none';
            }, 5000);
        }
    })
    .catch(error => {
        document.getElementById('errorMessage').style.display = 'block';
        document.getElementById('successMessage').style.display = 'none';
        
        setTimeout(function() {
            document.getElementById('errorMessage').style.display = 'none';
        }, 5000);
    });
});
</script>
</body>
</html>