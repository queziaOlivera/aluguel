
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Equipamentos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilo.css">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="card shadow border-0 mx-auto" style="max-width: 650px;">

            <div class="card-header text-white text-center py-3" style="background-color: #173b65;">
                <h2 class="mb-0 text-white">Cadastro de Equipamentos</h2>
            </div>

            <div class="card-body p-4">

                <form action="salvar_equipamentos.php" method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nome do equipamento:</label>
                        <input type="text" name="nome" maxlength="100" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Descrição:</label>
                        <textarea name="descricao" rows="4" cols="40" class="form-control" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Valor da diária (R$):</label>
                        <input type="number" name="valor_diaria" step="0.01" min="0" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Acessórios inclusos:</label>
                        <input type="text" name="acessorios" maxlength="255" placeholder="Ex.: Cabo de força, tripé, case" class="form-control">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Foto:</label>
                        <input type="file" name="foto" accept="image/*" class="form-control">
                    </div>

                    <input type="submit" value="Salvar" class="btn btn-primary w-100">

                </form>

                <div class="text-center mt-4">
                    <a href="listar_equipamento.php" class="text-decoration-none">
                        Ver equipamentos cadastrados
                    </a>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
