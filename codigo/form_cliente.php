<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Clientes</title>
</head>

<body>

    <h2>Cadastro de Clientes</h2>

    <form action="salvar_cliente.php" method="post">

        Nome: <br>
        <input type="text" name="nome" required>
        <br><br>

        E-mail: <br>
        <input type="email" name="email" required>
        <br><br>

        Telefone: <br>
        <input type="text" name="telefone" required>
        <br><br>

        Senha: <br>
        <input type="password" name="senha" required>
        <br><br>

        <input type="submit" value="Cadastrar">

    </form>

    <br>
    <a href="listar_cliente.php">Listar clientes</a>

</body>

</html>