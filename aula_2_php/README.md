# aula_2
php_cadastro_clientes

// Conexão do Banco de Dados
===============
$dsn = 'mysql:dbname=db_usuario;host=127.0.0.1'; --> foi criada esta váriavel para acessar os parametros para acessar o servidor do banco desejado, os parametros foram:
mysql -> linguagem que estamos utilizando
: - divisor 
dbname=db_usuario -> nome do banco que deseja utilizar
host=127.0.0.1' -> servidor que estamos utilizando, ex: "localhost"

$usuario = 'root'; --> variavel criada para definição do usuario local

$senha = ''; --> senha do usuario

$conexaoBanco = new PDO($dsn, $usuario, $senha); --> variável para a conexão do banco, criação de um novo objeto, e dentro dos parentese os parametros que vou construir sobre ele

$scriptConsulta = 'SELECT * FROM tb_cadastro'; --> variavel que consulta o banco de dados

$resultadoConsulta = $conexaoBanco->query($scriptConsulta)->fetchAll(); -->  variavel que traz os registros de dentro do banco

fetchAll / fecth = é o que executa, e traz os registros do banco, a diferença do fetchAll e fecth é que o fecthAll traz os registros em formato de Matriz e o fetch traz em formato de um array

toda essa estrutura acima foi feita para a conexão do banco e para a consulta 
================


// Criação do foreach para trazer os dados na tabela
=================

<?php foreach($resultadoConsulta as $linha){?>
                    <tr>
                        <th scope="row"><?= "{$linha['id']}" ?></th>
                        <td><?= $linha['nome'] ?></td>
                        <td> <?= $linha['telefone']?></td>
                        <td> <?= $linha['usuario'] ?></td>
                        <td><button type="button" class="btn btn-outline-success">Abrir</button></td>
                        <td><button type="button" class="btn btn-outline-danger">Deletar</button></td>
                        <td><button type="button" class="btn btn-outline-warning">Editar</button></td>
                    </tr>
<?php } ?>


<!-- o foreach é um laço de repetição para percorrer arrays -->
<!-- a $linha é utilizada para criar uma quantidade para q o foreach não seja infinito  -->
=================
$id = $_GET['idConsulta']; -> criando uma váriavel para armazenar o id que a requisição GET nos trouxer para a página de dados


<td><a href="./dados.php?idConsulta=<?= $linha['id']?>" type="button" class="btn btn-outline-success"  >Abrir</a></td> -> foi criado este link para abrir os dados do registro selecionado la na tabela de consulta
<br>
./dados.php?idConsulta=<?= $linha['id'] ?> -> Aqui foi a referencia do link, para porder acessar apenas um usuário, utilizando o seu id.


./dados.php -> Aqui voce está dizendo "este é o arquivo que eu quero acessar"

? -> a interrogação é uma divisão, mostrando que o que está antes da interrogação é o arquivo que você quer acessar, e o que está depois é a requisição do GET 

idConsulta -> está foi uma variavel criada na requisição GET para armazenar o id selecionado

<?= $linha['id']?> -> está foi a variável do php que estava armazenando o id dos usuários

isset --> ele verifica se existe uma variável ou não, se ela foi declarada
empty --> ele verifica se a variável tem o valor Vazio
=================

Requisiçoes:

GET -->  Uma requisição, mais livre, aberta, utilizada para solicitar o serviço de um servidor

POST --> Uma requisição, mais privada, contendo a mesma função do GET

=================
$scriptPreparado = $conn->prepare($scriptDelete); --> O prepare recebe um script que ainda precisa ser moldado, ele meio que 'Pega' os dados e deixa separados, para no futuro juntalos

$scriptPreparado->execute([':id' => $id]); --> execute o que foi preparado anteriormente

$scriptPreparado->rowCount() --> Conta as linhas que foram afetadas

=================
header('location:consulta.php'); --> ele mexe no cabeçalho

=================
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

