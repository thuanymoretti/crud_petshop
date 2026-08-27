<?php

include "../infra/conexao.php";
$clientes = mysqli_query($conexao,"SELECT * FROM clientes ORDER BY nome");

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Animal</title>
    <link rel="stylesheet" href="../style/style.css">
</head>

<body>

<header>
    <h1>Cadastrar Animal</h1>
</header>

<main>

    <form action="cadastrar.php" method="POST">
        <input type="hidden" name="tipo" value="animal">

        <label>Nome do animal:</label>
        <input type="text" name="nome_animal" required>
        <br>

        <label>Espécie:</label>
        <input type="text" name="especie" required>
        <br>

        <label>Raça:</label>
        <input type="text" name="raca" required>
        <br>

        <label>Idade:</label>
        <input type="number" name="idade" min="0" required>
        <br>

        <label>Responsável:</label>
        <select name="usuario_id" required>
            <option value=""> Selecione um cliente </option>

            <?php 
            $clientes = $conn->query("SELECT id, nome FROM clientes ORDER BY nome");
            while ($cliente = $clientes->fetch_assoc() ){
            ?>
              <option value=" <?php echo $cliente['id'] ?>"><?php echo $cliente['nome'] ?></option>
            <?php
            };
            ?>

        </select>

        <br>

        <button type="submit">
            Cadastrar animal
        </button>

    </form>
    <br>

    <a href="../index.php">
        <button type="button">
            Voltar para o início
        </button>
    </a>

</main>
</body>
</html>