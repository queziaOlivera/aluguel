<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM tb_aluguel WHERE idaluguel = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $id);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$aluguel = mysqli_fetch_array($resultado);

if (!$aluguel) {
    die("Aluguel não encontrado.");
}

$sql_clientes = "SELECT idcliente, nome FROM tb_cliente ORDER BY nome ASC";
$res_clientes = mysqli_query($conexao, $sql_clientes);

$sql_equipamentos = "SELECT idequipamento, nome FROM tb_equipamento ORDER BY nome ASC";
$res_equipamentos = mysqli_query($conexao, $sql_equipamentos);

$status_atual = $aluguel['status'];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Aluguel</title>
</head>

<body>

    <h2>Editar Aluguel</h2>

    <form action="salvar_edicao_aluguel.php" method="post">

        <input type="hidden" name="idaluguel"
               value="<?= (int) $aluguel['idaluguel'] ?>">

        Cliente: <br>
        <select name="idcliente" required>
            <?php
            while ($cliente = mysqli_fetch_array($res_clientes)) {
                $idcliente = (int) $cliente['idcliente'];
                $nome_cliente = htmlspecialchars($cliente['nome'], ENT_QUOTES, 'UTF-8');
                $selected = ($idcliente === (int) $aluguel['idcliente']) ? "selected" : "";

                echo "<option value='$idcliente' $selected>$nome_cliente</option>";
            }
            ?>
        </select>
        <br><br>

        Equipamento: <br>
        <select name="idequipamento" required>
            <?php
            while ($equip = mysqli_fetch_array($res_equipamentos)) {
                $idequipamento = (int) $equip['idequipamento'];
                $nome_equip = htmlspecialchars($equip['nome'], ENT_QUOTES, 'UTF-8');
                $selected = ($idequipamento === (int) $aluguel['idequipamento']) ? "selected" : "";

                echo "<option value='$idequipamento' $selected>$nome_equip</option>";
            }
            ?>
        </select>
        <br><br>

        Data do aluguel: <br>
        <input type="date" name="data_aluguel"
               value="<?= htmlspecialchars($aluguel['data_aluguel'], ENT_QUOTES, 'UTF-8') ?>" required>
        <br><br>

        Data de devolução: <br>
        <input type="date" name="data_devolucao"
               value="<?= htmlspecialchars($aluguel['data_devolucao'], ENT_QUOTES, 'UTF-8') ?>" required>
        <br><br>

        Status: <br>
        <select name="status" required>
            <option value="Ativo" <?= ($status_atual === "Ativo") ? "selected" : "" ?>>Ativo</option>
            <option value="Pendente" <?= ($status_atual === "Pendente") ? "selected" : "" ?>>Pendente</option>
            <option value="Devolvido" <?= ($status_atual === "Devolvido") ? "selected" : "" ?>>Devolvido</option>
            <option value="Atrasado" <?= ($status_atual === "Atrasado") ? "selected" : "" ?>>Atrasado</option>
        </select>
        <br><br>

        <input type="submit" value="Salvar alterações">

    </form>

    <br>
    <a href="listar_alugueis.php">Voltar</a>

</body>
</html>