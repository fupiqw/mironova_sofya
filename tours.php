<?php
require_once 'db_connect.php';

// Получаем параметры фильтрации из URL
$region = isset($_GET['region']) ? $_GET['region'] : '';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$price_max = isset($_GET['price_max']) ? $_GET['price_max'] : '';
$duration = isset($_GET['duration']) ? $_GET['duration'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'start_date';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$tours_per_page = 6;
$offset = ($page - 1) * $tours_per_page;

// Формируем WHERE условия
$where_conditions = ["is_active = 1"];

if (!empty($region)) {
    $where_conditions[] = "region = '$region'";
}
if (!empty($date_from)) {
    $where_conditions[] = "start_date >= '$date_from'";
}
if (!empty($date_to)) {
    $where_conditions[] = "end_date <= '$date_to'";
}
if (!empty($price_max)) {
    $where_conditions[] = "price <= $price_max";
}
if (!empty($duration)) {
    $where_conditions[] = "duration = $duration";
}

$where_sql = implode(" AND ", $where_conditions);

// Формируем ORDER BY
$order_by = match($sort) {
    'price_asc' => "price ASC",
    'price_desc' => "price DESC",
    'duration_asc' => "duration ASC",
    'duration_desc' => "duration DESC",
    default => "start_date ASC"
};

// Получаем общее количество туров для пагинации
$count_sql = "SELECT COUNT(*) as total FROM tours WHERE $where_sql";
$count_result = $conn->query($count_sql);
$total_tours = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_tours / $tours_per_page);

// Получаем туры с учетом фильтров и пагинации
$sql = "SELECT * FROM tours WHERE $where_sql ORDER BY $order_by LIMIT $offset, $tours_per_page";
$result = $conn->query($sql);

