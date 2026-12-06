<?php
require_once "includes/functions.php";
$pageTitle = "Главная — Дневник сна";
require_once "includes/header.php";
?>
<section class="hero">
    <div class="hero-text">
        <p class="eyebrow">Забота о вашем отдыхе</p>
        <h1>Лучший способ<br>следить за сном</h1>
        <p class="hero-description">
            Записывайте время сна, смотрите статистику
            и постепенно улучшайте качество отдыха.
        </p>
        <div class="hero-buttons">
            <a class="button" href="login.php">Войти</a>
            <a class="button button-outline" href="register.php">Зарегистрироваться</a>
        </div>
    </div>

        <div class="hero-image">
            <img src="image/sleeping.png" alt="" class="sleepind-image">
        </div>
</section>

<section class="benefits" id="about">
    <h2>Почему выбирают нас?</h2>
    <div class="benefit-grid">
        <article class="benefit-card">
            <div class="benefit-icon">▥</div>
            <h3>Статистика сна</h3>
            <p>Узнайте, сколько вы спите и как меняется ваш режим.</p>
        </article>
        <article class="benefit-card">
            <div class="benefit-icon">♧</div>
            <h3>Напоминания</h3>
            <p>Не забывайте ложиться спать вовремя.</p>
        </article>
        <article class="benefit-card">
            <div class="benefit-icon">★</div>
            <h3>Простота использования</h3>
            <p>Удобный и понятный интерфейс без лишних функций.</p>
        </article>
    </div>
</section>
<?php require_once "includes/footer.php"; ?>
