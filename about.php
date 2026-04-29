<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>О нас - Туристическое агентство "От края до края"</title>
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
    
    header {
        background-size: cover;
        background-position: center;
    }
    
    .content-block {
        background: rgba(255,255,255,0.95);
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        margin: 10px 0;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .content-block:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    .person-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }
    
    .person-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    .person-img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #007bff;
        margin: 20px auto 10px;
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

    .navbar-toggler {
        border: none;
        outline: none;
    }

    /* Адаптивность для мобильных устройств */
    @media (max-width: 768px) {
    body {
        padding-top: 200px;
    }
    .content-block {
        padding: 20px;
        margin: 15px 0;
    }
    .person-img {
        width: 100px;
        height: 100px;
    }
    .person-card {
        margin-bottom: 20px;
    }
    .row.text-center .col-md-3 {
        margin-bottom: 25px;
    }
    .row.text-center h2 {
        font-size: 1.8rem;
    }
    .ratio {
        margin-top: 20px;
    }
    .list-group-item {
        font-size: 14px;
        padding: 10px 0;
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
    <section class="content-block">
        <h2 class="text-center mb-4">О компании "От края до края"</h2>
        <div class="row">
            <div class="col-md-6">
                <img src="sotr.avif" alt="О компании" class="img-fluid rounded-3 mb-3">
            </div>
            <div class="col-md-6">
                <p class="lead">Мы открываем Россию для вас с 2010 года!</p>
                <p>Туристическое агентство "От края до края" специализируется на организации путешествий по самым красивым местам нашей страны. За 16 лет работы мы провели более 5000 туров и собрали команду настоящих профессионалов.</p>
                <h5 class="mt-4">Наши ценности:</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><i class="fas fa-check-circle text-primary me-2"></i>Индивидуальный подход к каждому клиенту</li>
                    <li class="list-group-item"><i class="fas fa-check-circle text-primary me-2"></i>Безопасность и комфорт в путешествиях</li>
                    <li class="list-group-item"><i class="fas fa-check-circle text-primary me-2"></i>Честные цены без скрытых платежей</li>
                    <li class="list-group-item"><i class="fas fa-check-circle text-primary me-2"></i>Поддержка 24/7 на всех этапах тура</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="content-block">
        <h3 class="text-center mb-4">Как нас найти</h3>
        <div class="row">
            <div class="col-md-5">
                <h5>Контактная информация:</h5>
                <p><i class="fas fa-map-marker-alt text-primary me-2"></i><strong>Адрес:</strong> г. Ярославль, ул. Пушкина, д. 10, офис 205</p>
                <p><i class="fas fa-phone text-primary me-2"></i><strong>Телефон:</strong> +7 910 123-45-67</p>
                <p><i class="fas fa-envelope text-primary me-2"></i><strong>Email:</strong> info@otkraya.ru</p>
                <p><i class="fas fa-clock text-primary me-2"></i><strong>График работы:</strong></p>
                <ul>
                    <li>Пн-Пт: 10:00 - 20:00</li>
                    <li>Сб: 11:00 - 17:00</li>
                    <li>Вс: выходной</li>
                </ul>
            </div>
            <div class="col-md-7">
                <div class="ratio ratio-16x9">
                    <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A0a9b7a0b3c6c8e5c9c6c8e5c9c6c8e5&source=constructor" frameborder="0" style="border-radius: 10px;"></iframe>
                </div>
            </div>
        </div>
    </section>

    <section class="content-block">
        <h3 class="text-center mb-4">Наша команда</h3>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card person-card h-100">
                    <img src="sotr1.jpg" class="person-img" alt="Иванов Петр">
                    <div class="card-body text-center">
                        <h5 class="card-title">Иванов Петр</h5>
                        <p class="text-primary">Генеральный директор</p>
                        <p class="card-text">График приема: Пн, Ср 14:00-17:00</p>
                        <p class="card-text">Основатель агентства, автор уникальных маршрутов</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card person-card h-100">
                    <img src="sotr2.avif" class="person-img" alt="Смирнова Елена">
                    <div class="card-body text-center">
                        <h5 class="card-title">Смирнова Елена</h5>
                        <p class="text-primary">Ведущий менеджер</p>
                        <p class="card-text">График приема: Пн-Пт 10:00-18:00</p>
                        <p class="card-text">Специалист по турам Золотого кольца и центральной России</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card person-card h-100">
                    <img src="sotr3.jpg" class="person-img" alt="Кузнецов Алексей">
                    <div class="card-body text-center">
                        <h5 class="card-title">Кузнецов Алексей</h5>
                        <p class="text-primary">Гид-экскурсовод</p>
                        <p class="card-text">График работы: по графику туров</p>
                        <p class="card-text">Эксперт по природным турам, Алтай, Байкал, Камчатка</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card person-card h-100">
                    <img src="sotr4.avif" class="person-img" alt="Морозова Анна">
                    <div class="card-body text-center">
                        <h5 class="card-title">Морозова Анна</h5>
                        <p class="text-primary">Менеджер по бронированию</p>
                        <p class="card-text">График приема: Вт, Чт 12:00-19:00</p>
                        <p class="card-text">Поможет с выбором тура и оформит бронь</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content-block">
        <h3 class="text-center mb-4">Мы в цифрах</h3>
        <div class="row text-center">
            <div class="col-md-3">
                <h2 class="text-primary">5000+</h2>
                <p>Проведенных туров</p>
            </div>
            <div class="col-md-3">
                <h2 class="text-primary">15</h2>
                <p>Направлений по России</p>
            </div>
            <div class="col-md-3">
                <h2 class="text-primary">12000+</h2>
                <p>Довольных туристов</p>
            </div>
            <div class="col-md-3">
                <h2 class="text-primary">16</h2>
                <p>Лет успешной работы</p>
            </div>
        </div>
    </section>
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