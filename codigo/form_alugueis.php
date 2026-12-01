
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluguéis</title>
</head>

<body>

    <h2>Cadastro de Aluguéis</h2>

    <form action="salvar_alugueis.php" method="post">

        Cliente: <br>
        <select name="idcliente" required>
            <option value="">Selecione um cliente</option>

            <?php
            require_once "conexao.php";

            $sql_cliente = "SELECT idcliente, nome FROM tb_cliente ORDER BY nome ASC";

            $comando_cliente = mysqli_prepare($conexao, $sql_cliente);
            mysqli_stmt_execute($comando_cliente);
            $clientes = mysqli_stmt_get_result($comando_cliente);

            while ($cliente = mysqli_fetch_array($clientes)) {
                $idcliente = $cliente['idcliente'];
                $cliente_nome = htmlspecialchars($cliente['nome'], ENT_QUOTES, 'UTF-8');

                echo "<option value='$idcliente'>$cliente_nome</option>";
            }

            mysqli_stmt_close($comando_cliente);
            ?>
        </select>
        <br><br>

        Equipamento: <br>
        <select name="idequipamento" required>
            <option value="">Selecione um equipamento</option>

            <?php
            $sql_equip = "SELECT idequipamento, nome, valor_diaria FROM tb_equipamento ORDER BY nome ASC";

            $comando_equip = mysqli_prepare($conexao, $sql_equip);
            mysqli_stmt_execute($comando_equip);
            $equipamentos = mysqli_stmt_get_result($comando_equip);

            while ($equip = mysqli_fetch_array($equipamentos)) {
                $idequipamento = $equip['idequipamento'];
                $equip_nome = htmlspecialchars($equip['nome'], ENT_QUOTES, 'UTF-8');
                $valor_diaria = number_format((float)$equip['valor_diaria'], 2, ',', '.');

                echo "<option value='$idequipamento'>$equip_nome (R$ $valor_diaria/dia)</option>";
            }

            mysqli_stmt_close($comando_equip);
            ?>
        </select>
        <br><br>

        Data do aluguel: <br>
        <input type="date" name="data_aluguel" required>
        <br><br>

        Data de devolução: <br>
        <input type="date" name="data_devolucao" required>
        <br><br>

        Status: <br>
        <select name="status" required>
            <option value="Ativo">Ativo</option>
            <option value="Pendente">Pendente</option>
            <option value="Devolvido">Devolvido</option>
            <option value="Atrasado">Atrasado</option>
        </select>
        <br><br>

        <input type="submit" value="Salvar">

    </form>

    <br>
    <a href="listar_aluguel.php">Ver aluguéis cadastrados</a>

</body>

</html>
