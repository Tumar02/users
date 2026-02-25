<?php
include('db.php');

$login = filter_var(trim($_POST['login']), FILTER_SANITIZE_STRING);
$pass = filter_var(trim($_POST['pass']), FILTER_SANITIZE_STRING);

$result = $mysql->query("SELECT * FROM `users` WHERE `login` = '$login'");
$user = $result->fetch_assoc();

// Проверка хешированного пароля
if (!$user || !password_verify($pass, $user['pass'])) {
    echo 'Пользователь не найден или пароль неверный!';
    exit();
}

// Запоминаем ID пользователя на 1 час
setcookie('user_id', $user['id'], time() + 3600, '/');
header('Location: register_yes.php');
?>