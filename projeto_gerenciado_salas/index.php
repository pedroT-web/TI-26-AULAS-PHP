<?php

include "./template/header.php";

$dsn = 'mysql:dbname=db_gerenciador_salas;host=localhost';
$usuario = 'root';
$senha = '';

$conn = new PDO($dsn, $usuario, $senha);

$script = "SELECT * FROM tb_salas";

$resultadoScript = $conn->query($script)->fetchAll();



?>

<section class="pagina_1">
    <input type="hidden" name="input_id" value="<?= $id ?>">
    <div class="container_tabela">
        <table class="table table-striped table-hover tabela">
            <thead>
                <tr>
                    <th scope="col">Salas</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Data</th>
                    <th scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultadoScript as $linha) { ?>
                    <tr>
                        <th scope="row"><?= $linha['nome'] ?></th>
                        <td><?= $linha['estado'] ?></td>
                        <td><?= $linha['data'] ?></td>
                        <td>
                            <a href="./utilizar.php?id=<?= $linha['id'] ?>" type="button" class="btn btn-outline-success">Utilizar</a>
                            <a href="./inserir.php" type="button" class="btn btn-outline-danger">Cancelar</a>
                            <a href="./form-desativar.php?idDelete=<?= $linha['id'] ?>" type="button" class="btn btn-outline-warning">Desativar</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1>Inserir nova Sala</h1>
                </div>
                <div class="modal-body">
                    <form class="container_input_inserir" action="./form-inserir.php" method="GET">
                        <label>Nome da Sala</label>
                        <input required type="text" class="nome_sala" name="input_nome_sala" placeholder="ex: Sala 1">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <!-- modal Professor -->
    <div class="modal fade" id="ModalProfessor" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1>Inserir nova Sala</h1>
                </div>
                <div class="modal-body">
                    <form class="container_input_inserir" action="./form-inserir.php" method="GET">
                        <label>Nome do Professor</label>
                        <input required type="text" class="nome_sala" name="input_nome_sala" placeholder="ex: Paulo">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                            <button type="submit" class="btn btn-primary">Salvar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>