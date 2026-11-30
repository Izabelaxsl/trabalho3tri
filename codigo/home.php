<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card p-4 mx-auto text-center" style="max-widht: 500px;">
            <h1 class="text-primary mb-3">BEM VINDO!</h1>
            <p>O que deseja fazer?</p>
            <a href="form_adocao.php" class="btn btn-primary mb-3">Adotar um animal</a>
            <a href="lista_adocao.php" class="btn btn-success mb-3">Ver minhas adoções</a>
            <a href="perfil.php" class="btn btn-info text-white mb-3">Meu perfil</a>
            <a href="deslogar.php" class="btn btn-danger">Sair...</a>
        </div>
    </div>
</body>

</html>