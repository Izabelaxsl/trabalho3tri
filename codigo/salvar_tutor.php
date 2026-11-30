<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$endereco = $_POST['endereco'];

$senha_nova = password_hash($senha, PASSWORD_DEFAULT);

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "imagem_tutor/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);

$sql = "INSERT INTO tutor (nome, cpf, telefone, email, senha, endereco, foto)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $comando,
    "sssssss",
    $nome,
    $cpf,
    $telefone,
    $email,
    $senha_nova,
    $endereco,
    $novo_nome
);

mysqli_stmt_execute($comando);

header("Location: index.php");
