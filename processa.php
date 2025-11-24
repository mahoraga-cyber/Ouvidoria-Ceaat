<?php
include("config.php");

// Pegando os dados do formulário
$nome = $_POST['nome'];
$mensagem = $_POST['mensagem'];
$data_envio = date("d-m-Y H:i:s");

// Inserindo no banco
$sql = "INSERT INTO denuncias (nome, mensagem, data_envio) 
        VALUES ('$nome', '$mensagem', '$data_envio')";

if ($conn->query($sql) === TRUE) {
    echo "Denúncia enviada com sucesso! <a href='listar.php'>Ver denúncias</a>";
} else {
    echo "Erro: " . $conn->error;
}
?>
