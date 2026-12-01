
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Equipamentos</title>

    <style>
        div {
            border-style: solid;
            padding: 10px;
        }

        .equipamentos {
            border-color: blue;
        }

        .equipamento {
            border-color: black;
            margin: 10px;
        }
    </style>

</head>

<body>

    <h2>Lista de Equipamentos</h2>

    <div class="equipamentos">

        <?php
        require_once "conexao.php";

        $sql = "SELECT * FROM tb_equipamento";

        $comando = mysqli_prepare($conexao, $sql);

        mysqli_stmt_execute($comando);

        $resultados = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultados)) {

            $idequipamento = $linha['idequipamento'];
            $nome = $linha['nome'];
            $descricao = $linha['descricao'];
            $valor_diaria = $linha['valor_diaria'];
            $foto = $linha['foto'];
            $acessorios = $linha['acessorios'];

            echo "<div class='equipamento'>";

            echo "<h3>$nome</h3>";

            echo "<img src='uploads/$foto' width='150'>";

            echo "<p>Descrição: $descricao</p>";

            echo "<p>Valor da diária: R$ $valor_diaria</p>";

            echo "<p>Acessórios: $acessorios</p>";

            echo "</div>";
        }

        mysqli_stmt_close($comando);
        ?>

    </div>

    <br>

    <a href="index.php">Voltar ao início</a>

</body>
</html>
