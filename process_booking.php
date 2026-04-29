<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

// Получаем данные из POST
$tour_id = isset($_POST['tour_id']) ? (int)$_POST['tour_id'] : 0;
$tour_name = isset($_POST['tour_name']) ? $conn->real_escape_string($_POST['tour_name']) : '';
$start_date = isset($_POST['start_date']) ? $conn->real_escape_string($_POST['start_date']) : '';
$tourists_count = isset($_POST['tourists_count']) ? (int)$_POST['tourists_count'] : 1;
$total_price = isset($_POST['total_price']) ? (float)$_POST['total_price'] : 0;
$client_name = isset($_POST['client_name']) ? $conn->real_escape_string($_POST['client_name']) : '';
$client_email = isset($_POST['client_email']) ? $conn->real_escape_string($_POST['client_email']) : '';
$client_phone = isset($_POST['client_phone']) ? $conn->real_escape_string($_POST['client_phone']) : '';
$booking_number = isset($_POST['booking_number']) ? $conn->real_escape_string($_POST['booking_number']) : '';
$tourists_data = isset($_POST['tourists_data']) ? $conn->real_escape_string($_POST['tourists_data']) : '';

// Дополнительные услуги
$insurance = isset($_POST['insurance']) ? (int)$_POST['insurance'] : 0;
$transfer = isset($_POST['transfer']) ? (int)$_POST['transfer'] : 0;
$excursions = isset($_POST['excursions']) ? (int)$_POST['excursions'] : 0;

// Формируем комментарий
$services_list = [];
if ($insurance) $services_list[] = 'Страховка';
if ($transfer) $services_list[] = 'Трансфер';
if ($excursions) $services_list[] = 'Экскурсии';

$comment = "Дополнительные услуги: " . (implode(', ', $services_list) ?: 'нет') . "\n";
$comment .= "Данные туристов:\n" . $tourists_data;

// Валидация
if (!$tour_id || !$client_name || !$client_email || !$client_phone) {
    echo json_encode(['success' => false, 'message' => 'Не все обязательные поля заполнены']);
    exit;
}

// Генерируем номер бронирования
if (empty($booking_number)) {
    $booking_number = 'BK-' . date('Y') . '-' . rand(1000, 9999);
}

// Сохраняем в базу данных
$sql = "INSERT INTO bookings (
    booking_number, 
    tour_id, 
    client_name, 
    client_email, 
    client_phone, 
    tourists_count, 
    tour_date, 
    total_price, 
    status, 
    payment_status, 
    comment, 
    created_at
) VALUES (
    '$booking_number', 
    $tour_id, 
    '$client_name', 
    '$client_email', 
    '$client_phone', 
    $tourists_count, 
    '$start_date', 
    $total_price, 
    'новое', 
    'не оплачено', 
    '" . $conn->real_escape_string($comment) . "', 
    NOW()
)";

if ($conn->query($sql)) {
    // Логируем
    $log_message = date('Y-m-d H:i:s') . " - Заявка: $booking_number - Клиент: $client_name - Сумма: $total_price\n";
    file_put_contents('bookings.log', $log_message, FILE_APPEND);
    
    echo json_encode([
        'success' => true, 
        'booking_number' => $booking_number,
        'message' => 'Бронирование успешно создано'
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Ошибка БД: ' . $conn->error
    ]);
}

$conn->close();
?>