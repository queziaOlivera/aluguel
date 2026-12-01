<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Equipamentos</title>
</head>

<body>

    <h2>Cadastro de Equipamentos</h2>

    <form action="salvar_equipamentos.php" method="post" enctype="multipart/form-data">

        Nome do equipamento: <br>
        <input type="text" name="nome" maxlength="100" required> <br><br>

        Descrição: <br>
        <textarea name="descricao" rows="4" cols="40" required></textarea> <br><br>

        Valor da diária (R$): <br>
        <input type="number" name="valor_diaria" step="0.01" min="0" required> <br><br>

        Acessórios inclusos: <br>
        <input type="text" name="acessorios" maxlength="255" placeholder="Ex.: Cabo de força, tripé, case"> <br><br>

        Foto: <br>
        <input type="file" name="foto" accept="image/*"> <br><br>

        <input type="submit" value="Salvar">

    </form>

    <br>
    <a href="listar_equipamentos.php">Ver equipamentos cadastrados</a>

</body>

</html>