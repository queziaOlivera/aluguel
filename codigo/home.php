<<<<<<< HEAD
=======
<?php
require_once "verifica_login.php";
require_once "conexao.php";

$nome_usuario = htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário', ENT_QUOTES, 'UTF-8');

$sql_alugueis = "SELECT COUNT(*) AS total FROM tb_aluguel";
$res_alugueis = mysqli_query($conexao, $sql_alugueis);
$total_alugueis = (int) mysqli_fetch_array($res_alugueis)['total'];

$sql_clientes = "SELECT COUNT(*) AS total FROM tb_cliente";
$res_clientes = mysqli_query($conexao, $sql_clientes);
$total_clientes = (int) mysqli_fetch_array($res_clientes)['total'];

$sql_equipamentos = "SELECT COUNT(*) AS total FROM tb_equipamento";
$res_equipamentos = mysqli_query($conexao, $sql_equipamentos);
$total_equipamentos = (int) mysqli_fetch_array($res_equipamentos)['total'];
?>
>>>>>>> 0721e456432c9c7e450b4f3875a9e945253f43a6

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Sistema de Aluguel</title>
=======
    <title>Painel Inicial - Sistema de Aluguel</title>
>>>>>>> 0721e456432c9c7e450b4f3875a9e945253f43a6
</head>

<body>

<<<<<<< HEAD
    <h2>Sistema de Aluguel</h2>

    <ul>
        <li><a href="form_cliente.php">Cadastro de clientes</a></li>
        <li><a href="listar_cliente.php">Listagem de clientes</a></li>
=======
    <h2>Painel do Sistema de Aluguel</h2>

    <p>
        Olá, <strong><?= $nome_usuario ?></strong>!
        | <a href="logout.php">Sair</a>
    </p>

    <hr>

    <h3>Resumo Geral</h3>

    <ul>
        <li>Aluguéis cadastrados: <strong><?= $total_alugueis ?></strong></li>
        <li>Clientes cadastrados: <strong><?= $total_clientes ?></strong></li>
        <li>Equipamentos cadastrados: <strong><?= $total_equipamentos ?></strong></li>
    </ul>

    <hr>

    <h3>Acesso Rápido</h3>

    <ul>
        <li><a href="cad_alugueis.php">Cadastrar aluguel</a></li>
        <li><a href="listar_alugueis.php">Listar aluguéis</a></li>
        <li><a href="form_cliente.php">Cadastrar cliente</a></li>
        <li><a href="listar_cliente.php">Listar clientes</a></li>
        <li><a href="index.php">Voltar ao index</a></li>
>>>>>>> 0721e456432c9c7e450b4f3875a9e945253f43a6
    </ul>

</body>

<<<<<<< HEAD
</html>
=======
</html>
>>>>>>> 0721e456432c9c7e450b4f3875a9e945253f43a6
