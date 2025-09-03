<?php

include './template/header.php';

$dsn = 'mysql:dbname=db_usuario;host=127.0.0.1:3307';
$usuario = 'root';
$senha = '';

$conexaoBanco = new PDO($dsn, $usuario, $senha);

$scriptConsulta = 'SELECT * FROM tb_cadastro';

$resultadoConsulta = $conexaoBanco->query($scriptConsulta)->fetchAll();

?>

    <section class="fundo_tabela">
        <br>
        <table class="table table-striped table-hover tabela">
            <thead>
                <tr>
                    <th scope="col campo_titulo">id</th>
                    <th scope="col campo_titulo">nome</th>
                    <th scope="col campo_titulo">usuario</th>
                    <th scope="col campo_titulo">telefone</th>
                    <th scope="col campo_titulo">Abrir</th>
                    <th scope="col campo_titulo">Deletar</th>
                    <th scope="col campo_titulo">Editar</th>

                </tr>
            </thead>
            <tbody class="corpo_tabela">
                <!-- o foreach é um laço de repetição para percorrer arrays -->
                <!-- a $linha é utilizada para criar uma quantidade para q o foreach não seja infinito  -->
                <?php foreach ($resultadoConsulta as $linha) { ?>
                    <tr>
                        <th scope="row"><?= "{$linha['id']}" ?></th>
                        <td><?= $linha['nome'] ?></td>
                        <td> <?= $linha['telefone'] ?></td>
                        <td> <?= $linha['usuario'] ?></td>
                        <td><a href="./dados.php?idConsulta=<?= $linha['id'] ?>" type="button" class="btn btn-outline-success">Abrir</a></td>
                        <td><a href="./index.php?id=<?= $linha['id'] ?>" type="button" class="btn btn-outline-warning">Editar</a></td>
                        <td><a href="./form-delete.php?idDelete=<?= $linha['id'] ?>" type="button" class="btn btn-outline-danger">Deletar</a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>

    <?php 
    
    include './template/footer.php'

    ?>