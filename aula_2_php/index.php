<?php

include './template/header.php';

// isset -> verifica se existe a variável, ele valida se a variável existe
// empty -> valida se a variável é vazia
if (isset($_GET['erro']) && $_GET['erro'] == 'sim') {
    echo '<div class="alert alert-danger text-center" role="alert">
        O Confirmar senha que voce digitou não conferiu com a senha!
        </div> ';
}else if (isset($_GET['erro']) && $_GET['erro'] == 'sim' && $_GET['formAtualizacao'] == 'sim') {
    echo '<div class="alert alert-danger text-center" role="alert">
        O Confirmar senha que voce digitou não conferiu com a senha!
        </div> ';
}

$nome = '';
$telelfone = '';
$usuario = '';
$tituloFormulario = 'Cadastrar Usuario';
$actionFormulario = './form-cadastro.php';


if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    $dsn = 'mysql:dbname=db_usuario;host=127.0.0.1:3307';
    $usuario = 'root';
    $senha = '';

    $conn = new PDO($dsn, $usuario, $senha);

    $scriptSelect = "SELECT * FROM tb_cadastro WHERE id = $id";

    $dadosSelect = $conn->query($scriptSelect)->fetch();

    $nome = $dadosSelect['nome'];
    $telefone = $dadosSelect['telefone'];
    $usuario = $dadosSelect['usuario'];
    $tituloFormulario = 'Atualizar Usuario';
    $actionFormulario = './form-atualizar.php   ';
}

?>
<section class="fundo">

    <div class="container container_forms">
            <h1 class="titulo"><?= $tituloFormulario ?></h1>
            <form class="espaco_formulario" action="<?= $actionFormulario ?>" method="POST">

                <input type="hidden" name="input_id" value="<?= $id ?>">

                <label>Nome</label>
                <input value="<?= $nome ?>" required name="input_nome" id="input_nome" placeholder="">

                <label>Telefone</label>
                <input value="<?= $telefone ?>" required name="input_telefone" id="input_telefone" type="number" placeholder="(XX) XXXXX - XXXX">

                <label>Usuario</label>
                <input value="<?= $usuario ?>" required name="input_usuario" id="input_usuario" placeholder="">

                <label>Senha</label>
                <input required name="input_senha" id="input_senha" type="password" placeholder="">

                <label>Confirmar Senha</label>
                <input required name="input_confirmarSenha" id="input_confirmarSenha" type="password" placeholder="">

                <div class="container_botao">
                    <button type="submit" class="botao_enviar">Enviar</button>
                </div>

            </form>
    </div>
</section>
<?php

include './template/footer.php';

?>