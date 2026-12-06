<?php
require_once "config/db.php";
require_once "includes/functions.php";

if (isLoggedIn()) {
    header("Location: profile.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["role"] = $user["role"];

        header("Location: profile.php");
        exit;
    } else {
        $error = "Неверный email или пароль.";
    }
}

$pageTitle = "Вход";
require_once "includes/header.php";
?>
<div class="auth-card">
    <div class="auth-logo">☾</div>
    <h1>Дневник сна</h1>
    <p class="muted">Войдите в свой аккаунт</p>

    <?php if ($error): ?><div class="message error"><?= h($error) ?></div><?php endif; ?>

    <form method="POST" class="form">
        <label>Email</label>
        <input type="email" name="email" placeholder="Введите email" required>

        <label>Пароль</label>
        <input type="password" name="password" placeholder="Введите пароль" required>

        <button class="button full-width" type="submit">Войти</button>
    </form>
    <p class="auth-bottom">Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a></p>
    <a class="back-link" href="index.php">Вернуться на главную</a>
</div>
<?php require_once "includes/footer.php"; ?>
