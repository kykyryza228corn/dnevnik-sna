<?php
require_once "config/db.php";
require_once "includes/functions.php";
requireAdmin();

// Получаем общее количество пользователей и записей.
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$recordCount = $pdo->query("SELECT COUNT(*) FROM sleep_records")->fetchColumn();

$users = $pdo->query(
    "SELECT users.id, users.name, users.email, users.role, users.created_at,
            COUNT(sleep_records.id) AS records_count
     FROM users
     LEFT JOIN sleep_records ON users.id = sleep_records.user_id
     GROUP BY users.id
     ORDER BY users.created_at DESC"
)->fetchAll();

$pageTitle = "Админ-панель";
require_once "includes/header.php";
?>
<h1 class="page-title">Админ-панель</h1>
<div class="stats-grid">
    <div class="stat-card"><span class="stat-icon">♙</span><p>Пользователи</p><strong><?= (int)$userCount ?></strong></div>
    <div class="stat-card"><span class="stat-icon">▣</span><p>Записи о сне</p><strong><?= (int)$recordCount ?></strong></div>
    <div class="stat-card"><span class="stat-icon">⚙</span><p>Ваша роль</p><strong>Администратор</strong></div>
</div>

<div class="card table-card">
    <div class="page-heading"><h2>Пользователи</h2><span class="muted">Список зарегистрированных аккаунтов</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Имя</th><th>Email</th><th>Роль</th><th>Записей</th><th>Регистрация</th></tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= (int)$user["id"] ?></td>
                    <td><?= h($user["name"]) ?></td>
                    <td><?= h($user["email"]) ?></td>
                    <td><span class="quality"><?= h($user["role"]) ?></span></td>
                    <td><?= (int)$user["records_count"] ?></td>
                    <td><?= date("d.m.Y", strtotime($user["created_at"])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="hint">Администратор может просматривать список пользователей и общую статистику. Доступ к странице закрыт для обычных аккаунтов.</p>
</div>
<?php require_once "includes/footer.php"; ?>
