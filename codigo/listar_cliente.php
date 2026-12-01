
<?php
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilo.css">
</head>

<body class="bg-light">

    <div class="container py-5">

        <h2 class="text-center mb-4" style="color: #173b65;">
            Lista de Clientes
        </h2>

        <div class="text-center mb-4">
            <a href="form_cliente.php" class="btn btn-primary">
                Cadastrar novo cliente
            </a>
        </div>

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

            <div id="cliente<?= $id ?>" class="card shadow-sm border-0 mb-3">

                <div class="card-body p-4">

                    <h3 class="card-title mb-3" style="color: #173b65;">
                        <?= $nome ?>
                    </h3>

                    <p class="mb-2">
                        <strong>E-mail:</strong> <?= $email ?>
                    </p>

                    <p class="mb-3">
                        <strong>Telefone:</strong> <?= $telefone ?>
                    </p>

                    <a href="editar_cliente.php?id=<?= $id ?>" class="btn btn-outline-primary btn-sm">
                        Editar
                    </a>

                    <a href="excluir_cliente.php?id=<?= $id ?>"
                       class="btn btn-outline-danger btn-sm"
                       onclick="return confirm('Deseja realmente excluir este cliente?')">
                        Excluir
                    </a>

                </div>
            </div>

        <?php
        }

        mysqli_stmt_close($comando);
        ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
