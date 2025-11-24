<?php
$servidor = "localhost";
$usuario = "root"; // padrão do XAMPP
$senha = "";       // padrão do XAMPP
$banco = "ouvidoria_db";

$conn = new mysqli($servidor, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
