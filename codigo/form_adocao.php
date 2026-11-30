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
 mysqli_stmt_bind_param($comando,"ssssss",$pesquisa,$pesquisa,$pesquisa,$pesquisa,$pesquisa,$pesquisa);
 mysqli_stmt_execute($comando);
 $animais = mysqli_stmt_get_result($comando);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <h1>Escolher animal</h1>

   <form action="form_adocao.php" method="get">

    <p>Pesquisar animais </p>
     <input type="text" name="pesquisa">

     <input type="submit" value="pesquisar">
   </form>

    <br>

    <form action="salvar_adocao.php" method="post">

    <p>Animais disponíveis:</p>
        <select name="animais">
            <?php

           if (mysqli_num_rows($animais) > 0){
            
           
               while ($animal = mysqli_fetch_array($animais)){
                  $animal_id = $animal['idanimal'];
                  $nome_id = $animal['nome'];
                  $especie_id = $animal ['especie'];
                  $raca_id = $animal ['raca'];
                  $idade_id = $animal ['idade'];
                  $sexo_id = $animal ['sexo'];
                  $porte_id = $animal ['porte'];

                echo "<option value='$animal_id'>";
                echo "$nome_id - $especie_id - $raca_id - $idade_id - $sexo_id $porte_id";
                echo"</option>";
              }
             }else{
                echo "<p> Nenhum animal disponível </p> ";
             }
            ?>
        </select>
        
        <br><br>
        <input type="submit" value="registrar cadastro"><br><br>
        <a href="home.php">Voltar para página inicial</a>

    </form>
</body>
