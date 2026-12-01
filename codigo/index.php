<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>

<form action="verificar_login.php" method="POST">
    Email: <br>
    <input type="email" name="email" required> <br><br>

    Senha: <br>
    <input type="password" name="senha" required> <br><br>

    <input type="submit" name="entrar" value="Entrar">
</form>

</body>
</html>