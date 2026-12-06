<?php
require_once "config/db.php";
require_once "includes/functions.php";
requireLogin();

$userId = $_SESSION["user_id"];
$stmt = $pdo->prepare("SELECT * FROM sleep_records WHERE user_id = ? ORDER BY sleep_date DESC, id DESC");
$stmt->execute([$userId]);
$records = $stmt->fetchAll();

$pageTitle = "Дневник сна";
require_once "includes/header.php";
?>
<div class="page-heading">
    <div><h1 class="page-title">Мой дневник</h1><p class="muted">Ваши записи о сне</p></div>
    <a class="button" href="add_record.php">+ Добавить запись</a>
</div>

<div class="card table-card">
    <?php if (count($records) === 0): ?>
        <div class="empty-state"><div class="empty-icon">☾</div><h2>Записей пока нет</h2>
            <p class="muted">Добавьте первую запись о своём сне.</p>
            <a class="button" href="add_record.php">Добавить запись</a>
        </div>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr>
                <th>Дата</th><th>Время сна</th><th>Подъём</th>
                <th>Длительность</th><th>Качество</th><th>Действия</th>
            </tr></thead>
            <tbody>
            <?php foreach ($records as $record): ?>
                <tr class="<?= $record["duration_minutes"] < 420 ? "short-sleep" : "" ?>">
                    <td><?= date("d.m.Y", strtotime($record["sleep_date"])) ?></td>
                    <td><?= h(substr($record["bedtime"], 0, 5)) ?></td>
                    <td><?= h(substr($record["wake_time"], 0, 5)) ?></td>
                    <td><strong><?= h(formatDuration($record["duration_minutes"])) ?></strong></td>
                    <td><span class="quality quality-<?= (int)$record["quality"] ?>"><?= (int)$record["quality"] ?>/5</span></td>
                    <td class="actions">
                        <a href="edit_record.php?id=<?= (int)$record["id"] ?>">Изменить</a>
                        <a class="delete-link" href="delete_record.php?id=<?= (int)$record["id"] ?>" onclick="return confirm('Удалить эту запись?')">Удалить</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="table-note">Записи, в которых сон длился меньше 7 часов, подсвечиваются.</p>
    <?php endif; ?>
</div>
<?php require_once "includes/footer.php"; ?>
