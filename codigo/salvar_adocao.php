<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idtutor = $_SESSION['idtutor'];
$idanimal = $_POST['animais'];

$sql = "SELECT idadocao FROM adocao WHERE animal_idanimal = ?";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $idanimal);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

if (mysqli_num_rows($resultado) > 0) {
    exit("Esse animal já foi adotado.");
}

$sql = "INSERT INTO adocao (tutor_idtutor, animal_idanimal, data_adocao)
        VALUES (?, ?, NOW())";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "ii", $idtutor, $idanimal);
mysqli_stmt_execute($comando);

header("Location: form_adocao.php");

?>
