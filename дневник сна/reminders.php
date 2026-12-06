<?php
require_once "config/db.php";
require_once "includes/functions.php";
requireLogin();

$userId = $_SESSION["user_id"];
$stmt = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = ?");
$stmt->execute([$userId]);
$settings = $stmt->fetch();

if (!$settings) {
    $pdo->prepare("INSERT INTO user_settings (user_id) VALUES (?)")->execute([$userId]);
    $stmt->execute([$userId]);
    $settings = $stmt->fetch();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $enabled = isset($_POST["reminder_enabled"]) ? 1 : 0;
    $time = $_POST["reminder_time"] ?? "22:30";

    $update = $pdo->prepare(
        "UPDATE user_settings SET reminder_enabled = ?, reminder_time = ? WHERE user_id = ?"
    );
    $update->execute([$enabled, $time, $userId]);

    setMessage("Настройки напоминаний сохранены.");
    header("Location: reminders.php");
    exit;
}

$pageTitle = "Напоминания";
require_once "includes/header.php";
?>
<h1 class="page-title">Напоминания о сне</h1>
<div class="card form-card">
    <form method="POST" class="form">
        <label class="switch-label">
            <span>Включить напоминания</span>
            <input type="checkbox" name="reminder_enabled" <?= $settings["reminder_enabled"] ? "checked" : "" ?>>
        </label>
        <label>Время напоминания</label>
        <input type="time" name="reminder_time" value="<?= h(substr($settings["reminder_time"], 0, 5)) ?>" required>
       
        <button class="button" type="submit">Сохранить</button>
    </form>
</div>
<?php require_once "includes/footer.php"; ?>
