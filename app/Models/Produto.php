<?php
class Produto {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function listar() {
        $sql = "SELECT * FROM produtos ORDER BY id DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function buscar($id) {
        $stmt = $this->conn->prepare("SELECT * FROM produtos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function criar($usuario_id, $nome, $preco, $descricao, $imagem_url) {
        $stmt = $this->conn->prepare("INSERT INTO produtos (usuario_id, nome, preco, descricao, imagem_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isdss", $usuario_id, $nome, $preco, $descricao, $imagem_url);
        return $stmt->execute();
    }

    public function atualizar($id, $nome, $preco, $descricao, $imagem_url = null) {
        if ($imagem_url) {
            $stmt = $this->conn->prepare("UPDATE produtos SET nome=?, preco=?, descricao=?, imagem_url=? WHERE id=?");
            $stmt->bind_param("sdssi", $nome, $preco, $descricao, $imagem_url, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE produtos SET nome=?, preco=?, descricao=? WHERE id=?");
            $stmt->bind_param("sdsi", $nome, $preco, $descricao, $id);
        }
        return $stmt->execute();
    }

    public function deletar($id) {
        $stmt = $this->conn->prepare("DELETE FROM produtos WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
