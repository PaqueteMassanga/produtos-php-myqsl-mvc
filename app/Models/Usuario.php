<?php
require_once __DIR__ . '/../../config/database.php';

class User {
    private $conn;

    public function __construct($conn) {
        if (!$conn) {
            die(json_encode(["status" => "error", "message" => "Falha na conexão com o banco."]));
        }
        $this->conn = $conn;

     
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login($email, $senha) {
        $stmt = $this->conn->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

       
            if (password_verify($senha, $user['senha'])) {
              
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['usuario_nome'] = $user['nome'];
                $_SESSION['usuario_email'] = $email;

                return [
                    "status" => "success",
                    "message" => "Login efetuado com sucesso!",
                    "user_id" => $user['id'],
                    "nome" => $user['nome']
                ];
            } else {
                return ["status" => "error", "message" => "Senha incorreta."];
            }
        }

        return ["status" => "error", "message" => "Usuário não encontrado."];
    }
}
?>
