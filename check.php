<?php
include('db.php');

// Собираем данные
$login = filter_var(trim($_POST['login']), FILTER_SANITIZE_STRING);
$name = filter_var(trim($_POST['name']), FILTER_SANITIZE_STRING);
$surname = filter_var(trim($_POST['surname']), FILTER_SANITIZE_STRING);
$pass = filter_var(trim($_POST['pass']), FILTER_SANITIZE_STRING);
$email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
$phone = $_POST['phone'];
$city = $_POST['city'];
$inn = $_POST['inn'];
$education = $_POST['education'];
$position = $_POST['position'];
$experience = $_POST['experience'];

// Хешируем пароль для безопасности
$pass = password_hash($pass, PASSWORD_DEFAULT);

// Загрузка фото
$photoName = time() . "_" . $_FILES['photo']['name'];
$path = "uploads/" . $photoName;

if(move_uploaded_file($_FILES['photo']['tmp_name'], $path)) {
    $mysql->query("INSERT INTO `users` (`login`, `pass`, `name`, `surname`, `email`, `phone`, `city`, `inn`, `education`, `position`, `experience`, `photo`) 
    VALUES ('$login', '$pass', '$name', '$surname', '$email', '$phone', '$city', '$inn', '$education', '$position', '$experience', '$photoName')");
    
    $mysql->close();
    header("Location: authorization.php"); // После регистрации — на вход
    exit();
} else {
    echo "Ошибка загрузки фото. Проверьте наличие папки 'uploads'.";
}
?>