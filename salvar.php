<?php
include("conexao.php");

$nome = $_POST['nome'];
$email = $_POST['email'];
$tipo_usuario = $_POST['tipo_usuario'];
$mensagem = $_POST['mensagem'];

$sql = "INSERT INTO reclamacoes (nome, email, tipo_usuario, mensagem)
        VALUES ('$nome', '$email', '$tipo_usuario', '$mensagem')";

if ($conn->query($sql) === TRUE) {
    header("Location: obrigado.html");
} else {
    echo "Erro: " . $conn->error;
}

$conn->close();
?>
