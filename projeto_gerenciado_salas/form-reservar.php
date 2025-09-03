<?php

echo '<h1>Ola<?h1>';
$id = $_POST['id'];
$formNome = $_POST['input_professor'];
$formSala = $_POST['input_sala'];
$formData = $_POST['input_data'];

$objeto_data = new DateTime($formData);

$transformar_data = $objeto_data->format('Y-m-d');

$dsn = 'mysql:dbname=db_gerenciador_salas;host=localhost';
$usuario = 'root';
$senha = '';

$conn = new PDO($dsn, $usuario, $senha);

$script = "UPDATE tb_salas SET
nome = :nome_reserva,
estado = :estado_reserva,
data = :data_reserva
where id = $id";

$scriptPreparar = $conn->prepare($script);

$scriptPreparar->execute([
 ':nome_reserva' => $formSala,
 ':estado_reserva' => $formNome,
 ':data_reserva' => $transformar_data
]);

header('location:index.php');

?>