<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;

try {
    $pdo = Database::getConnection();
    
    $email = 'admin@local';
    $password = 'admin'; // Пароль для входа
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Проверяем, нет ли уже такого пользователя
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        echo "Пользователь $email уже существует.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
        $stmt->execute([$email, $hash]);
        echo "<h2>✅ Администратор успешно создан!</h2>";
        echo "<p><b>Логин:</b> $email</p>";
        echo "<p><b>Пароль:</b> $password</p>";
        echo "<p><a href='/login'>Перейти на страницу входа</a></p>";
    }
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage();
}