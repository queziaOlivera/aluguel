
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Clientes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="card shadow border-0 mx-auto" style="max-width: 550px;">

            <div class="card-header text-white text-center py-3" style="background-color: #173b65;">
                <h2 class="mb-0">Cadastro de Clientes</h2>
            </div>

            <div class="card-body p-4">

                <form action="salvar_cliente.php" method="post">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nome:</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">E-mail:</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Telefone:</label>
                        <input type="text" name="telefone" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Senha:</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>

                    <input type="submit" value="Cadastrar" class="btn btn-primary w-100">

                </form>

                <div class="text-center mt-4">
                    <a href="listar_cliente.php" class="text-decoration-none">
                        Listar clientes
                    </a>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
