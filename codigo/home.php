
<?php
require_once "verificar_sessao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Aluguel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark" style="background-color: #173b65;">
        <div class="container">
            <span class="navbar-brand fw-bold">Sistema de Aluguel</span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
        </div>
    </nav>

    <div class="container py-5">

        <h2 class="text-center mb-4" style="color: #173b65;">
            Painel Inicial
        </h2>

        <p class="text-center text-secondary mb-5">
            Bem-vindo ao Sistema de Aluguel!
        </p>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title">Clientes</h5>
                        <p class="card-text text-secondary">Cadastre novos clientes.</p>
                        <a href="form_cliente.php" class="btn btn-primary">Cadastrar cliente</a>
                        <a href="listar_cliente.php" class="btn btn-outline-primary mt-2">Listar clientes</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title">Equipamentos</h5>
                        <p class="card-text text-secondary">Gerencie os equipamentos.</p>
                        <a href="form_equipamentos.php" class="btn btn-primary">Cadastrar equipamentos</a>
                        <a href="listar_equipamento.php" class="btn btn-outline-primary mt-2">Listar equipamentos</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title">Aluguéis</h5>
                        <p class="card-text text-secondary">Gerencie os aluguéis.</p>
                        <a href="form_alugueis.php" class="btn btn-primary">Cadastrar aluguel</a>
                        <a href="listar_aluguel.php" class="btn btn-outline-primary mt-2">Listar aluguéis</a>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
