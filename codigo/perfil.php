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

    <h1>Meu perfil</h1>

    <P> <?php echo $idtutor['nome']; ?></P>

    <img src="imagem_tutor/<?php echo $idtutor['foto']; ?>" width="150">

    <form action="salvar_foto.php" method="post" enctype="multipart/form-data">
        <p>Escolha uma nova foto:</p>
        <input type="file" name="foto" required>
        <input type="submit" value="Trocar foto">
    </form>
</body>

</html>