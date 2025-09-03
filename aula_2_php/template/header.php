<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container d-flex justify-content-between">
                <a class="navbar-brand text-black" href="#">
                    <img src="./img/PHP-logo.svg.png" alt="logo_php" width="70px">
                    Cadastro PHP
                </a>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link text-dark active" aria-current="page" href="./consulta.php">Tabela</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="./index.php">Formulário</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="./dados.php">Impressão</a>
                        </li>
                    </ul>
                </div>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav" aria-controls="navbarNav"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </nav>
    </header>

    <!-- O Header é o início da página, é o "Cabeçalho" -->
    <!-- A pasta de Template serve Para organizar os Templeates -->
    <!-- os templates são modelos já formatados, quando for utilizado em varias páginas, seria meio que uma "Função" -->