<?php
require_once __DIR__ . '/../models/Usuario.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $user = new User($conn);
    $response = $user->login($email, $senha);

    if ($response['status'] === 'success') {
        $_SESSION['user_id'] = $response['user_id'];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>
