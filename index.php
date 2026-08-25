<?php
include "infra/conexao.php";
$animais = mysqli_query($conexao, "SELECT * FROM animais");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>-Pet Shop-</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body> 
    <header>
        <h1>-Pet Shop-</h1>
</header>

<main>
    <h2> Cadastro de Animais</h2>

    <form action="public/cadastrar.php" method="post">
        <a href="public/crud_usuarios.php">Cadastrar Usuário:</a>
        <br>

    <form action="public/cadastrar.php" method="post">
        <a href="public/crud_animais.php">Cadastrar Animal:</a>
        <br>

    <form action="public/cadastrar.php" method="post">
        <a href="public/visualizar_cadastrados.php">Visualizar Animais Cadastrados:</a>
        <br>


    


