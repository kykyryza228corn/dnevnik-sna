<?php
require_once "config/db.php";
require_once "includes/functions.php";
requireLogin();

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM sleep_records WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION["user_id"]]);
$record = $stmt->fetch();

if (!$record) {
    setMessage("Запись не найдена.", "error");
    header("Location: diary.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $date = $_POST["sleep_date"] ?? "";
    $bedtime = $_POST["bedtime"] ?? "";
    $wakeTime = $_POST["wake_time"] ?? "";
    $quality = (int)($_POST["quality"] ?? 3);
    $note = trim($_POST["note"] ?? "");

    if ($date === "" || $bedtime === "" || $wakeTime === "") {
        $error = "Заполните все обязательные поля.";
    } elseif ($bedtime === $wakeTime) {
        $error = "Время сна и подъёма не должны совпадать.";
    } else {
        $duration = calculateSleepMinutes($bedtime, $wakeTime);
        $update = $pdo->prepare(
            "UPDATE sleep_records
             SET sleep_date = ?, bedtime = ?, wake_time = ?, duration_minutes = ?, quality = ?, note = ?
             WHERE id = ? AND user_id = ?"
        );
        $update->execute([
            $date, $bedtime, $wakeTime, $duration, $quality, $note,
            $id, $_SESSION["user_id"]
        ]);

        setMessage("Запись изменена.");
        header("Location: diary.php");
        exit;
    }
}

$pageTitle = "Редактировать запись";
require_once "includes/header.php";
?>
<h1 class="page-title">Редактировать запись</h1>
<div class="card form-card">
    <?php if ($error): ?><div class="message error"><?= h($error) ?></div><?php endif; ?>
    <form method="POST" class="form">
        <label>Дата отхода ко сну</label>
        <input type="date" name="sleep_date" value="<?= h($record["sleep_date"]) ?>" required>
        <div class="form-row">
            <div><label>Время отхода ко сну</label><input type="time" name="bedtime" value="<?= h(substr($record["bedtime"], 0, 5)) ?>" required></div>
            <div><label>Время подъёма</label><input type="time" name="wake_time" value="<?= h(substr($record["wake_time"], 0, 5)) ?>" required></div>
        </div>
        <label>Качество сна</label>
        <select name="quality">
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <option value="<?= $i ?>" <?= (int)$record["quality"] === $i ? "selected" : "" ?>><?= $i ?> из 5</option>
            <?php endfor; ?>
        </select>
        <label>Заметка</label>
        <textarea name="note" rows="3"><?= h($record["note"]) ?></textarea>
        <div class="form-actions">
            <button class="button" type="submit">Сохранить изменения</button>
            <a class="button button-outline" href="diary.php">Отмена</a>
        </div>
    </form>
</div>
<?php require_once "includes/footer.php"; ?>
