<?php
require_once "config/db.php";
require_once "includes/functions.php";

if (isLoggedIn()) {
    header("Location: profile.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $passwordAgain = $_POST["password_again"] ?? "";

    if ($name === "" || $email === "" || $password === "") {
        $error = "Заполните все поля.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Введите корректный email.";
    } elseif (strlen($password) < 6) {
        $error = "Пароль должен содержать минимум 6 символов.";
    } elseif ($password !== $passwordAgain) {
        $error = "Пароли не совпадают.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = "Пользователь с таким email уже существует.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
            );
            $stmt->execute([$name, $email, $hash]);

            setMessage("Регистрация прошла успешно. Теперь войдите в аккаунт.");
            header("Location: login.php");
            exit;
        }
    }
}

$pageTitle = "Регистрация";
require_once "includes/header.php";
?>
<div class="auth-card">
    <div class="auth-logo">☾</div>
    <h1>Создать аккаунт</h1>
    <p class="muted">Заполните форму регистрации</p>

    <?php if ($error): ?><div class="message error"><?= h($error) ?></div><?php endif; ?>

    <form method="POST" class="form">
        <label>Имя</label>
        <input type="text" name="name" placeholder="Ваше имя" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="example@mail.ru" required>

        <label>Пароль</label>
        <input type="password" name="password" minlength="6" required>

        <label>Повторите пароль</label>
        <input type="password" name="password_again" minlength="6" required>

        <button class="button full-width" type="submit">Зарегистрироваться</button>
    </form>
    <p class="auth-bottom">Уже есть аккаунт? <a href="login.php">Войти</a></p>
</div>
<?php require_once "includes/footer.php"; ?>
