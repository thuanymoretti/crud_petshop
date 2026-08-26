<?php

include "../infra/conexao.php";

// Usuários para colocar no filtro
$usuarios = mysqli_query(
    $conexao,
    "SELECT * FROM clientes ORDER BY nome_usuario"
);

// Verifica se algum usuário foi selecionado
$usuario_id = $_GET["usuario_id"] ?? "";

// Se escolheu um usuário, mostra somente os animais dele
if ($usuario_id != "") {

    $sql = "SELECT animais.*, clientes.nome_usuario AS usuario_nome
            FROM animais
            INNER JOIN clientes
            ON animais.usuario_id = clientes.id
            WHERE animais.usuario_id = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();

    $animais = $stmt->get_result();

} else {

    // Se nenhum usuário foi escolhido, mostra todos os animais
    $sql = "SELECT animais.*, clientes.nome_usuario AS usuario_nome
            FROM animais
            INNER JOIN clientes
            ON animais.usuario_id = clientes.id";

    $animais = mysqli_query($conexao, $sql);
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerenciar Animais</title>

    <link rel="stylesheet" href="../style/style.css">

</head>

<body>

<header>

    <h1>Gerenciar Animais</h1>

</header>

<main>

    <h2>Animais por usuário</h2>

    <!-- FILTRO -->

    <form method="GET">

        <label for="usuario_id">
            Escolha um usuário:
        </label>

        <select name="usuario_id" id="usuario_id">

            <option value="">
                Todos os usuários
            </option>

            <?php while ($usuario = mysqli_fetch_assoc($usuarios)): ?>

                <option
                    value="<?= $usuario["id"] ?>"
                    <?= ($usuario_id == $usuario["id"]) ? "selected" : "" ?>>

                    <?= htmlspecialchars($usuario["nome_usuario"]) ?>

                </option>

            <?php endwhile; ?>

        </select>

        <button type="submit">
            Filtrar
        </button>

    </form>

    <br>

    <!-- TABELA -->

    <table border="1">

        <thead>

            <tr>

                <th>ID</th>
                <th>Usuário</th>
                <th>Nome do Animal</th>
                <th>Espécie</th>
                <th>Raça</th>
                <th>Idade</th>
                <th>Ações</th>

            </tr>

        </thead>

        <tbody>

            <?php while ($animal = mysqli_fetch_assoc($animais)): ?>

                <tr>

                    <td>
                        <?= $animal["id"] ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($animal["usuario_nome"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($animal["nome_animal"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($animal["especie"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($animal["raca"]) ?>
                    </td>

                    <td>
                        <?= $animal["idade"] ?>
                    </td>

                    <td>

                        <a href="editar.php?id=<?= $animal["id"] ?>">
                            Editar
                        </a>

                        |

                        <a href="excluir.php?id=<?= $animal["id"] ?>">
                            Excluir
                        </a>

                    </td>

                </tr>

            <?php endwhile; ?>

        </tbody>

    </table>

    <br>

    <a href="../index.php">

        <button type="button">
            Voltar para o início
        </button>

    </a>

</main>

</body>

</html>