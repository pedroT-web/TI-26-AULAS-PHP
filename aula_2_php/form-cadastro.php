<?php
echo '<h1>Form-Cadastro.php</h1>';

var_dump($_POST);
// Ele entende como POST pois no forms da página index foi declarado que o method é POST
$dsn = 'mysql:dbname=db_usuario;host=127.0.0.1:3307';
$usuario = 'root';
$senha = '';

$conn = new PDO($dsn, $usuario, $senha);

$formNome        = $_POST['input_nome'];
$formTelefone    = $_POST['input_telefone'];
$formUsuario     = $_POST['input_usuario'];
$formSenha       = $_POST['input_senha'];
$formConfSenha   = $_POST['input_confirmarSenha'];


if ($formSenha != $formConfSenha) {

    header('location:index.php?erro=sim');

} else {
    $scriptCadastro = "INSERT INTO
    tb_cadastro (
        nome,
        telefone,
        usuario,
        senha
    )
VALUES (
        :nome,
        :telefone,
        :usuario,
        :senha
    )";

    $scriptPreparado = $conn->prepare($scriptCadastro);
    // O prepare recebe um script que ainda precisa ser moldado, ele meio que 'Pega' os dados e deixa separados, para no futuro juntalos

    $scriptPreparado->execute([
        ':nome' => $formNome,
        ':telefone' => $formTelefone,
        ':usuario' => $formUsuario,
        ':senha' => $formSenha
    ]);
    // Execute é uma função, que junta os dados para usalos;

    header('location:consulta.php');
}
