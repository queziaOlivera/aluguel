
<?php
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
</head>

<body>

    <h2>Lista de Clientes</h2>

    <a href="form_cliente.php">Cadastrar novo cliente</a>

    <br><br>

    <?php

    $sql = "SELECT idcliente, nome, email, telefone FROM tb_cliente";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_execute($comando);

    $resultado = mysqli_stmt_get_result($comando);

    while ($cliente = mysqli_fetch_array($resultado)) {

        $id = (int) $cliente['idcliente'];
        $nome = htmlspecialchars($cliente['nome'], ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($cliente['email'], ENT_QUOTES, 'UTF-8');
        $telefone = htmlspecialchars($cliente['telefone'], ENT_QUOTES, 'UTF-8');

    ?>

        <div id="cliente<?= $id ?>">

            <h3><?= $nome ?></h3>

            <p>E-mail: <?= $email ?></p>

            <p>Telefone: <?= $telefone ?></p>

            <a href="editar_cliente.php?id=<?= $id ?>">
                Editar
            </a>

            |

            <a href="excluir_cliente.php?id=<?= $id ?>"
               onclick="return confirm('Deseja realmente excluir este cliente?')">
                Excluir
            </a>

        </div>

        <hr>

    <?php
    }

    mysqli_stmt_close($comando);
    ?>

</body>
</html>
