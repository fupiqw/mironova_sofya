<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Очищаем все данные формы при GET-запросе (обычная загрузка страницы)
    $_POST = [];
}

// Получаем ID тура из URL (если перешли с страницы туров)
$tour_id = isset($_GET['tour_id']) ? (int)$_GET['tour_id'] : 0;

// Получаем информацию о туре из БД
$tour_info = null;
if ($tour_id > 0) {
    $tour_sql = "SELECT * FROM tours WHERE id = $tour_id AND is_active = 1";
    $tour_result = $conn->query($tour_sql);
    $tour_info = $tour_result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Бронирование тура - Туристическое агентство "От края до края"</title>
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
    
    .booking-container {
        background: rgba(255,255,255,0.95);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .tour-summary {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        border-left: 5px solid #007bff;
    }
    
    .step-indicator {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        position: relative;
    }
    
    .step {
        flex: 1;
        text-align: center;
        position: relative;
    }
    
    .step::before {
        content: '';
        position: absolute;
        top: 25px;
        left: 0;
        width: 100%;
        height: 2px;
        background: #dee2e6;
        z-index: 1;
    }
    
    .step:first-child::before {
        left: 50%;
        width: 50%;
    }
    
    .step:last-child::before {
        width: 50%;
    }
    
    .step-number {
        width: 50px;
        height: 50px;
        background: white;
        border: 2px solid #dee2e6;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-weight: bold;
        position: relative;
        z-index: 2;
        background: white;
        transition: all 0.3s ease;
    }
    
    .step.active .step-number {
        background: #007bff;
        border-color: #007bff;
        color: white;
        transform: scale(1.1);
    }
    
    .step.completed .step-number {
        background: #28a745;
        border-color: #28a745;
        color: white;
    }
    
    .booking-form {
        display: none;
    }
    
    .booking-form.active {
        display: block;
    }
    
    .price-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .price-total {
        font-size: 32px;
        color: #007bff;
        font-weight: bold;
    }
    
    .btn-next, .btn-prev {
        padding: 12px 30px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    
    .btn-next:hover, .btn-prev:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .confirmation-details {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 25px;
        margin: 20px 0;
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
    
    .error-message {
        background: #f8d7da;
        color: #721c24;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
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
    
    /* Контейнер бронирования */
    .booking-container {
        padding: 20px 15px;
    }
    
    .booking-container h2 {
        font-size: 1.5rem;
        margin-bottom: 20px;
    }
    
    /* Индикатор шагов */
    .step-indicator {
        margin-bottom: 20px;
    }
    
    .step-number {
        width: 35px;
        height: 35px;
        font-size: 14px;
        margin-bottom: 5px;
    }
    
    .step::before {
        top: 17px;
    }
    
    .step div:last-child {
        font-size: 10px;
    }
    
    /* Форма - шаг 1 */
    .booking-form h4 {
        font-size: 1.2rem;
        margin-bottom: 15px;
    }
    
    /* Блок с ценой (правая колонка) */
    .col-md-4 {
        margin-top: 20px;
    }
    
    .price-card {
        padding: 15px;
    }
    
    .price-card h5 {
        font-size: 1.1rem;
    }
    
    .price-card p {
        font-size: 14px;
        margin-bottom: 8px;
    }
    
    .price-card h4 {
        font-size: 1.2rem;
    }
    
    /* Кнопки */
    .btn-next, .btn-prev {
        padding: 8px 20px;
        font-size: 14px;
    }
    
    /* Карточки туристов */
    .card-header {
        font-size: 14px;
        padding: 10px 15px;
    }
    
    .card-body {
        padding: 15px;
    }
    
    .card-body label {
        font-size: 12px;
    }
    
    .card-body .form-control {
        font-size: 13px;
        padding: 8px 10px;
    }
    
    /* Подтверждение */
    .confirmation-details {
        padding: 15px;
    }
    
    .confirmation-details h5 {
        font-size: 1rem;
        margin-bottom: 10px;
    }
    
    .confirmation-details p {
        font-size: 13px;
        margin-bottom: 8px;
    }
    
    .form-check-label {
        font-size: 12px;
    }
    
    /* Оплата */
    .alert-info {
        font-size: 13px;
        padding: 12px;
    }
    
    .alert-info i {
        font-size: 14px;
    }
    
    /* Форма оплаты */
    .col-md-6 label {
        font-size: 13px;
    }
    
    .col-md-6 .form-control {
        font-size: 14px;
        padding: 8px 12px;
    }
    
    /* Кнопка оплаты */
    .btn-success {
        padding: 10px 20px;
        font-size: 14px;
    }
    
    /* Шаг 5 - завершение */
    .py-5 {
        padding-top: 30px !important;
        padding-bottom: 30px !important;
    }
    
    .py-5 i {
        font-size: 60px !important;
    }
    
    .py-5 h3 {
        font-size: 1.3rem;
    }
    
    .py-5 .lead {
        font-size: 1rem;
    }
    
    .py-5 .btn {
        padding: 8px 15px;
        font-size: 13px;
        margin-bottom: 10px;
    }
    
    /* Чекбоксы дополнительных услуг */
    .form-check {
        margin-bottom: 8px;
    }
    
    .form-check-label {
        font-size: 13px;
    }
    
    /* Поля ввода даты, количества */
    .form-control, .form-select {
        font-size: 14px;
        padding: 8px 12px;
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
    <div class="booking-container">
        <h2 class="text-center mb-4">Бронирование тура</h2>
        
        <?php if (!$tour_info && $tour_id > 0): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle" style="font-size: 50px; margin-bottom: 20px;"></i>
                <h4>Тур не найден</h4>
                <p>Запрашиваемый тур не существует или недоступен для бронирования.</p>
                <a href="tours.php" class="btn btn-primary mt-3">Вернуться к турам</a>
            </div>
        <?php else: ?>
        
        <!-- Индикатор шагов -->
        <div class="step-indicator">
            <div class="step active" id="step1">
                <div class="step-number">1</div>
                <div>Выбор тура</div>
            </div>
            <div class="step" id="step2">
                <div class="step-number">2</div>
                <div>Данные туристов</div>
            </div>
            <div class="step" id="step3">
                <div class="step-number">3</div>
                <div>Подтверждение</div>
            </div>
            <div class="step" id="step4">
                <div class="step-number">4</div>
                <div>Оплата</div>
            </div>
        </div>

        <!-- Форма бронирования -->
        <form id="bookingForm" action="process_booking.php" method="POST">
            <input type="hidden" name="tour_id" id="tour_id" value="<?= $tour_id ?>">
            <input type="hidden" name="total_price" id="total_price_input">
            <input type="hidden" name="booking_number" id="booking_number">
            
            <!-- Шаг 1: Выбор тура -->
            <div class="booking-form active" id="step1-form">
                <h4 class="mb-3">Выберите тур</h4>
                <div class="row">
                    <div class="col-md-8">
                        <?php if ($tour_info): ?>
                            <div class="alert alert-info">
                                <strong>Выбран тур:</strong> <?= htmlspecialchars($tour_info['title']) ?>
                                <input type="hidden" id="selected_tour_id" value="<?= $tour_info['id'] ?>">
                                <input type="hidden" id="tour_price" value="<?= $tour_info['price'] ?>">
                                <input type="hidden" id="tour_duration" value="<?= $tour_info['duration'] ?>">
                            </div>
                        <?php else: ?>
                            <select class="form-select mb-3" id="tourSelect" required>
                                <option value="">Выберите тур...</option>
                                <?php
                                $tours_sql = "SELECT id, title, duration, price, start_date FROM tours WHERE is_active = 1 ORDER BY start_date";
                                $tours_result = $conn->query($tours_sql);
                                while($t = $tours_result->fetch_assoc()):
                                ?>
                                    <option value="<?= $t['id'] ?>" data-price="<?= $t['price'] ?>" data-duration="<?= $t['duration'] ?>">
                                        <?= htmlspecialchars($t['title']) ?> (<?= $t['duration'] ?> дней) - <?= date('d.m.Y', strtotime($t['start_date'])) ?> - <?= number_format($t['price'], 0, '', ' ') ?> ₽
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        <?php endif; ?>
                        
                        <label class="form-label">Дата начала тура</label>
                        <input type="date" class="form-control mb-3" id="startDate" name="tour_date" required>
                        
                        <label class="form-label">Количество туристов</label>
                        <input type="number" class="form-control mb-3" id="tourists" name="tourists_count" value="1" min="1" max="20" required>
                        <input type="hidden" id="tour_name_hidden" name="tour_name">
                        <label class="form-label">Дополнительные услуги</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="insurance" name="services[]" value="insurance">
                            <label class="form-check-label">Страховка (+1 500 ₽/чел)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="transfer" name="services[]" value="transfer">
                            <label class="form-check-label">Трансфер из аэропорта (+2 000 ₽)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="excursions" name="services[]" value="excursions">
                            <label class="form-check-label">Дополнительные экскурсии (+3 500 ₽/чел)</label>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="price-card">
                            <h5>Ваш заказ</h5>
                            <hr>
                            <p id="tourName"><?= $tour_info ? htmlspecialchars($tour_info['title']) : 'Не выбран' ?></p>
                            <p>Дата: <span id="displayDate">не выбрана</span></p>
                            <p>Туристов: <span id="touristCount">1</span></p>
                            <hr>
                            <p>Стоимость тура: <span id="basePrice"><?= $tour_info ? number_format($tour_info['price'], 0, '', ' ') : '0' ?></span> ₽</p>
                            <p>Доп. услуги: <span id="additionalPrice">0</span> ₽</p>
                            <hr>
                            <h4>Итого: <span id="totalPrice"><?= $tour_info ? number_format($tour_info['price'], 0, '', ' ') : '0' ?></span> ₽</h4>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end mt-4">
                    <button type="button" class="btn btn-primary btn-next" onclick="nextStep(2)">
                        Далее <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>

            <!-- Шаг 2: Данные туристов -->
            <div class="booking-form" id="step2-form">
                <h4 class="mb-3">Данные туристов</h4>
                <div id="tourists-forms"></div>
                
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-secondary btn-prev" onclick="prevStep(1)">
                        <i class="fas fa-arrow-left me-2"></i> Назад
                    </button>
                    <button type="button" class="btn btn-primary btn-next" onclick="nextStep(3)">
                        Далее <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>

            <!-- Шаг 3: Подтверждение -->
            <div class="booking-form" id="step3-form">
                <h4 class="mb-3">Подтверждение бронирования</h4>
                
                <div class="confirmation-details">
                    <h5>Детали тура:</h5>
                    <p><strong>Тур:</strong> <span id="confirmTour"></span></p>
                    <p><strong>Дата:</strong> <span id="confirmDate"></span></p>
                    <p><strong>Туристы:</strong> <span id="confirmTourists"></span></p>
                    <p><strong>Доп. услуги:</strong> <span id="confirmServices"></span></p>
                    <p><strong>Общая стоимость:</strong> <span id="confirmPrice"></span> ₽</p>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                    <label class="form-check-label">
                        Я согласен с условиями бронирования и политикой обработки персональных данных
                    </label>
                </div>
                
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary btn-prev" onclick="prevStep(2)">
                        <i class="fas fa-arrow-left me-2"></i> Назад
                    </button>
                    <button type="button" class="btn btn-primary btn-next" onclick="nextStep(4)" id="confirmBtn" disabled>
                        Подтвердить и отправить менеджеру
                    </button>
                </div>
            </div>

            <!-- Шаг 4: Отправка данных -->
            <div class="booking-form" id="step4-form">
            <h4 class="mb-3"><i class="fas fa-envelope-open-text me-2"></i> Отправка заявки менеджеру</h4>
            
            <div class="alert alert-secondary mb-4">
                <i class="fas fa-shield-alt me-2"></i>
                <strong>Безопасная передача данных</strong> — ваша заявка будет отправлена сотруднику турагентства для подтверждения и выставления счета.
            </div>
            
            <div class="row">
                <div class="col-md-7">
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <i class="fas fa-user-tie me-2"></i> Контактные данные для связи
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Ваше имя (получатель билетов) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="clientName" placeholder="Иван Петров">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Электронная почта <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="clientEmail" placeholder="client@example.com">
                                <div class="form-text">На этот адрес придет подтверждение бронирования и копия заявки.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Контактный телефон <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="clientPhone" placeholder="+7 910 123-45-67">
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="copyToClient">
                                <label class="form-check-label">
                                    Отправить копию заявки на мою почту
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-clock me-2"></i>
                        После отправки формы наш менеджер свяжется с вами в течение 30 минут для подтверждения бронирования и уточнения деталей.
                    </div>
                </div>
                
                <div class="col-md-5">
                    <div class="price-card">
                        <h5>Сводка заказа</h5>
                        <hr>
                        <p><strong>Тур:</strong> <span id="summaryTourName">—</span></p>
                        <p><strong>Дата:</strong> <span id="summaryDate">—</span></p>
                        <p><strong>Туристов:</strong> <span id="summaryTouristsCount">—</span></p>
                        <p><strong>Услуги:</strong> <span id="summaryServicesList">—</span></p>
                        <hr>
                        <p class="price-total" id="summaryTotalPrice">0 ₽</p>
                        <div class="text-muted small mt-2">* Стоимость финальная, менеджер выставит счет на эту сумму.</div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between mt-4">
                <button class="btn btn-secondary btn-prev" onclick="prevStep(3)">
                    <i class="fas fa-arrow-left me-2"></i> Назад
                </button>
                <button class="btn btn-success" id="sendToManagerBtn" onclick="sendBookingToManager()">
                    <i class="fas fa-paper-plane me-2"></i> Отправить заявку менеджеру
                </button>
            </div>
        </div>

        <div class="booking-form text-center" id="step5-form">
            <div class="py-5">
                <i class="fas fa-check-circle text-success email-sent-icon" style="font-size: 80px;"></i>
                <h3 class="mt-4">Заявка успешно отправлена!</h3>
                <p class="lead">Спасибо, что выбрали "От края до края"</p>
                <div class="alert alert-success mt-3">
                    <i class="fas fa-envelope me-2"></i>
                    <strong>Ваша заявка передана менеджеру.</strong> Мы отправили копию на указанную почту. Ожидайте звонка в ближайшее время.
                </div>
                <div class="alert alert-light border mt-3 text-start">
                    <i class="fas fa-info-circle text-primary me-2"></i>
                    Номер заявки: <strong id="finalBookingNumber">#BK-2026-001</strong><br>
                    Менеджер свяжется с вами по телефону <span id="finalClientPhone">+7 XXX XXX-XX-XX</span> для подтверждения тура.
                </div>
            </div>
        </div>
        <?php endif; ?>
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
// Адаптация под высоту шапки
function adjustHeaderOffset() {
    const header = document.querySelector('.fixed-header');
    if (header) {
        document.body.style.paddingTop = header.offsetHeight + 'px';
    }
}
window.addEventListener('load', adjustHeaderOffset);
window.addEventListener('resize', adjustHeaderOffset);

// Закрытие бургер-меню после клика
document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
    link.addEventListener('click', () => {
        const navbarCollapse = document.querySelector('.navbar-collapse');
        if (navbarCollapse && navbarCollapse.classList.contains('show')) {
            const bsCollapse = new bootstrap.Collapse(navbarCollapse, { toggle: false });
            bsCollapse.hide();
        }
    });
});

window.addEventListener('resize', function() {
    const navbarCollapse = document.querySelector('.navbar-collapse');
    if (window.innerWidth > 768 && navbarCollapse && navbarCollapse.classList.contains('show')) {
        const bsCollapse = new bootstrap.Collapse(navbarCollapse, { toggle: false });
        bsCollapse.hide();
    }
});

let currentStep = 1;

function nextStep(step) {
    if (validateStep(currentStep)) {
        document.getElementById(`step${currentStep}-form`).classList.remove('active');
        document.getElementById(`step${step}-form`).classList.add('active');
        
        document.getElementById(`step${currentStep}`).classList.remove('active');
        document.getElementById(`step${step}`).classList.add('active');
        document.getElementById(`step${currentStep}`).classList.add('completed');
        
        currentStep = step;
        
        if (step === 2) generateTouristForms();
        if (step === 3) updateConfirmation();
        if (step === 4) updateSummaryOnStep4();
    }
}

function prevStep(step) {
    document.getElementById(`step${currentStep}-form`).classList.remove('active');
    document.getElementById(`step${step}-form`).classList.add('active');
    
    document.getElementById(`step${currentStep}`).classList.remove('active');
    document.getElementById(`step${step}`).classList.add('active');
    
    currentStep = step;
}

function validateStep(step) {
    if (step === 1) {
        let tourId = document.getElementById('tourSelect')?.value || document.getElementById('selected_tour_id')?.value;
        if (!tourId) {
            alert('Выберите тур');
            return false;
        }
        if (!document.getElementById('startDate').value) {
            alert('Выберите дату начала тура');
            return false;
        }
        return true;
    }
    if (step === 2) {
        const touristCards = document.querySelectorAll('#tourists-forms .card');
        if (touristCards.length === 0) return true;
        let allFilled = true;
        touristCards.forEach((card) => {
            const inputs = card.querySelectorAll('input');
            inputs.forEach(inp => {
                if (!inp.value.trim()) allFilled = false;
            });
        });
        if (!allFilled) {
            alert('Пожалуйста, заполните данные всех туристов полностью.');
            return false;
        }
        return true;
    }
    if (step === 3) {
        if (!document.getElementById('agreeTerms').checked) {
            alert('Необходимо согласиться с условиями бронирования');
            return false;
        }
        return true;
    }
    return true;
}

function generateTouristForms() {
    const count = parseInt(document.getElementById('tourists').value) || 1;
    let html = '';
    for (let i = 1; i <= count; i++) {
        html += `
            <div class="card mb-3 tourist-card">
                <div class="card-header bg-primary text-white">Турист ${i}</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label>Фамилия *</label>
                            <input type="text" class="form-control tourist-surname" name="tourist_lastname[]" placeholder="Иванов" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label>Имя *</label>
                            <input type="text" class="form-control tourist-name" name="tourist_firstname[]" placeholder="Петр" required>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Дата рождения *</label>
                            <input type="date" class="form-control tourist-birth" name="tourist_birthdate[]" required>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Паспорт (серия номер) *</label>
                            <input type="text" class="form-control tourist-passport" name="tourist_passport[]" placeholder="1234 567890" required>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Телефон *</label>
                            <input type="tel" class="form-control tourist-phone" name="tourist_phone[]" placeholder="+7..." required>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }
    document.getElementById('tourists-forms').innerHTML = html;
}

function updateConfirmation() {
    const tourSelect = document.getElementById('tourSelect');
    let tourName = '';
    if (tourSelect && tourSelect.value) {
        tourName = tourSelect.options[tourSelect.selectedIndex]?.text.split(' - ')[0] || 'Выбранный тур';
    } else {
        tourName = document.getElementById('tourName')?.innerText || 'Выбранный тур';
    }
    
    const date = document.getElementById('startDate').value;
    const tourists = document.getElementById('tourists').value;
    const total = document.getElementById('totalPrice').innerText;
    
    let servicesList = [];
    if (document.getElementById('insurance')?.checked) servicesList.push('Страховка');
    if (document.getElementById('transfer')?.checked) servicesList.push('Трансфер');
    if (document.getElementById('excursions')?.checked) servicesList.push('Экскурсии');
    const servicesText = servicesList.length ? servicesList.join(', ') : 'Не выбраны';
    
    document.getElementById('confirmTour').textContent = tourName;
    document.getElementById('confirmDate').textContent = date;
    document.getElementById('confirmTourists').textContent = tourists;
    document.getElementById('confirmServices').textContent = servicesText;
    document.getElementById('confirmPrice').textContent = total;
}

function updateSummaryOnStep4() {
    const tourSelect = document.getElementById('tourSelect');
    let tourName = '';
    if (tourSelect && tourSelect.value) {
        tourName = tourSelect.options[tourSelect.selectedIndex]?.text.split(' - ')[0] || 'Выбранный тур';
    } else {
        tourName = document.getElementById('tourName')?.innerText || 'Выбранный тур';
    }
    
    const date = document.getElementById('startDate').value;
    const touristsCount = document.getElementById('tourists').value;
    const totalPriceVal = document.getElementById('totalPrice').innerText;
    
    let servicesList = [];
    if (document.getElementById('insurance')?.checked) servicesList.push('Страховка');
    if (document.getElementById('transfer')?.checked) servicesList.push('Трансфер');
    if (document.getElementById('excursions')?.checked) servicesList.push('Экскурсии');
    const servicesText = servicesList.length ? servicesList.join(', ') : '—';
    
    document.getElementById('summaryTourName').textContent = tourName;
    document.getElementById('summaryDate').textContent = date;
    document.getElementById('summaryTouristsCount').textContent = touristsCount;
    document.getElementById('summaryServicesList').textContent = servicesText;
    document.getElementById('summaryTotalPrice').textContent = totalPriceVal + ' ₽';
}

function sendBookingToManager() {
    const clientName = document.getElementById('clientName').value.trim();
    const clientEmail = document.getElementById('clientEmail').value.trim();
    const clientPhone = document.getElementById('clientPhone').value.trim();
    const copyToClient = document.getElementById('copyToClient').checked;
    
    if (!clientName || !clientEmail || !clientPhone) {
        alert('Пожалуйста, заполните все контактные данные (имя, email, телефон).');
        return;
    }
    if (!clientEmail.includes('@')) {
        alert('Введите корректный email адрес.');
        return;
    }
    
    let tourId = document.getElementById('tourSelect')?.value || document.getElementById('selected_tour_id')?.value;
    if (!tourId) {
        alert('Ошибка: тур не выбран');
        return;
    }
    
    let tourName = '';
    const tourSelectElem = document.getElementById('tourSelect');
    if (tourSelectElem && tourSelectElem.value) {
        tourName = tourSelectElem.options[tourSelectElem.selectedIndex].text.split(' - ')[0];
    } else {
        tourName = document.getElementById('tourName')?.innerText || 'Выбранный тур';
    }
    
    const startDate = document.getElementById('startDate').value;
    const touristsCount = document.getElementById('tourists').value;
    const totalPrice = document.getElementById('totalPrice').innerText.replace(/\s/g, '');
    
    const insurance = document.getElementById('insurance')?.checked ? 1 : 0;
    const transfer = document.getElementById('transfer')?.checked ? 1 : 0;
    const excursions = document.getElementById('excursions')?.checked ? 1 : 0;
    
    let touristsData = [];
    const touristCards = document.querySelectorAll('#tourists-forms .card');
    for (let i = 0; i < touristCards.length; i++) {
        const card = touristCards[i];
        const surname = card.querySelector('.tourist-surname')?.value || '';
        const name = card.querySelector('.tourist-name')?.value || '';
        const birth = card.querySelector('.tourist-birth')?.value || '';
        const passport = card.querySelector('.tourist-passport')?.value || '';
        const phone = card.querySelector('.tourist-phone')?.value || '';
        touristsData.push(`${i+1}. ${surname} ${name}, дата рожд: ${birth}, паспорт: ${passport}, тел: ${phone}`);
    }
    
    const bookingId = '#BK-' + new Date().getFullYear() + '-' + Math.floor(Math.random() * 9999);
    
    const formData = new FormData();
    formData.append('tour_id', tourId);
    formData.append('tour_name', tourName);
    formData.append('start_date', startDate);
    formData.append('tourists_count', touristsCount);
    formData.append('total_price', totalPrice);
    formData.append('insurance', insurance);
    formData.append('transfer', transfer);
    formData.append('excursions', excursions);
    formData.append('client_name', clientName);
    formData.append('client_email', clientEmail);
    formData.append('client_phone', clientPhone);
    formData.append('copy_to_client', copyToClient ? 1 : 0);
    formData.append('booking_number', bookingId);
    formData.append('tourists_data', touristsData.join('\n'));
    
    const sendBtn = document.getElementById('sendToManagerBtn');
    const originalText = sendBtn.innerHTML;
    sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Отправка...';
    sendBtn.disabled = true;
    
    fetch('process_booking.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('finalBookingNumber').textContent = data.booking_number || bookingId;
            document.getElementById('finalClientPhone').textContent = clientPhone;
            
            document.getElementById('step4-form').classList.remove('active');
            document.getElementById('step5-form').classList.add('active');
            document.getElementById('step4').classList.add('completed');
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            alert('Ошибка при отправке: ' + data.message);
            sendBtn.innerHTML = originalText;
            sendBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Ошибка:', error);
        alert('Произошла ошибка при отправке данных. Пожалуйста, попробуйте еще раз.');
        sendBtn.innerHTML = originalText;
        sendBtn.disabled = false;
    });
}

// Обновление цены
function updatePrice() {
    let basePrice = 0;
    let tourName = '';
    
    // Получаем цену и название тура
    const tourSelect = document.getElementById('tourSelect');
    if (tourSelect && tourSelect.value) {
        const selectedOption = tourSelect.options[tourSelect.selectedIndex];
        basePrice = parseInt(selectedOption.dataset.price);
        tourName = selectedOption.text.split(' - ')[0];
    } else {
        basePrice = parseInt(document.getElementById('tour_price')?.value || 0);
        tourName = document.getElementById('tourName')?.innerText || 'Не выбран';
    }
    
    // Заполняем скрытое поле с названием тура
    const tourNameHidden = document.getElementById('tour_name_hidden');
    if (tourNameHidden) tourNameHidden.value = tourName;
    
    // Обновляем отображение названия тура в правом блоке
    const tourNameDisplay = document.getElementById('tourName');
    if (tourNameDisplay) tourNameDisplay.textContent = tourName;
    
    const tourists = parseInt(document.getElementById('tourists').value) || 1;
    let additional = 0;
    
    if (document.getElementById('insurance')?.checked) additional += 1500 * tourists;
    if (document.getElementById('transfer')?.checked) additional += 2000;
    if (document.getElementById('excursions')?.checked) additional += 3500 * tourists;
    
    const total = basePrice * tourists + additional;
    
    // Обновляем отображение цен
    const basePriceSpan = document.getElementById('basePrice');
    if (basePriceSpan) basePriceSpan.innerHTML = (basePrice * tourists).toLocaleString();
    
    const additionalPriceSpan = document.getElementById('additionalPrice');
    if (additionalPriceSpan) additionalPriceSpan.innerHTML = additional.toLocaleString();
    
    const totalPriceSpan = document.getElementById('totalPrice');
    if (totalPriceSpan) totalPriceSpan.innerHTML = total.toLocaleString();
    
    // Обновляем количество туристов в правом блоке
    const touristCountSpan = document.getElementById('touristCount');
    if (touristCountSpan) touristCountSpan.innerHTML = tourists;
    
    // Обновляем дату в правом блоке
    const dateVal = document.getElementById('startDate').value;
    const displayDateSpan = document.getElementById('displayDate');
    if (displayDateSpan) displayDateSpan.innerHTML = dateVal || 'не выбрана';
}

// Инициализация обработчиков
function initEventListeners() {
    const tourSelect = document.getElementById('tourSelect');
    if (tourSelect) tourSelect.addEventListener('change', updatePrice);
    
    const touristsInput = document.getElementById('tourists');
    if (touristsInput) touristsInput.addEventListener('input', updatePrice);
    
    const insuranceCheck = document.getElementById('insurance');
    if (insuranceCheck) insuranceCheck.addEventListener('change', updatePrice);
    
    const transferCheck = document.getElementById('transfer');
    if (transferCheck) transferCheck.addEventListener('change', updatePrice);
    
    const excursionsCheck = document.getElementById('excursions');
    if (excursionsCheck) excursionsCheck.addEventListener('change', updatePrice);
    
    const startDateInput = document.getElementById('startDate');
    if (startDateInput) {
        startDateInput.addEventListener('change', function() {
            const displayDateSpan = document.getElementById('displayDate');
            if (displayDateSpan) displayDateSpan.innerText = this.value || 'не выбрана';
            updatePrice();
        });
    }
    
    const agreeTermsCheck = document.getElementById('agreeTerms');
    if (agreeTermsCheck) {
        agreeTermsCheck.addEventListener('change', function() {
            const confirmBtn = document.getElementById('confirmBtn');
            if (confirmBtn) confirmBtn.disabled = !this.checked;
        });
    }
}

// Очистка формы при запуске
function resetFormOnLoad() {
    // Очищаем все поля ввода (кроме скрытых)
    const inputs = document.querySelectorAll('input:not([type="hidden"]), select, textarea');
    inputs.forEach(input => {
        if (input.type !== 'checkbox' && input.type !== 'radio') {
            input.value = '';
        } else if (input.type === 'checkbox' || input.type === 'radio') {
            input.checked = false;
        }
    });
    
    // Сбрасываем количество туристов на 1
    const touristsInput = document.getElementById('tourists');
    if (touristsInput) touristsInput.value = '1';
    
    // Сбрасываем отображение цены
    updatePrice();
    
    // Сбрасываем индикатор шагов к первому шагу
    for (let i = 1; i <= 4; i++) {
        const step = document.getElementById(`step${i}`);
        if (step) {
            step.classList.remove('active', 'completed');
        }
        const form = document.getElementById(`step${i}-form`);
        if (form) form.classList.remove('active');
    }
    
    // Активируем первый шаг
    const firstStep = document.getElementById('step1');
    const firstForm = document.getElementById('step1-form');
    if (firstStep) firstStep.classList.add('active');
    if (firstForm) firstForm.classList.add('active');
    
    // Сбрасываем текущий шаг
    currentStep = 1;
    
    // Блокируем кнопку подтверждения
    const confirmBtn = document.getElementById('confirmBtn');
    if (confirmBtn) confirmBtn.disabled = true;
    
    // Снимаем чекбокс согласия
    const agreeTerms = document.getElementById('agreeTerms');
    if (agreeTerms) agreeTerms.checked = false;
    
    // Очищаем формы туристов
    const touristsForms = document.getElementById('tourists-forms');
    if (touristsForms) touristsForms.innerHTML = '';
}

// Запуск
document.addEventListener('DOMContentLoaded', function() {
    initEventListeners();
    updatePrice();
    resetFormOnLoad();
});

// Для страницы с предвыбранным туром (через GET параметр)
if (document.getElementById('selected_tour_id')?.value) {
    updatePrice();
}
</script>
</body>
</html>

<?php $conn->close(); ?>