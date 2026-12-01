
<?php
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Aluguéis</title>
</head>

<body>

    <h2>Lista de Aluguéis</h2>

    <a href="cadastro_aluguel.php">Cadastrar novo aluguel</a>

    <br><br>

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

        <div id="aluguel<?= $id ?>">

            <h3>Aluguel #<?= $id ?> — <?= $equipamento ?></h3>

            <p>Cliente: <?= $cliente ?></p>

            <p>Data do aluguel: <?= $data_aluguel_fmt ?></p>

            <p>Data de devolução: <?= $data_devolucao_fmt ?></p>

            <p>Valor da diária: R$ <?= $valor_diaria_fmt ?></p>

            <p>Status: <?= $status ?></p>

            <a href="editar_aluguel.php?id=<?= $id ?>">
                Editar
            </a>

            |

            <a href="excluir_aluguel.php?id=<?= $id ?>"
               onclick="return confirm('Deseja realmente excluir este aluguel?')">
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
