<?php

$id = $_GET['idDelete'];
$dsn = "mysql:dbname=db_gerenciador_salas;host=localhost";
$usuario = 'root';
$senha = '';

$conn = new PDO($dsn, $usuario, $senha);

$scriptDelete = "DELETE FROM tb_salas WHERE id = :id";

$scriptPreparo = $conn->prepare($scriptDelete);

$scriptPreparo->execute([':id' => $id]);

header ('location:./index.php');
