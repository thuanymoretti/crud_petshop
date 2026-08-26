<?php

include "../infra/conexao.php";

$id = $_POST["id"];
$nome_usuario = $_POST["nome_usuario"];
$email = $_POST["email"];
$telefone = $_POST["telefone"];
$endereco = $_POST["endereco"];
$nome_animal = $_POST["nome_animal"];
$especie = $_POST["especie"];
$raca = $_POST["raca"];
$idade = $_POST["idade"];
$usuario_id = $_POST["usuario_id"];

$sql = "UPDATE animais SET nome_animal='$nome_animal', especie='$especie', raca='$raca', idade='$idade', usuario_id='$usuario_id' WHERE id = '$id'";

mysqli_query($conexao, $sql);
header("Location: ../index.php");