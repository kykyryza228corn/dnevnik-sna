<?php
require_once "config/db.php";
require_once "includes/functions.php";
requireLogin();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $date = $_POST["sleep_date"] ?? "";
    $bedtime = $_POST["bedtime"] ?? "";
    $wakeTime = $_POST["wake_time"] ?? "";
    $quality = (int)($_POST["quality"] ?? 3);
    $note = trim($_POST["note"] ?? "");

    if ($date === "" || $bedtime === "" || $wakeTime === "") {
        $error = "Заполните дату и время сна.";
    } elseif ($bedtime === $wakeTime) {
        $error = "Время отхода ко сну и подъёма не должны совпадать.";
    } elseif ($quality < 1 || $quality > 5) {
        $error = "Оценка качества сна должна быть от 1 до 5.";
    } else {
        $duration = calculateSleepMinutes($bedtime, $wakeTime);

        $stmt = $pdo->prepare(
            "INSERT INTO sleep_records (user_id, sleep_date, bedtime, wake_time, duration_minutes, quality, note)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $_SESSION["user_id"], $date, $bedtime, $wakeTime, $duration, $quality, $note
        ]);

        setMessage("Запись успешно добавлена.");
        header("Location: diary.php");
        exit;
    }
}

$pageTitle = "Добавить запись";
require_once "includes/header.php";
?>
<h1 class="page-title">Добавить запись</h1>
<div class="card form-card">
    <?php if ($error): ?><div class="message error"><?= h($error) ?></div><?php endif; ?>
    <form method="POST" class="form">
        <label>Дата отхода ко сну</label>
        <input type="date" name="sleep_date" value="<?= date("Y-m-d") ?>" required>

        <div class="form-row">
            <div><label>Время отхода ко сну</label><input type="time" name="bedtime" id="bedtime" value="23:00" required></div>
            <div><label>Время подъёма</label><input type="time" name="wake_time" id="wake_time" value="07:00" required></div>
        </div>

        <p class="hint" id="duration-preview">Продолжительность сна: 8 ч 0 мин</p>
        <p class="hint">Если подъём происходит после полуночи, приложение автоматически учитывает следующий день.</p>

        <label>Качество сна</label>
        <select name="quality" required>
            <option value="5">5 — Отлично</option>
            <option value="4">4 — Хорошо</option>
            <option value="3" selected>3 — Нормально</option>
            <option value="2">2 — Плохо</option>
            <option value="1">1 — Очень плохо</option>
        </select>

        <label>Заметка (необязательно)</label>
        <textarea name="note" rows="3" placeholder="Например: проснулся один раз за ночь"></textarea>

        <div class="form-actions">
            <button class="button" type="submit">Сохранить</button>
            <a class="button button-outline" href="diary.php">Отмена</a>
        </div>
    </form>
</div>
<?php require_once "includes/footer.php"; ?>
