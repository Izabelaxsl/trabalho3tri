<?php
session_start();
require_once "conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM tutor WHERE email = ?";
$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "s", $email);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
$quantidade = mysqli_num_rows($resultado);

if ($quantidade == 1) {
    $tutor = mysqli_fetch_array($resultado);
    $senha_banco = $tutor['senha'];

    if (password_verify($senha, $senha_banco)) {
        $_SESSION['idtutor'] = $tutor['idtutor'];
        $_SESSION['nome'] = $tutor['nome'];
        $_SESSION['cpf'] = $tutor['cpf'];
        $_SESSION['telefone'] = $tutor['telefone'];
        $_SESSION['email'] = $tutor['email'];
        $_SESSION['endereco'] = $tutor['endereco'];
        $_SESSION['foto'] = $tutor['foto'];

        header("Location: home.php");
        exit;
    } 
    else {
    header("Location: index.php");
    exit;
} 

}else {
    header("Location: index.php");
    exit;
} 
