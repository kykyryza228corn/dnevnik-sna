<?php
require_once "config/db.php";
require_once "includes/functions.php";
requireLogin();

$userId = $_SESSION["user_id"];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

$stats = $pdo->prepare(
    "SELECT COUNT(*) AS total, AVG(duration_minutes) AS average, MAX(duration_minutes) AS best
     FROM sleep_records WHERE user_id = ?"
);
$stats->execute([$userId]);
$summary = $stats->fetch();

$pageTitle = "Профиль";
require_once "includes/header.php";
?>
<h1 class="page-title">Профиль</h1>

<section class="card profile-card">
    <div class="avatar"><?= h(mb_substr($user["name"], 0, 1, "UTF-8")) ?></div>
    <div>
        <h2><?= h($user["name"]) ?></h2>
        <p class="muted"><?= h($user["email"]) ?></p>
        <p class="muted">Дата регистрации: <?= date("d.m.Y", strtotime($user["created_at"])) ?></p>
    </div>
</section>

<h2 class="section-title">Моя статистика</h2>
<div class="stats-grid">
    <div class="stat-card"><span class="stat-icon">☾</span><p>Средняя длительность</p>
        <strong><?= $summary["average"] !== null ? h(formatDuration((int)$summary["average"])) : "Нет данных" ?></strong>
    </div>
    <div class="stat-card"><span class="stat-icon">▣</span><p>Всего записей</p>
        <strong><?= (int)$summary["total"] ?></strong>
    </div>
    <div class="stat-card"><span class="stat-icon">★</span><p>Лучший результат</p>
        <strong><?= $summary["best"] !== null ? h(formatDuration((int)$summary["best"])) : "Нет данных" ?></strong>
    </div>
</div>

<div class="card">
    <h2>О приложении</h2>
    <p class="muted">Здесь вы можете вести дневник сна, отслеживать среднюю продолжительность отдыха и настраивать напоминания.</p>
    <a class="button" href="diary.php">Открыть дневник</a>
</div>
<?php require_once "includes/footer.php"; ?>
