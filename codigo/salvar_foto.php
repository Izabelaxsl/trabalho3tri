<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idtutor = $_SESSION['idtutor'];

$nome_arquivo = $_FILES['foto']['name'];
$temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);
$novo_nome = uniqid() . "." . $extensao;

move_uploaded_file($temporario, "imagem_tutor/" . $novo_nome);

$sql = "UPDATE tutor SET foto = ? WHERE idtutor = ?";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "si", $novo_nome, $idtutor);
mysqli_stmt_execute($comando);

header("Location: perfil.php");
exit;
?>