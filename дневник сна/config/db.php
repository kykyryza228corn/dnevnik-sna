<?php
// Подключение к базе данных MySQL через PDO.

$host = "localhost";
$dbname = "sleep_diary";
$username = "root";
$password = ""; // Если у MySQL установлен пароль, укажите его здесь.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных. Проверьте настройки в config/db.php.");
}
?>
