
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>

    <form action="verificar_login.php" method="post">

        E-mail: <br>
        <input type="text" name="email" required>
        <br><br>

        Senha: <br>
        <input type="password" name="senha" required>
        <br><br>

        <input type="submit" value="Logar">

        <a href="form_cliente.php">Não tem conta? Cadastre-se!</a>

    </form>

</body>
</html>
