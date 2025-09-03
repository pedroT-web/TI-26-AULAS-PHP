
<?php

include './template/header.php';

?>

    <div class="container container_impressao">
        <h2 class="titulo_2">Impressao</h2>
        <form class="espaco_imprecao">
            <?php
            $dsn = 'mysql:dbname=db_usuario;host=127.0.0.1:3307';
            $usuario = 'root';
            $senha = '';

            $id = $_GET['idConsulta'];

            $conexaoBanco_dados = new PDO($dsn, $usuario, $senha);
            $scriptConsulta_2 = "SELECT * FROM tb_cadastro WHERE id = $id";
            $resultadoConsulta_2 = $conexaoBanco_dados->query($scriptConsulta_2)->fetch();
            

            ?>
            <label><strong>Id: </strong> <?= "{$resultadoConsulta_2['id']}" ?></label>
            <label for="" class="label1 labels"><strong>Nome:</strong>     <?= $resultadoConsulta_2['nome'] ?></label>
            <label for="" class="label2 labels"><strong>Usuario:</strong>     <?= $resultadoConsulta_2['telefone'] ?></label>
            <label for="" class="label3 labels"><strong>Telefone:</strong>     <?= $resultadoConsulta_2['usuario'] ?></label>

        </form>
    </div>

    <?php 

    include './template/footer.php';

    ?>
