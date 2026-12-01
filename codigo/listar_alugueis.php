
<?php
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Aluguéis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilo.css">
</head>

<body class="bg-light">

    <div class="container py-5">

        <h2 class="text-center mb-4" style="color: #173b65;">
            Lista de Aluguéis
        </h2>

        <div class="text-center mb-4">
            <a href="cadastro_aluguel.php" class="btn btn-primary">
                Cadastrar novo aluguel
            </a>
        </div>

        <?php

        $sql = "SELECT 
                    a.idaluguel,
                    a.data_aluguel,
                    a.data_devolucao,
                    a.status,
                    c.nome AS nome_cliente,
                    e.nome AS nome_equipamento,
                    e.valor_diaria
                FROM tb_aluguel a
                INNER JOIN tb_cliente c ON a.idcliente = c.idcliente
                INNER JOIN tb_equipamento e ON a.idequipamento = e.idequipamento
                ORDER BY a.idaluguel DESC";

        $comando = mysqli_prepare($conexao, $sql);

        mysqli_stmt_execute($comando);

        $resultado = mysqli_stmt_get_result($comando);

        while ($aluguel = mysqli_fetch_array($resultado)) {

            $id = (int) $aluguel['idaluguel'];
            $cliente = htmlspecialchars($aluguel['nome_cliente'], ENT_QUOTES, 'UTF-8');
            $equipamento = htmlspecialchars($aluguel['nome_equipamento'], ENT_QUOTES, 'UTF-8');
            $status = htmlspecialchars($aluguel['status'], ENT_QUOTES, 'UTF-8');

            $data_aluguel_fmt = !empty($aluguel['data_aluguel'])
                ? date("d/m/Y", strtotime($aluguel['data_aluguel']))
                : "-";

            $data_devolucao_fmt = !empty($aluguel['data_devolucao'])
                ? date("d/m/Y", strtotime($aluguel['data_devolucao']))
                : "-";

            $valor_diaria_fmt = number_format((float) $aluguel['valor_diaria'], 2, ',', '.');

        ?>

            <div id="aluguel<?= $id ?>" class="card shadow-sm border-0 mb-3">

                <div class="card-body p-4">

                    <h3 class="card-title mb-3" style="color: #173b65;">
                        Aluguel #<?= $id ?> — <?= $equipamento ?>
                    </h3>

                    <p class="mb-2"><strong>Cliente:</strong> <?= $cliente ?></p>

                    <p class="mb-2"><strong>Data do aluguel:</strong> <?= $data_aluguel_fmt ?></p>

                    <p class="mb-2"><strong>Data de devolução:</strong> <?= $data_devolucao_fmt ?></p>

                    <p class="mb-2"><strong>Valor da diária:</strong> R$ <?= $valor_diaria_fmt ?></p>

                    <p class="mb-3"><strong>Status:</strong> <?= $status ?></p>

                    <a href="editar_aluguel.php?id=<?= $id ?>" class="btn btn-outline-primary btn-sm">
                        Editar
                    </a>

                    <a href="excluir_aluguel.php?id=<?= $id ?>"
                       class="btn btn-outline-danger btn-sm"
                       onclick="return confirm('Deseja realmente excluir este aluguel?')">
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
