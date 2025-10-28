<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "cadastro_produtos";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Erro ao conectar ao banco."]));
}

$conn->set_charset("utf8mb4");
?>
