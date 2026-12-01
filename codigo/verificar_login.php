<?php
session_start();

require_once "conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM tb_cliente WHERE email = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "s", $email);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$quantidade = mysqli_num_rows($resultado);

if ($quantidade == 1) {

    $cliente = mysqli_fetch_array($resultado);

    if (password_verify($senha, $cliente['senha'])) {

        $_SESSION['idcliente'] = $cliente['idcliente'];
        $_SESSION['nome'] = $cliente['nome'];
        $_SESSION['email'] = $cliente['email'];

        header("Location: home.php");
        exit;

    } else {
        header("Location: index.php");
        exit;
    }

} else {
    header("Location: index.php");
    exit;
}