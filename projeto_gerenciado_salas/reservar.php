<?php

include './template/header_2.php';


$dsn = 'mysql:dbname=db_gerenciador_salas;host:localhost';
$usuario = 'root';
$senha = '';

$conn = new PDO($dsn, $usuario, $senha);

$script = "SELECT * FROM tb_professores";

$resultadoScript = $conn->query($script)->fetchAll();

$script2 = "SELECT * FROM tb_salas";

$resultadoScriptSalas = $conn->query($script2)->fetchAll();
?>

<form class="container_formulario" action="./form-reservar.php" method="POST">
    <h1>Reservar Sala</h1>

    <div class="container_input">
        <label>Nome da Sala</label>
        <select class="input_sala listas" name="input_sala" id="nome" required>
            <option name="lista_sala" value="">Escolha a Sala</option>
            <?php foreach ($resultadoScriptSalas as $linhas) { ?>
                <option value="<?= $linhas['nome'] ?>"><?= $linhas['nome'] ?></option>
            <?php } ?>
        </select>

        <input type="hidden" name="id" value="<?= $linhas['id']?>">
    </div>
    <div class="container_input">
        <label>Professor e Turma</label>
        <select class="input_professor listas" name="input_professor" id="nome" required>
            <option name="lista_professor" value="">Escolha o Professor</option>
            <?php foreach ($resultadoScript as $linhas_professores) { ?>
                <option value="<?= $linhas_professores['nome'] ?>"><?= $linhas_professores['nome'] ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="container_input">
        <label>Data</label>
        <input class="campo_data" type="date" id="nome" name="input_data" placeholder="" required><br><br><br>
    </div>

    <div class="botao_concluir_reserva">
        <button type="submit" class="btn btn-outline-primary botao_concluir">Concluir Reserva</button>
    </div>
</form>


