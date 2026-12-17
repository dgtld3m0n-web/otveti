<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Регистрация</title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css?v=4">
</head>
<body class="center-page">
<div class="wire-card auth-card">
    <h1 class="pixel-heading">Регистрация</h1>
    <?php if (!empty($error)): ?>
        <div class="wire-alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <form method="post" action="/register" class="auth-form">
        <input name="email" type="email" class="wire-input" placeholder="E-mail" required>
        <input name="password" type="password" class="wire-input" placeholder="Пароль" required>
        <button type="submit" class="submit-pill small-pill">СОЗДАТЬ АККАУНТ</button>
    </form>
    <p class="auth-switch"><a class="wire-link" href="/login">Уже есть аккаунт? Войти</a></p>
</div>
</body>
</html>