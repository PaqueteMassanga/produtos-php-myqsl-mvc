<?php

$host = "localhost";     
$usuario = "root";        
$senha = "";              
$banco = "cadastro_produtos"; 


$conn = new mysqli($host, $usuario, $senha, $banco);


if ($conn->connect_error) {
    die("❌ Erro ao conectar ao banco de dados: " . $conn->connect_error);
}


$conn->set_charset("utf8mb4");


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


?>
