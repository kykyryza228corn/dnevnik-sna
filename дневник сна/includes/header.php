<?php
// Общая шапка и боковое меню.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : "Дневник сна" ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php if (isset($_SESSION["user_id"])): ?>
<div class="app-layout">
    <aside class="sidebar">
        <a class="brand" href="profile.php"><span class="brand-icon">☾</span> Дневник сна</a>

        <nav class="side-menu">
            <a class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>" href="profile.php">◉ Профиль</a>
            <a class="<?= $currentPage === 'diary.php' || $currentPage === 'add_record.php' || $currentPage === 'edit_record.php' ? 'active' : '' ?>" href="diary.php">▣ Дневник сна</a>
            <a class="<?= $currentPage === 'statistics.php' ? 'active' : '' ?>" href="statistics.php">▥ Статистика</a>
            <a class="<?= $currentPage === 'reminders.php' ? 'active' : '' ?>" href="reminders.php">♧ Напоминания</a>
            <a class="<?= $currentPage === 'notifications.php' ? 'active' : '' ?>" href="notifications.php">♢ Уведомления</a>
            <a class="<?= $currentPage === 'settings.php' ? 'active' : '' ?>" href="settings.php">⚙ Настройки</a>
            <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
                <a class="<?= $currentPage === 'admin.php' ? 'active' : '' ?>" href="admin.php">▤ Админ-панель</a>
            <?php endif; ?>
            <a href="logout.php">⇥ Выход</a>
        </nav>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <span>Дневник сна</span>
            <span class="topbar-user"><?= htmlspecialchars($_SESSION["user_name"] ?? "Пользователь") ?></span>
        </header>
        <div class="page-content">
            <?php if (function_exists("showMessage")) showMessage(); ?>
<?php else: ?>
<div class="public-layout">
    <header class="public-header">
        <a class="brand" href="index.php"><span class="brand-icon">☾</span> Дневник сна</a>
        <nav>
            <a href="index.php">Главная</a>
            <a href="index.php#about">О приложении</a>
            <a href="login.php">Войти</a>
            <a class="button small-button" href="register.php">Регистрация</a>
        </nav>
    </header>
    <main class="public-main">
        <?php if (function_exists("showMessage")) showMessage(); ?>
<?php endif; ?>
