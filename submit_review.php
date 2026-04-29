<?php
require_once 'db_connect.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tour_id = (int)$_POST['tour_id'];
    $author_name = $conn->real_escape_string(trim($_POST['author_name']));
    $author_city = $conn->real_escape_string(trim($_POST['author_city']));
    $rating = (int)$_POST['rating'];
    $title = $conn->real_escape_string(trim($_POST['review_title']));
    $comment = $conn->real_escape_string(trim($_POST['comment']));
    $tour_date = !empty($_POST['tour_date']) ? $_POST['tour_date'] : null;
    
    // Валидация
    if (empty($tour_id) || empty($author_name) || empty($rating) || empty($title) || empty($comment)) {
        $response['message'] = 'Заполните все обязательные поля';
        echo json_encode($response);
        exit;
    }
    
    // Вставка в БД (is_approved = 0 - ожидает модерации)
    $sql = "INSERT INTO reviews (tour_id, author_name, author_city, rating, title, comment, is_approved, tour_date) 
            VALUES ($tour_id, '$author_name', '$author_city', $rating, '$title', '$comment', 0, " . ($tour_date ? "'$tour_date'" : "NULL") . ")";
    
    if ($conn->query($sql)) {
        $response['success'] = true;
        $response['message'] = 'Отзыв успешно отправлен';
    } else {
        $response['message'] = 'Ошибка базы данных: ' . $conn->error;
    }
} else {
    $response['message'] = 'Неверный метод запроса';
}

echo json_encode($response);
$conn->close();
?>