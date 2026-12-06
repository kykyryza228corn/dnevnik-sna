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
    $theme = $_POST["theme"] ?? "light";
    $language = $_POST["language"] ?? "ru";

    if (!in_array($theme, ["light", "dark"], true)) $theme = "light";
    if (!in_array($language, ["ru", "en"], true)) $language = "ru";

    $update = $pdo->prepare("UPDATE user_settings SET theme = ?, language = ? WHERE user_id = ?");
    $update->execute([$theme, $language, $userId]);

    setMessage("Настройки сохранены.");
    header("Location: settings.php");
    exit;
}

$pageTitle = "Настройки";
require_once "includes/header.php";
?>
<h1 class="page-title">Настройки приложения</h1>
<div class="card form-card">
    <form method="POST" class="form">
        <label>Тема оформления</label>
        <select name="theme">
            <option value="light" <?= $settings["theme"] === "light" ? "selected" : "" ?>>Светлая</option>
            <option value="dark" <?= $settings["theme"] === "dark" ? "selected" : "" ?>>Тёмная</option>
        </select>

        <label>Язык</label>
        <select name="language">
            <option value="ru" <?= $settings["language"] === "ru" ? "selected" : "" ?>>Русский</option>
            <option value="en" <?= $settings["language"] === "en" ? "selected" : "" ?>>English</option>
        </select>

        <p class="hint">В этой версии выбор сохраняется в базе данных. Перевод интерфейса можно добавить отдельно.</p>
        <button class="button" type="submit">Сохранить</button>
    </form>
</div>
<?php require_once "includes/footer.php"; ?>
