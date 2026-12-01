
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Equipamentos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilo.css">
</head>

<body class="bg-light">

    <div class="container py-5">

        <h2 class="text-center mb-4" style="color: #173b65;">
            Lista de Equipamentos
        </h2>

        <div class="row g-4">

            <?php
            require_once "conexao.php";

            $sql = "SELECT * FROM tb_equipamento";

            $resultados = mysqli_query($conexao, $sql);

            while ($linha = mysqli_fetch_array($resultados)) {

                $idequipamento = $linha['idequipamento'];
                $nome = $linha['nome'];
                $descricao = $linha['descricao'];
                $valor_diaria = $linha['valor_diaria'];
                $foto = $linha['foto'];
                $acessorios = $linha['acessorios'];

                echo "<div class='col-md-6 col-lg-4'>";
                echo "<div class='card h-100 shadow-sm border-0'>";
                echo "<div class='card-body p-4'>";

                echo "<h3 class='card-title mb-3' style='color: #173b65;'>$nome</h3>";

                echo "<img src='uploads/$foto' class='img-fluid rounded mb-3' style='max-height: 200px; width: 100%; object-fit: cover;'>";

                echo "<p class='card-text'><strong>Descrição:</strong> $descricao</p>";

                echo "<p class='card-text'><strong>Valor da diária:</strong> R$ $valor_diaria</p>";

                echo "<p class='card-text'><strong>Acessórios:</strong> $acessorios</p>";

                echo "</div>";
                echo "</div>";
                echo "</div>";
            }
            ?>

        </div>

        <div class="text-center mt-4">
            <a href="home.php" class="btn btn-outline-primary">
                Voltar página inícial
            </a>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
