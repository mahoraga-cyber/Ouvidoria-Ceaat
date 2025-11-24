<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ouvidoria - Formulário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>📢 Envie sua Denúncia</h1>
    <form action="processa.php" method="POST">
        <label for="nome">Seu Nome (opcional):</label><br>
        <input type="text" id="nome" name="nome" placeholder="Digite seu nome ou deixe em branco"><br><br>

        <label for="mensagem">Mensagem:</label><br>
        <textarea id="mensagem" name="mensagem" rows="5" cols="40" required></textarea><br><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>