// Получаем уникальные регионы для фильтра
$regions_sql = "SELECT DISTINCT region FROM tours WHERE is_active = 1 ORDER BY region";
$regions_result = $conn->query($regions_sql);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Туры по России - Туристическое агентство "От края до края"</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    body {
        font-family: Arial, sans-serif;
        background-image: url('fon.webp');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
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
    
    .filter-section {
        background: rgba(255,255,255,0.95);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .filter-section:hover {
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    .tour-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    
    .tour-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }
    
    .tour-img {
        height: 220px;
        background-size: cover;
        background-position: center;
        position: relative;
    }
    
    .tour-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #007bff;
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-weight: bold;
        font-size: 12px;
    }
    
    .tour-badge.hot {
        background: #dc3545;
    }
    
    .tour-badge.hit {
        background: #28a745;
    }
    
    .tour-badge.discount {
        background: #ffc107;
        color: #000;
    }
    
    .tour-info {
        padding: 20px;
    }
    
    .tour-price {
        font-size: 24px;
        color: #007bff;
        font-weight: bold;
    }
    
    .old-price {
        text-decoration: line-through;
        color: #999;
        font-size: 14px;
        margin-left: 10px;
    }
    
    .tour-meta {
        color: #666;
        font-size: 14px;
        margin: 10px 0;
    }
    
    .tour-meta i {
        margin-right: 5px;
        color: #007bff;
    }
    
    .pagination .page-link {
        color: #007bff;
        border-radius: 8px;
        margin: 0 3px;
        transition: all 0.3s ease;
    }
    
    .pagination .page-link:hover {
        background: #007bff;
        color: white;
        transform: scale(1.1);
    }
    
    .pagination .active .page-link {
        background: #007bff;
        border-color: #007bff;
        color: white;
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
    
    .no-results {
        background: rgba(255,255,255,0.95);
        border-radius: 15px;
        padding: 50px;
        text-align: center;
    }
    
    .filter-active {
        background: #e3f2fd;
        border-radius: 10px;
        padding: 10px 15px;
        margin-bottom: 20px;
    }
    
    .filter-badge {
        display: inline-block;
        background: #007bff;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        margin-right: 10px;
        margin-bottom: 5px;
        font-size: 13px;
    }
    
    .filter-badge a {
        color: white;
        margin-left: 8px;
        text-decoration: none;
    }
    
    .filter-badge a:hover {
        color: #ffd700;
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
    .filter-section {
        padding: 20px;
        margin-bottom: 20px;
    }
    .filter-section h3 {
        font-size: 1.3rem;
        margin-bottom: 20px;
    }
    .filter-section .row .col-md-4.d-flex.align-items-end {
        margin-top: 15px;
    }
    .filter-section button {
        width: 100% !important;
    }
    .filter-active {
        padding: 12px 15px;
        font-size: 13px;
    }
    .filter-active strong {
        display: block;
        margin-bottom: 10px;
    }
    .filter-badge {
        display: inline-block;
        margin-bottom: 8px;
        font-size: 11px;
        padding: 4px 10px;
    }
    .filter-active .float-end {
        float: none !important;
        display: inline-block;
        margin-top: 10px;
    }
    h3.mb-4.text-white {
        font-size: 1.4rem;
        margin-left: 10px;
    }
    h3.mb-4.text-white small {
        display: block;
        font-size: 0.8rem;
        margin-top: 5px;
    }
    .tour-card {
        margin-bottom: 20px;
    }
    .tour-img {
        height: 180px;
    }
    .tour-info {
        padding: 15px;
    }
    .tour-info h4 {
        font-size: 1.2rem;
    }
    .tour-price {
        font-size: 20px;
    }
    .tour-meta {
        font-size: 12px;
    }
    .tour-info .btn-primary {
        padding: 6px 15px;
        font-size: 13px;
    }
    .pagination {
        flex-wrap: wrap;
        justify-content: center;
    }
    .pagination .page-link {
        padding: 6px 12px;
        font-size: 13px;
        margin: 2px;
    }
    .no-results {
        padding: 30px 20px;
    }
    .no-results i {
        font-size: 40px;
    }
    .no-results h4 {
        font-size: 1.2rem;
    }
    .no-results p {
        font-size: 0.9rem;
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
    <!-- Фильтры и поиск -->
    <section class="filter-section">
        <h3 class="mb-4"><i class="fas fa-search me-2"></i>Поиск туров</h3>
        <form method="GET" action="tours.php">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Направление</label>
                    <select name="region" class="form-select">
                        <option value="">Все направления</option>
                        <?php while($reg = $regions_result->fetch_assoc()): ?>
                            <option value="<?php echo htmlspecialchars($reg['region']); ?>" <?php echo ($region == $reg['region']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($reg['region']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Дата от</label>
                    <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($date_from) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Дата до</label>
                    <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($date_to) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Цена до (₽)</label>
                    <input type="number" name="price_max" class="form-control" placeholder="руб." value="<?= htmlspecialchars($price_max) ?>">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-4">
                    <label class="form-label">Продолжительность (дней)</label>
                    <select name="duration" class="form-select">
                        <option value="">Любая</option>
                        <option value="7" <?= $duration == '7' ? 'selected' : '' ?>>7 дней</option>
                        <option value="10" <?= $duration == '10' ? 'selected' : '' ?>>10 дней</option>
                        <option value="11" <?= $duration == '11' ? 'selected' : '' ?>>11 дней</option>
                        <option value="14" <?= $duration == '14' ? 'selected' : '' ?>>14 дней</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Сортировка</label>
                    <select name="sort" class="form-select">
                        <option value="start_date" <?= $sort == 'start_date' ? 'selected' : '' ?>>По дате начала</option>
                        <option value="price_asc" <?= $sort == 'price_asc' ? 'selected' : '' ?>>Сначала дешевле</option>
                        <option value="price_desc" <?= $sort == 'price_desc' ? 'selected' : '' ?>>Сначала дороже</option>
                        <option value="duration_asc" <?= $sort == 'duration_asc' ? 'selected' : '' ?>>Сначала короче</option>
                        <option value="duration_desc" <?= $sort == 'duration_desc' ? 'selected' : '' ?>>Сначала длиннее</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-2"></i>Найти туры
                    </button>
                </div>
            </div>
        </form>
    </section>

    <!-- Активные фильтры -->
    <?php if (!empty($region) || !empty($date_from) || !empty($date_to) || !empty($price_max) || !empty($duration)): ?>
    <div class="filter-active">
        <strong><i class="fas fa-filter me-2"></i>Активные фильтры:</strong>
        <?php if(!empty($region)): ?>
            <span class="filter-badge">Регион: <?= htmlspecialchars($region) ?> <a href="tours.php?<?= http_build_query(array_diff_key($_GET, ['region'=>1])) ?>">&times;</a></span>
        <?php endif; ?>
        <?php if(!empty($date_from)): ?>
            <span class="filter-badge">С: <?= date('d.m.Y', strtotime($date_from)) ?> <a href="tours.php?<?= http_build_query(array_diff_key($_GET, ['date_from'=>1])) ?>">&times;</a></span>
        <?php endif; ?>
        <?php if(!empty($date_to)): ?>
            <span class="filter-badge">По: <?= date('d.m.Y', strtotime($date_to)) ?> <a href="tours.php?<?= http_build_query(array_diff_key($_GET, ['date_to'=>1])) ?>">&times;</a></span>
        <?php endif; ?>
        <?php if(!empty($price_max)): ?>
            <span class="filter-badge">Цена до: <?= number_format($price_max, 0, '', ' ') ?> ₽ <a href="tours.php?<?= http_build_query(array_diff_key($_GET, ['price_max'=>1])) ?>">&times;</a></span>
        <?php endif; ?>
        <?php if(!empty($duration)): ?>
            <span class="filter-badge">Длительность: <?= $duration ?> дней <a href="tours.php?<?= http_build_query(array_diff_key($_GET, ['duration'=>1])) ?>">&times;</a></span>
        <?php endif; ?>
        <a href="tours.php" class="float-end text-decoration-none">Сбросить все</a>
    </div>
    <?php endif; ?>

    <!-- Список туров -->
    <section>
        <h3 class="mb-4 text-white">
            Доступные туры 
            <small class="fs-6">(найдено: <?= $total_tours ?>)</small>
        </h3>
        
        <?php if ($result && $result->num_rows > 0): ?>
        <div class="row g-4" id="toursContainer">
            <?php while($tour = $result->fetch_assoc()): 
                $discount_percent = 0;
                if($tour['old_price'] && $tour['old_price'] > $tour['price']) {
                    $discount_percent = round(($tour['old_price'] - $tour['price']) / $tour['old_price'] * 100);
                }
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="tour-card">
                    <div class="tour-img" style="background-image: url('<?= htmlspecialchars($tour['image'] ?: 'default-tour.jpg') ?>')">
                        <?php if($tour['is_hot']): ?>
                            <div class="tour-badge hot">Горящий тур</div>
                        <?php elseif($tour['is_hit']): ?>
                            <div class="tour-badge hit">Хит продаж</div>
                        <?php elseif($discount_percent > 0): ?>
                            <div class="tour-badge discount">Скидка <?= $discount_percent ?>%</div>
                        <?php endif; ?>
                    </div>
                    <div class="tour-info">
                        <h4><?= htmlspecialchars($tour['title']) ?></h4>
                        <div class="tour-meta">
                            <i class="fas fa-calendar"></i> <?= date('d.m.Y', strtotime($tour['start_date'])) ?> - <?= date('d.m.Y', strtotime($tour['end_date'])) ?>
                            <span class="ms-3"><i class="fas fa-clock"></i> <?= $tour['duration'] ?> дней</span>
                        </div>
                        <div class="tour-meta">
                            <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($tour['cities'] ?: $tour['region']) ?>
                        </div>
                        <p class="mt-3"><?= htmlspecialchars(mb_substr($tour['description'], 0, 120)) ?>...</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <span class="tour-price"><?= number_format($tour['price'], 0, '', ' ') ?> ₽</span>
                                <?php if($tour['old_price']): ?>
                                    <span class="old-price"><?= number_format($tour['old_price'], 0, '', ' ') ?> ₽</span>
                                <?php endif; ?>
                            </div>
                            <a href="bron.php?tour_id=<?= $tour['id'] ?>" class="btn btn-primary">Забронировать</a>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-users"></i> Свободно мест: <?= $tour['places_left'] ?> из <?= $tour['places'] ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <!-- Пагинация -->
        <?php if($total_pages > 1): ?>
        <nav class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page-1])) ?>">«</a>
                </li>
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page+1])) ?>">»</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
        
        <?php else: ?>
        <div class="no-results">
            <i class="fas fa-sad-tear" style="font-size: 60px; color: #007bff; margin-bottom: 20px;"></i>
            <h4>Туры не найдены</h4>
            <p class="text-muted">Попробуйте изменить параметры поиска или сбросить фильтры</p>
            <a href="tours.php" class="btn btn-primary">Сбросить фильтры</a>
        </div>
        <?php endif; ?>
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

<?php $conn->close(); ?>