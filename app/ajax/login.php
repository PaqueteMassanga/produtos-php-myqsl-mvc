<?php
require_once "../app/Controllers/UsuarioController.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? "";
    $senha = $_POST["senha"] ?? "";

    $controller = new UsuarioController();
    $resultado = $controller->login($email, $senha);

    header("Content-Type: application/json");
    echo json_encode($resultado);
}
?>
