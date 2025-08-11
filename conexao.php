<?php
$host = '127.0.0.1'; // ou IP do servidor
$usuario = 'root';   // seu usuário MySQL
$senha = 'root';         // sua senha
$banco = 'bdprojeto'; // troque pelo nome do seu banco

$conn = new mysqli($host, $usuario, $senha, $banco);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

?>