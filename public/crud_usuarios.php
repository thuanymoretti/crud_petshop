<?php
include "../infra/conexao.php";
$clientes = mysqli_query($conexao, "SELECT * FROM clientes ORDER BY nome");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes - AUmigos</title>
    <link rel="stylesheet" href="../style/style.css">
</head>

<body>
<header>
    <h1>Clientes</h1>
</header>

<main>
    <h2>Cadastrar novo cliente</h2>
    <form action="cadastrar.php" method="POST">
        <input type="hidden" name="tipo" value="cliente">
        
        <label>Nome:</label>
        <input type="text" name="nome_usuario" required>

        <br>
        <label>Email:</label>
        <input type="email" name="email" required>

        <br>
        <label>Telefone:</label>
        <input type="text" name="telefone" required>

        <br>
        <label>Endereço:</label>
        <input type="text" name="endereco" required>

        <br>
        <button type="submit">Cadastrar</button>
    </form>

    <a href="../index.php">
        <button type="button">Voltar para o início</button>
    </a>

</main>
</body>
</html>