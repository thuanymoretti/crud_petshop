<?php

include "infra/conexao.php";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUmigos Pet Shop</title>
    <link rel="stylesheet" href="style/style.css">
</head>

<body>

<header>
    <h1>AUmigos Pet Shop</h1>

</header>

<main>

    <h2>Menu Principal</h2>

    <a href="public/crud_usuarios.php">
        Cadastrar Cliente
    </a>

    <br><br>

    <a href="public/crud_animais.php">
        Cadastrar Animal
    </a>

    <br><br>

    <a href="public/visualizar_cadastros.php">
        Visualizar Animais
    </a>

</main>

</body>

</html>