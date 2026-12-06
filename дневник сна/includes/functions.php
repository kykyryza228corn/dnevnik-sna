<?php
// Общие функции проекта.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION["user_id"]);
}

function isAdmin() {
    return isset($_SESSION["role"]) && $_SESSION["role"] === "admin";
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function requireAdmin() {
    requireLogin();

    if (!isAdmin()) {
        header("Location: profile.php");
        exit;
    }
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Рассчитываем продолжительность сна.
// Если время подъёма меньше времени отхода ко сну,
// считаем, что человек проснулся на следующий день.
function calculateSleepMinutes($bedtime, $wakeTime) {
    $bed = strtotime($bedtime);
    $wake = strtotime($wakeTime);

    if ($wake <= $bed) {
        $wake = strtotime("+1 day", $wake);
    }

    return (int)(($wake - $bed) / 60);
}

function formatDuration($minutes) {
    $hours = floor($minutes / 60);
    $rest = $minutes % 60;

    return $hours . " ч " . $rest . " мин";
}

function setMessage($text, $type = "success") {
    $_SESSION["message"] = $text;
    $_SESSION["message_type"] = $type;
}

function showMessage() {
    if (isset($_SESSION["message"])) {
        $type = $_SESSION["message_type"] ?? "success";
        echo '<div class="message ' . h($type) . '">'
            . h($_SESSION["message"]) . '</div>';

        unset($_SESSION["message"], $_SESSION["message_type"]);
    }
}
?>
