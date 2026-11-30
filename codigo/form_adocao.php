<?php
require_once "conexao.php";
require_once "verificar_sessao.php";
$pesquisa = "";

if (isset($_GET['pesquisa'])) {
    $pesquisa = $_GET['pesquisa'];
}

$pesquisa = "%" . $pesquisa . "%";

$sql = "SELECT * FROM animal WHERE (nome LIKE ? OR especie LIKE ? OR raca LIKE ? OR idade LIKE ? OR sexo LIKE ? OR porte LIKE ? )  
        AND NOT EXISTS (
            SELECT * FROM adocao
            WHERE adocao.animal_idanimal = animal.idanimal
        )";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "ssssss", $pesquisa, $pesquisa, $pesquisa, $pesquisa, $pesquisa, $pesquisa);
mysqli_stmt_execute($comando);
$animais = mysqli_stmt_get_result($comando);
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
        <div class="card p-4 mx-auto" style="max-widht: 650px;">
            <h2 class="text-center text-primary mb-4">
                Adote um Animal
            </h2>

            <form action="form_adocao.php" method="get">
                <label class="form-label">Pesquisar Animais:</label>
                <div class="input-group mb-4">

                    <input type="text" name="pesquisa" class="form-control" placeholder="digite o nome ou espécie">

                    <input type="submit" value="pesquisar" class="btn btn-primary">
                </div>
            </form>

            <form action="salvar_adocao.php" method="post">
                <label class="form-label">Animais Disponiveis:</label>
                <Select name="animais" class="form-select mb-4" required>
                    <?php

                    if (mysqli_num_rows($animais) > 0) {


                        while ($animal = mysqli_fetch_array($animais)) {
                            $animal_id = $animal['idanimal'];
                            $nome_id = $animal['nome'];
                            $especie_id = $animal['especie'];
                            $raca_id = $animal['raca'];
                            $idade_id = $animal['idade'];
                            $sexo_id = $animal['sexo'];
                            $porte_id = $animal['porte'];

                            echo "<option value='$animal_id'>";
                            echo "$nome_id - $especie_id - $raca_id - $idade_id - $sexo_id $porte_id";
                            echo "</option>";
                        }
                    } else {
                        echo "<p> Nenhum animal disponível </p> ";
                    }
                    ?>
                </select>

                <input type="submit" value="Registrar adoção" class="btn btn-success w-100">
                <a href="home.php" class="btn btn secondary w-100 mt-2">
                    Voltar
                </a>
            </form>
        </div>
    </div>
</body>
