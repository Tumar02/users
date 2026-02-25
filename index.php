<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styel.css">
    <title>Регистрация на работу</title>
</head>
<body class="container mt-4">
    <h1>Анкета приема на гос. работу</h1>
    <form action="check.php" method="post" enctype="multipart/form-data">
        <input type="text" class="form-control mb-2" name="login" placeholder="Логин (от 5 симв.)" required>
        <input type="password" class="form-control mb-2" name="pass" placeholder="Пароль" required>
        <input type="text" class="form-control mb-2" name="name" placeholder="Имя" required>
        <input type="text" class="form-control mb-2" name="surname" placeholder="Фамилия" required>
        <input type="email" class="form-control mb-2" name="email" placeholder="Электронная почта" required>
        <input type="text" class="form-control mb-2" name="phone" placeholder="Номер телефона">
        <input type="text" class="form-control mb-2" name="city" placeholder="Город">
        <input type="text" class="form-control mb-2" name="inn" placeholder="ИНН">
        <input type="text" class="form-control mb-2" name="education" placeholder="Образование">
        <input type="text" class="form-control mb-2" name="position" placeholder="Желаемая должность">
        <textarea class="form-control mb-2" name="experience" placeholder="Опыт работы"></textarea>
        
        <label class="form-label">Загрузите ваше фото:</label>
        <input type="file" class="form-control mb-3" name="photo" accept="image/*" required>
        
        <button type="submit" class="btn btn-success w-100">Зарегистрироваться</button>
        <a href="authorization.php" class="d-block mt-3 text-center">Уже есть аккаунт?</a>
    </form>
</body>
</html>