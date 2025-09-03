<?php


$dsn = 'mysql:dbname=db_usuario;host=127.0.0.1:3307';
$usuario = 'root';
$senha = '';

$conn = new PDO($dsn, $usuario, $senha);

$id = $_POST['input_id'];
$formNome = $_POST['input_nome'];
$formTelefone = $_POST['input_telefone'];
$formUsuario = $_POST['input_usuario'];
$formSenha = $_POST['input_senha'];
$formConfirmarSenha = $_POST['input_confirmarSenha'];

$scriptAtualizacao = "UPDATE tb_cadastro SET 
nome = :nome, 
telefone = :telefone, 
usuario = :usuario, 
senha = :senha 
WHERE id = $id";

if ($formConfirmarSenha != $formSenha) {
    header("location:./index.php?erro=sim&formAtualizacao=sim&id=$id");
} else {
    $scriptPreparacao = $conn->prepare($scriptAtualizacao);

    $scriptPreparacao->execute([
        ':nome' => $formNome,
        ':telefone' => $formTelefone,
        ':usuario' => $formUsuario,
        ':senha' => $formSenha

    ]);

    header('location:./consulta.php');
}
