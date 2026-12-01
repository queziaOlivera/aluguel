<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$valor_diaria = $_POST['valor_diaria'];
$acessorios = $_POST['acessorios'];

$foto = "";
if (!empty($_FILES['foto']['name'])) {
    $extensao = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $foto = uniqid() . "." . $extensao;
    move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);
}

$sql = "INSERT INTO tb_equipamento
            (nome, descricao, valor_diaria, foto, acessorios)
        VALUES (?, ?, ?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $comando,
    "ssdss",
    $nome,
    $descricao,
    $valor_diaria,
    $foto,
    $acessorios
);

mysqli_stmt_execute($comando);

header("Location: listar_equipamentos.php");
exit;
?>