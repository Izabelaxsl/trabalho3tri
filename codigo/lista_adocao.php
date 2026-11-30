<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idtutor = $_SESSION['idtutor'];

$sql = "SELECT animal.nome, adocao.data_adocao
        FROM adocao
        INNER JOIN animal
        ON adocao.animal_idanimal = animal.idanimal
        WHERE adocao.tutor_idtutor = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $idtutor);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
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
        <div class="card p-4 mx-auto" style="max-widht: 600px;">
            <h2 class="text-center text-primay mb-4">Minhas adoções</h2>
            <?php
            if (mysqli_num_rows($resultado) > 0) {

                while ($adocao = mysqli_fetch_array($resultado)) {
            ?>
                    <div class="list-group mb-3">
                        <div class="list-group-item">
                            <h5 class="text-success">
                                <?php echo $adocao['nome']; ?>
                            </h5>

                            <p class="mb-0">
                                Data da adoção:
                                <?php echo $adocao['data_adocao']; ?>
                            </p>
                        </div>
                    </div>
                <?php
                }
            } else {
                ?>
                <div class="alert alert-info text-center">
                    Voceê ainda não tem adoções.
                </div>
            <?php
            }
            ?>
            <a href="home.php" class="btn btn-primary w-100 mt-3">
                voltar
            </a>
        </div>
    </div>
</body>

</html>
?>