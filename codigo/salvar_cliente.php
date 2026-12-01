<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$senha = $_POST['senha'];

$senha_nova = password_hash($senha, PASSWORD_DEFAULT);

$sql = "INSERT INTO tb_cliente (nome, email, telefone, senha)
VALUES ('$nome', '$email', '$telefone', '$senha_nova')";

mysqli_query($conexao, $sql);

header("Location: index.php");
?>
