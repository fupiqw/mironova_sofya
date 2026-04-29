<?php
require_once 'db_connect.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $consent = isset($_POST['agree']) ? 1 : 0;
   
    if (empty($name)) {
        $response['message'] = 'Пожалуйста, укажите ваше имя';
    } elseif (empty($email)) {
        $response['message'] = 'Пожалуйста, укажите email';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Введите корректный email адрес';
    } elseif (empty($message)) {
        $response['message'] = 'Пожалуйста, напишите ваше сообщение';
    } elseif (!$consent) {
        $response['message'] = 'Необходимо согласие на обработку персональных данных';
    } else {
        $sql = "INSERT INTO contact_requests (name, email, message, consent) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $name, $email, $message, $consent);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Спасибо! Ваша заявка отправлена. Наш менеджер свяжется с вами в ближайшее время.';
        } else {
            $response['message'] = 'Ошибка базы данных: ' . $stmt->error;
        }
        
        $stmt->close();
    }
} else {
    $response['message'] = 'Неверный метод запроса';
}

$conn->close();
echo json_encode($response);
?>