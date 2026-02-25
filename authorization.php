<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/styel.css">
    <title>Document</title>
</head>
<body>
    
    <h1>Форма авторизации</h1>
    <form action="auth.php" method="post" enctype="multipart/form-data">
        <input type="text" class="form-control" name="login" id="login" placeholder="укажите логин">
        <input type="password" class="form-control" name="pass" id="pass" placeholder="укажите пароль">
        <button type="submit" class="btn btn-success">авторизация</button>

        <br>

        <a href="index.php">У вас нет аккаунта?</a>
    </form>

</body>
</html>