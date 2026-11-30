<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="bg-light">
        <div class="container mt-5">
            <div class="card p-4 mx-auto" style="max-width: 400px;">

                <h2 class="text-center text-primary">Login</h2>

                <form action="verificar_login.php" method="post">

                    Email:
                    <input type="text" name="email" class="form-control mb-3">

                    Senha:
                    <input type="text" name="senha" class="form-control mb-3">

                    <input type="submit" value="Logar" class="btn btn-primary w-100">

                    <p class="text-center mt-3">
                        <a href="form_tutor.php">Não tem conta? Crie agora!</a>
                    </p>
                </form>
            </div>
        </div>
</body>

</html>