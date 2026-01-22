<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <form action="register.php" method="post" class="form__on-index">
            <input type="text" name="login" placeholder="login">
            <input type="text" name="pass" placeholder="password">
            <button type="submit">Зарегистрироваться</button>
        </form>
        <form action="login.php" method="post" class="form__on-index">
            <input type="text" name="login" placeholder="login">
            <input type="text" name="pass" placeholder="password">
            <button type="submit">Войти</button>
        </form>
    </div>

</body>

</html>