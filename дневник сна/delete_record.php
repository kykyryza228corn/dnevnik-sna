<?php
require_once "config/db.php";
require_once "includes/functions.php";
requireLogin();

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("DELETE FROM sleep_records WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION["user_id"]]);

if ($stmt->rowCount() > 0) {
    setMessage("Запись удалена.");
} else {
    setMessage("Запись не найдена.", "error");
}

header("Location: diary.php");
exit;
?>
