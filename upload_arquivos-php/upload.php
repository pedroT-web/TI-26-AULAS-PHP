<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "db_animais";

$conn = new mysqli($servidor, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão do Banco" . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_FILES["foto_animal"]) && $_FILES["foto_animal"]["error"] == 0) {
        $nome_animal = $conn->real_escape_string($_POST['nome_animal']);
        $arquivo_tmp  = $_FILES['foto_animal']['tmp_name'];
        $nome_original = $_FILES['foto_animal']['name'];

        $extensao = pathinfo($nome_original, PATHINFO_EXTENSION);

        $novo_nome = uniqid() . "." . $extensao;

        $caminho_upload = "./uploads/" . $novo_nome;

        if (move_uploaded_file($arquivo_tmp, $caminho_upload)) {
            $sql = "INSERT INTO fotos (nome, nome_arquivo, localizacao) VALUES ('$nome_animal', '$novo_nome', '$caminho_upload')";

            if ($conn->query($sql) == TRUE) {
                echo "<h1> Foto cadastrada com sucesso</h1>";
                echo "<p> Nome do Animal: {$nome_animal}</p>";
                echo "<p> Nome do arquivo: {$novo_nome}</p>";
                echo "<a href='index.php'>Cadastrar outra foto</a>";
            } else {
                echo "Erro ao salvar a foto";
            }
        } else {
            echo "Nenhum arquivo enviado";
        }
    }
}

$conn->close();
?>