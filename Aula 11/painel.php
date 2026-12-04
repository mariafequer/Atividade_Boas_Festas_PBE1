<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$nomeUsuario = htmlspecialchars($_SESSION["nome"] ?? "Usuário", ENT_QUOTES, "UTF-8");

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <main class="container">

        <h1>Bem-vindo, <?= $nomeUsuario ?>!</h1>

        <p>Você está logado no sistema.</p>

        <p>Desejamos a você e sua família boas festas, com muito amor, paz e alegria!</p>

        <div class="natal">
            <h2>🎄 Feliz Natal! ✨</h2>
            <p>Que a magia do Natal ilumine seu caminho e traga momentos especiais!</p>
            <h3>🎁 Boas Festas! ⭐</h3>
        </div>

        <form action="logout.php" method="post">
            <button type="submit">Sair</button>
        </form>

    </main>

</body>
</html>