<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="./css/style.css">
</head>

<body>

    <header>
        <div class="titulo_header">
            <h4>Gerenciador de Salas</h4>
        </div>
        <div class="botao_header">
            <a href="./reservar.php" type="button" class="btn btn-outline-primary botao_reservar">Reservar Sala</a>
            <a href="./reservar.php" type="button" class="btn btn-outline-primary botao_reservar" data-bs-toggle="modal" data-bs-target="#ModalProfessor">Novo Professor</a>
            <button type="button" class="btn btn-outline-primary botao_inserir_sala" data-bs-toggle="modal" data-bs-target="#exampleModal">Inserir Sala</button>
        </div>
    </header>