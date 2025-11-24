<?php
include("config.php");

$result = $conn->query("SELECT * FROM denuncias ORDER BY data_envio DESC");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Denúncias</title>
</head>
<body>
    <h1>📋 Denúncias Recebidas</h1>
    <ul>
        <?php while($row = $result->fetch_assoc()) { ?>
            <li>
                <strong><?php echo $row['nome'] ?: 'Anônimo'; ?>:</strong>
                <?php echo $row['mensagem']; ?>
                <em>(<?php echo $row['data_envio']; ?>)</em>
            </li>
        <?php } ?>
    </ul>
</body>
</html>

