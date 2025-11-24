<?php
// Dados de conexão com o banco
$host = "localhost";  // Servidor do MySQL
$user = "root";       // Usuário padrão do XAMPP
$pass = "";           // Senha (normalmente fica vazia no XAMPP)
$db   = "ouvidoria_db"; // Nome do banco que você criou

// Criando a conexão
$conn = new mysqli($host, $user, $pass, $db);

// Verificando se deu certo
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
} else {
    // Descomente a linha abaixo se quiser ver mensagem de sucesso
    // echo "Conexão com o banco realizada com sucesso!";
}
?>
