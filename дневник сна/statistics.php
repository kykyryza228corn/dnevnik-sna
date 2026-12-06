<?php
require_once "config/db.php";
require_once "includes/functions.php";
requireLogin();

$userId = $_SESSION["user_id"];
$selectedDate = $_GET["week"] ?? date("Y-m-d");
$dateObject = DateTime::createFromFormat("Y-m-d", $selectedDate);

if (!$dateObject) {
    $dateObject = new DateTime();
}
$weekStart = clone $dateObject;
$weekStart->modify("monday this week");
$weekEnd = clone $weekStart;
$weekEnd->modify("+6 days");

$stmt = $pdo->prepare(
    "SELECT * FROM sleep_records
     WHERE user_id = ? AND sleep_date BETWEEN ? AND ?
     ORDER BY sleep_date ASC"
);
$stmt->execute([$userId, $weekStart->format("Y-m-d"), $weekEnd->format("Y-m-d")]);
$records = $stmt->fetchAll();

$totalMinutes = 0;
foreach ($records as $record) {
    $totalMinutes += (int)$record["duration_minutes"];
}
$average = count($records) > 0 ? (int)round($totalMinutes / count($records)) : 0;

$pageTitle = "Статистика";
require_once "includes/header.php";
?>
<h1 class="page-title">Статистика</h1>
<div class="card filter-card">
    <form method="GET" class="filter-form">
        <label>Выберите дату нужной недели</label>
        <input type="date" name="week" value="<?= h($selectedDate) ?>">
        <button class="button" type="submit">Показать</button>
    </form>
    <p class="muted">Период: <?= $weekStart->format("d.m.Y") ?> — <?= $weekEnd->format("d.m.Y") ?></p>
</div>

<?php if (count($records) === 0): ?>
    <div class="card empty-state"><h2>Нет записей</h2><p class="muted">За выбранную неделю записей нет, поэтому среднее значение не рассчитывается.</p></div>
<?php else: ?>
    <div class="stats-grid">
        <div class="stat-card"><span class="stat-icon">☾</span><p>Средняя длительность сна</p><strong><?= h(formatDuration($average)) ?></strong></div>
        <div class="stat-card"><span class="stat-icon">▣</span><p>Количество записей</p><strong><?= count($records) ?></strong></div>
        <div class="stat-card"><span class="stat-icon">◷</span><p>Всего за неделю</p><strong><?= h(formatDuration($totalMinutes)) ?></strong></div>
    </div>

    <div class="card table-card">
        <h2>Записи за неделю</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Дата</th><th>Продолжительность</th><th>Качество</th><th>Результат</th></tr></thead>
                <tbody>
                <?php foreach ($records as $record): ?>
                    <tr class="<?= $record["duration_minutes"] < 420 ? "short-sleep" : "" ?>">
                        <td><?= date("d.m.Y", strtotime($record["sleep_date"])) ?></td>
                        <td><?= h(formatDuration($record["duration_minutes"])) ?></td>
                        <td><?= (int)$record["quality"] ?>/5</td>
                        <td><?= $record["duration_minutes"] < 420 ? "Меньше 7 часов" : "7 часов или больше" ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?php require_once "includes/footer.php"; ?>
