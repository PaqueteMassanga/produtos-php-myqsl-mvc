<?php
require_once __DIR__ . '/../models/Produto.php';

class ProdutoController {
    private $produto;

    public function __construct($conn) {
        $this->produto = new Produto($conn);
    }

    public function index() {
        return $this->produto->listar();
    }


    public function show($id) {
        return $this->produto->buscar($id);
    }

    public function store($usuario_id, $dados, $file) {
        $nome = $dados['nome'];
        $preco = $dados['preco'];
        $descricao = $dados['descricao'];
        $imagem_url = null;

        if (isset($file['name']) && $file['error'] == 0) {
            $dest = 'uploads/';
            if (!is_dir($dest)) mkdir($dest, 0755, true);
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/','_', basename($file['name']));
            move_uploaded_file($file['tmp_name'], $dest . $filename);
            $imagem_url = $dest . $filename;
        }

        return $this->produto->criar($usuario_id, $nome, $preco, $descricao, $imagem_url);
    }

    public function update($id, $dados, $file) {
        $nome = $dados['nome'];
        $preco = $dados['preco'];
        $descricao = $dados['descricao'];
        $imagem_url = null;

    
        if (isset($file['name']) && $file['error'] == 0) {
          
            $antigo = $this->produto->buscar($id);
            $dest = 'uploads/';
            if (!is_dir($dest)) mkdir($dest, 0755, true);
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/','_', basename($file['name']));
            $novoCaminho = $dest . $filename;
            if (move_uploaded_file($file['tmp_name'], $novoCaminho)) {
                $imagem_url = $novoCaminho;
         
                if (!empty($antigo['imagem_url']) && is_file(__DIR__ . '/../' . $antigo['imagem_url'])) {
                    @unlink(__DIR__ . '/../' . $antigo['imagem_url']);
                }
            }
        }

        return $this->produto->atualizar($id, $nome, $preco, $descricao, $imagem_url);
    }

    public function delete($id) {
    
        $produto = $this->produto->buscar($id);
        $ok = $this->produto->deletar($id);
        if ($ok && !empty($produto['imagem_url']) && is_file(__DIR__ . '/../' . $produto['imagem_url'])) {
            @unlink(__DIR__ . '/../' . $produto['imagem_url']);
        }
        return $ok;
    }
}
?>
