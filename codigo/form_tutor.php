<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-4">

        <div class="card p-4 mx-auto" style="max-widht: 500px;">

            <h2 class="text-center text-primary mb-4">Cadastro de Tutor</h2>

            <form action="salvar_tutor.php" method="post" enctype="multipart/form-data">

                <label class="form-label">Nome:</label>
                <input type="text" name="nome" class="form-control mb-3">

                <label class="form-label">CPF:</label>
                <input type="text" name="cpf" class="form-control mb-3">

                <label class="form-label">Telefone:</label>
                <input type="text" name="telefone" class="form-control mb-3">

                <label class="form-label">Email:</label>
                <input type="text" name="email" class="form-control mb-3">

                <label class="form-label">Senha:</label>
                <input type="text" name="senha" class="form-control mb-3">

                <label class="form-label">Endereço:</label>
                <input type="text" name="endereco" class="form-control mb-3">

                <label class="form-label">Foto:</label>
                <input type="file" name="foto" class="form-control mb-3">

                <input type="submit" value="Cadastrar" class="btn btn-secondary w-100 mt-2">
                Voltar
                </a>
            </form>
        </div>
    </div>
</body>

</html>