<?php
require_once "conexao.php";

$data_aluguel = $_POST['data_aluguel'];
$data_devolucao = $_POST['data_devolucao'];
$status = $_POST['status'];
$idcliente = $_POST['idcliente'];
$idequipamento = $_POST['idequipamento'];

$sql = "INSERT INTO tb_aluguel
            (data_aluguel, data_devolucao, status, idcliente, idequipamento)
        VALUES (?, ?, ?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $comando,
    "sssii",
    $data_aluguel,
    $data_devolucao,
    $status,
    $idcliente,
    $idequipamento
);

mysqli_stmt_execute($comando);

header("Location: listar_alugueis.php");
exit;
?>

