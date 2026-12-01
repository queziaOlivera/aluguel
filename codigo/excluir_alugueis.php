<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "DELETE FROM tb_aluguel WHERE idaluguel = '$id'";

mysqli_query($conexao, $sql);

header("Location: listar_alugueis.php");
?>