<?php

$formNome = $_GET['input_nome_sala'];
$formEstado = 'VAZIA';

$dsn = 'mysql:dbname=db_gerenciador_salas;host=localhost';
$usuario = 'root';
$senha = '';

$conn = new PDO($dsn, $usuario, $senha);

$script = "INSERT INTO tb_salas(
nome, estado) 
VALUES (
:nome_sala,
:estado_sala
)";

$scriptPreparar = $conn->prepare($script);

$scriptPreparar->execute([
 ':nome_sala' => $formNome,
 ':estado_sala' => $formEstado
]);

header ('location:./index.php');