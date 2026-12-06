<?php
require_once "config/db.php";
require_once "includes/functions.php";
requireLogin();

$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION["user_id"]]);
$notifications = $stmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["mark_read"])) {
    $update = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $update->execute([$_SESSION["user_id"]]);
    setMessage("Уведомления отмечены как прочитанные.");
    header("Location: notifications.php");
    exit;
}

$pageTitle = "Уведомления";
require_once "includes/header.php";
?>
<div class="page-heading">
    <h1 class="page-title">Уведомления</h1>
    <?php if (count($notifications) > 0): ?>
        <form method="POST"><button class="button button-outline" name="mark_read" value="1">Отметить все прочитанными</button></form>
    <?php endif; ?>
</div>

<div class="card">
    <?php if (!$notifications): ?>
        <div class="empty-state"><div class="empty-icon">♧</div><h2>У вас нет новых уведомлений</h2><p class="muted">Здесь будут отображаться сообщения приложения.</p></div>
    <?php else: ?>
        <?php foreach ($notifications as $notification): ?>
            <div class="notification-row <?= $notification["is_read"] ? "" : "unread" ?>">
                <div class="notification-icon">♧</div>
                <div><strong><?= h($notification["title"]) ?></strong><p><?= h($notification["message"]) ?></p>
                    <small><?= date("d.m.Y H:i", strtotime($notification["created_at"])) ?></small></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php require_once "includes/footer.php"; ?>
