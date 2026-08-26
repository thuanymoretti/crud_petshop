<?php

include "../infra/conexao.php";

$tipo = $_POST["tipo"] ?? "";


/*CADASTRO DE USUÁRIO*/

if ($tipo === "usuario") {

    $nome_usuario = $_POST["nome_usuario"] ?? "";
    $email = $_POST["email"] ?? "";
    $telefone = $_POST["telefone"] ?? "";
    $endereco = $_POST["endereco"] ?? "";

    if (
        empty($nome_usuario) ||
        empty($email) ||
        empty($telefone) ||
        empty($endereco)
    ) {
        die("Todos os campos são obrigatórios.");
    }

    $sql = "INSERT INTO clientes (nome_usuario, email, telefone, endereco) VALUES (?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssss", $nome_usuario, $email, $telefone, $endereco);
    $stmt->execute();

    header("Location: crud_usuario.php?sucesso=1");
    exit();
}


/* CADASTRO DE ANIMAL*/

if (isset($_POST["nome_animal"])) {

    $nome = $_POST["nome_animal"] ?? "";
    $especie = $_POST["especie"] ?? "";
    $raca = $_POST["raca"] ?? "";
    $idade = $_POST["idade"] ?? "";
    $usuario_id = $_POST["usuario_id"] ?? "";

    if (empty($nome_animal) || empty($especie) || empty($raca) || empty($idade) || empty($usuario_id)) {
        die("Preencha todos os campos.");
    }

    $sql = "INSERT INTO animais (nome_animal, especie, raca, idade, usuario_id) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param( "sssii", $nome, $especie, $raca, $idade, $usuario_id);
    $stmt->execute();

    header("Location: crud_animais.php?sucesso=1");
    exit();
}

?>