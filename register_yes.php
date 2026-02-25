<?php
include('db.php');
if (!isset($_COOKIE['user_id'])) {
    header('Location: authorization.php');
    exit();
}

$id = $_COOKIE['user_id'];
$result = $mysql->query("SELECT * FROM `users` WHERE `id` = '$id'");
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Личный кабинет</title>
</head>
<body class="container mt-5">
    <div class="card p-4 shadow">
        <h1>Ваш профиль в системе</h1>
        <hr>
        <div class="row">
            <div class="col-md-4 text-center">
                <img src="uploads/<?=$user['photo']?>" class="img-thumbnail mb-3" style="max-width: 200px;">
                <h4><?=$user['name']?> <?=$user['surname']?></h4>
            </div>
            <div class="col-md-8">
                <p><strong>Email:</strong> <?=$user['email']?></p>
                <p><strong>Телефон:</strong> <?=$user['phone']?></p>
                <p><strong>Город:</strong> <?=$user['city']?></p>
                <p><strong>ИНН:</strong> <?=$user['inn']?></p>
                <p><strong>Образование:</strong> <?=$user['education']?></p>
                <p><strong>Должность:</strong> <?=$user['position']?></p>
                <p><strong>Опыт работы:</strong> <?=$user['experience']?></p>
            </div>
        </div>
        <a href="exit.php" class="btn btn-danger mt-3">Выйти</a>
    </div>
</body>
</html>