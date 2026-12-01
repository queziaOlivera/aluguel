
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">

        <form action="verificar_login.php" method="post" class="bg-white p-4 rounded-4 shadow" style="width: 100%; max-width: 420px;">

            <h2 class="text-center mb-4" style="color: #173b65;">
                Sistema de Aluguel
            </h2>

            <div class="mb-3">
                <label class="form-label">E-mail:</label>
                <input type="text" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Senha:</label>
                <input type="password" name="senha" class="form-control" required>
            </div>

            <input type="submit" value="Logar" class="btn btn-primary w-100 mb-3">

            <div class="text-center">
                <a href="form_cliente.php" class="text-decoration-none">
                    Não tem conta? Cadastre-se!
                </a>
            </div>

        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
