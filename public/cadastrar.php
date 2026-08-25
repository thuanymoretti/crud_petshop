<?php

include "../infra/conexao.php";

if (isset($POST['email'])) {

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone']; 
$endereco = $_POST['endereco'];

if (empty($nome) || empty($email) || empty($telefone) || empty($endereco)) {
    echo "Todos os campos são obrigatórios.";

}

$sql = "INSERT INTO usuarios (nome, email, telefone, endereco) VALUES (?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("ssss", $nome, $email, $telefone, $endereco);     
$stmt->execute();
}


if (isset($_POST["nome"])) {

    $nome = $_POST["nome"];
    $especie = $_POST["especie"];
    $raca = $_POST["raca"];
    $idade = $_POST["idade"];
    $usuario_id = $_POST["usuario_id"];

    if (
        empty($nome) ||
        empty($especie) ||
        empty($raca) ||
        empty($idade) ||
        empty($usuario_id)
    ) {
        die("Preencha todos os campos.");
    }

    $sql = "INSERT INTO pratos
            (nome, especie, raca, idade, usuario_id)
            VALUES (?, ?, ?, ?, ?)";
        empty($preco) ||
        empty($categoria) ||
        empty($usuario_id)
     {
        die("Preencha todos os campos.");
    }

    $sql = "INSERT INTO pratos
            (nome, descricao, preco, categoria, usuario_id)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param(
        "ssdsi",
        $nome,
        $descricao,
        $preco,
        $categoria,
        $usuario_id
    );

    $stmt->execute();

    header("Location: cadastrar_pratos.php?sucesso=1");
    exit();
}

?>