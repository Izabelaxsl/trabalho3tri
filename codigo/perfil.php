<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php
    $idtutor = $_SESSION['idtutor'];

    $sql = "SELECT * FROM tutor WHERE idtutor = ? ";
    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "i", $idtutor);
    mysqli_stmt_execute($comando);

    $resultado = mysqli_stmt_get_result($comando);
    $idtutor = mysqli_fetch_array($resultado);
    ?>
    <div class="container mt-5">

        <div class="card p-4 mx-auto text-center" style="max-widht: 450px;">

            <h2 class="text-primary mb-4">Meu Perfil</h2>

            <P> <?php echo $idtutor['nome']; ?></P>

            <img src="imagem_tutor/<?php echo $idtutor['foto']; ?>" width="150" height="150" class="rounded-circle mx-auto mb-3">

            <h4><?php echo $idtutor['nome']; ?></h4>

            <hr>

            <form action="salvar_foto.php" method="post" enctype="multipart/form-data">
                <p>Escolha uma nova foto:</p>
                <input type="file" name="foto" class="form-control mb-3" required>
                <input type="submit" value="Trocar foto" class="btn btn-primary w-100">
            </form>
            <a href="home.php" class="btn btn-secondary w-100 mt-3">
                Voltar
            </a>
        </div>
    </div>
</body>

</html>