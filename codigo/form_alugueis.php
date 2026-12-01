
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluguéis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="card shadow border-0 mx-auto" style="max-width: 650px;">

            <div class="card-header text-white text-center py-3" style="background-color: #173b65;">
                <h2 class="mb-0">Cadastro de Aluguéis</h2>
            </div>

            <div class="card-body p-4">

                <form action="salvar_alugueis.php" method="post">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cliente:</label>

                        <select name="idcliente" class="form-select" required>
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
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Equipamento:</label>

                        <select name="idequipamento" class="form-select" required>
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
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Data do aluguel:</label>
                        <input type="date" name="data_aluguel" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Data de devolução:</label>
                        <input type="date" name="data_devolucao" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Status:</label>

                        <select name="status" class="form-select" required>
                            <option value="Ativo">Ativo</option>
                            <option value="Pendente">Pendente</option>
                            <option value="Devolvido">Devolvido</option>
                            <option value="Atrasado">Atrasado</option>
                        </select>
                    </div>

                    <input type="submit" value="Salvar" class="btn btn-primary w-100">

                </form>

                <div class="text-center mt-4">
                    <a href="listar_alugueis.php" class="text-decoration-none">
                        Ver aluguéis cadastrados
                    </a>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
