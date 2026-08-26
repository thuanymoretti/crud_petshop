<?php
include "../infra/conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CRUD Usuários</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <header>
        <h1>CRUD Usuários</h1>
    </header>

    <main>

        <h2>Cadastre um novo usuário</h2>

       <form action="cadastrar.php" method="POST">

    <input type="hidden" name="tipo" value="usuario">

    <label for="nome_usuario">Nome:</label>
    <input type="text" name="nome_usuario" id="nome_usuario" required>
    <br>

    <label for="email">Email:</label>
    <input type="email" name="email" id="email" required>
    <br>

    <label for="telefone">Telefone:</label>
    <input type="text" name="telefone" id="telefone" required>
    <br>

    <label for="endereco">Endereço:</label>
    <input type="text" name="endereco" id="endereco" required>
    <br>

    <button type="submit">Cadastrar</button>
    <br>

</form>

        

        <a href="../index.php">
            <button type="button">Voltar para o menu principal</button>
        </a>

    </main>

</body>
</html>