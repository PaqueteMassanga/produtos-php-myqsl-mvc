<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../controller/ProdutoController.php';


session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_nome = $_SESSION['usuario_nome'] ?? 'Usuário';
$controller = new ProdutoController($conn);
$usuario_id = 1; 


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    header('Content-Type: application/json');
    switch ($_POST['acao']) {
        case 'criar':
            $ok = $controller->store($usuario_id, $_POST, $_FILES['imagem']);
            echo json_encode(['success' => $ok]);
            break;
        case 'atualizar':
            $ok = $controller->update($_POST['id'], $_POST, $_FILES['imagem']);
            echo json_encode(['success' => $ok]);
            break;
        case 'deletar':
            $ok = $controller->delete($_POST['id']);
            echo json_encode(['success' => $ok]);
            break;
    }
    exit;
}

$produtos = $controller->index();
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Gestão de Produtos</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f2f2f2;
      color: #333;
    }
    nav {
      background-color: #fff;
      color: #000;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    nav a {
      color: #000 !important;
      font-weight: 500;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-3px);
    }
    .card-image img {
      height: 180px;
      object-fit: cover;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
    }
    .modal {
      border-radius: 10px;
    }
    .modal-footer {
      background: #f5f5f5;
    }
    .btn {
      border-radius: 6px;
      text-transform: none;
      font-weight: 500;
    }
    .btn-flat {
      font-weight: 600;
    }
  </style>
</head>
<body>

<nav>
  <div class="nav-wrapper container">
    <a href="#!" class="brand-logo"><i class="material-icons left">storefront</i>Produtos</a>
                <ul id="nav-mobile" class="right hide-on-med-and-down">
                <li><a href="produtos.php"><i class="material-icons left">home</i>Home</a></li>
               
                <li><a href="logout.php"><i class="material-icons left">logout</i>Sair</a></li>
            </ul>
  </div>
</nav>

<div class="container" style="margin-top: 2rem;">
  <div class="right-align" style="margin-bottom: 1rem;">
    <a class="btn waves-effect waves-light black modal-trigger" href="#modalAdicionar">
      <i class="material-icons left">add_circle</i> Novo Produto
    </a>
  </div>

  <div class="row" id="cardsProdutos">
    <?php foreach ($produtos as $p): ?>
      <div class="col s12 m6 l4">
        <div class="card">
          <div class="card-image">
            <img src="<?= htmlspecialchars($p['imagem_url'] ?: 'https://via.placeholder.com/400x200?text=Sem+Imagem') ?>">
          </div>
          <div class="card-content">
            <span class="card-title" style="font-size: 1.2rem; font-weight:600;"><?= htmlspecialchars($p['nome']) ?></span>
            <p><strong>Preço:</strong> R$ <?= number_format($p['preco'], 2, ',', '.') ?></p>
            <p><?= htmlspecialchars($p['descricao'] ?: 'Sem descrição') ?></p>
          </div>
          <div class="card-action center-align">
            <a href="#!" class="btn-small grey modal-trigger btnEditar"
               data-target="modalEditar"
               data-id="<?= $p['id'] ?>"
               data-nome="<?= htmlspecialchars($p['nome']) ?>"
               data-preco="<?= htmlspecialchars($p['preco']) ?>"
               data-descricao="<?= htmlspecialchars($p['descricao']) ?>"
               data-imagem="<?= htmlspecialchars($p['imagem_url']) ?>">
              <i class="material-icons left">edit</i>Editar
            </a>
            <a href="#!" class="btn-small red lighten-1 modal-trigger btnExcluir"
               data-id="<?= $p['id'] ?>">
              <i class="material-icons left">delete</i>Excluir
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($produtos)): ?>
      <p class="center-align grey-text">Nenhum produto cadastrado.</p>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Adicionar -->
<div id="modalAdicionar" class="modal">
  <div class="modal-content">
    <h5><i class="material-icons left">add</i> Novo Produto</h5>
    <form id="formAdicionar" enctype="multipart/form-data">
      <div class="input-field">
        <input type="text" name="nome" id="nome" required>
        <label for="nome">Nome</label>
      </div>
      <div class="input-field">
        <input type="number" name="preco" id="preco" step="0.01" required>
        <label for="preco">Preço</label>
      </div>
      <div class="input-field">
        <textarea name="descricao" id="descricao" class="materialize-textarea"></textarea>
        <label for="descricao">Descrição</label>
      </div>
      <div class="file-field input-field">
        <div class="btn black">
          <span><i class="material-icons left">image</i>Imagem</span>
          <input type="file" name="imagem" accept="image/*">
        </div>
        <div class="file-path-wrapper">
          <input class="file-path validate" type="text" placeholder="Escolha uma imagem">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn black waves-effect waves-light">Salvar</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Editar -->
<div id="modalEditar" class="modal">
  <div class="modal-content">
    <h5><i class="material-icons left">edit</i> Editar Produto</h5>
    <form id="formEditar" enctype="multipart/form-data">
      <input type="hidden" name="id" id="editar_id">
      <div class="input-field">
        <input type="text" name="nome" id="editar_nome" required>
        <label for="editar_nome" class="active">Nome</label>
      </div>
      <div class="input-field">
        <input type="number" name="preco" id="editar_preco" step="0.01" required>
        <label for="editar_preco" class="active">Preço</label>
      </div>
      <div class="input-field">
        <textarea name="descricao" id="editar_descricao" class="materialize-textarea"></textarea>
        <label for="editar_descricao" class="active">Descrição</label>
      </div>
      <div id="imagemAtual" class="center-align"></div>
      <div class="file-field input-field">
        <div class="btn grey">
          <span><i class="material-icons left">photo_camera</i>Nova Imagem</span>
          <input type="file" name="imagem" accept="image/*">
        </div>
        <div class="file-path-wrapper">
          <input class="file-path validate" type="text" placeholder="Substituir imagem">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn grey waves-effect waves-light">Atualizar</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Confirmação -->
<div id="modalConfirmar" class="modal">
  <div class="modal-content center-align">
    <h5><i class="material-icons large red-text">warning</i></h5>
    <p>Deseja realmente excluir este produto?</p>
  </div>
  <div class="modal-footer">
    <a href="#!" class="modal-close btn-flat">Cancelar</a>
    <a href="#!" id="btnConfirmarExclusao" class="btn red">Excluir</a>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  M.AutoInit();
  let idParaExcluir = null;

  // Adicionar produto
  $('#formAdicionar').on('submit', function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    formData.append('acao', 'criar');
    $.ajax({
      url: '',
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: r => {
        if (r.success) $('#modalAdicionar').modal('close');
        location.reload();
      }
    });
  });

  // Preenche modal editar
  $('.btnEditar').on('click', function() {
    $('#editar_id').val($(this).data('id'));
    $('#editar_nome').val($(this).data('nome'));
    $('#editar_preco').val($(this).data('preco'));
    $('#editar_descricao').val($(this).data('descricao'));
    const img = $(this).data('imagem') ? `<img src="${$(this).data('imagem')}" style="width:150px;border-radius:10px;">` : '';
    $('#imagemAtual').html(img);
    M.updateTextFields();
  });

  // Atualizar
  $('#formEditar').on('submit', function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    formData.append('acao', 'atualizar');
    $.ajax({
      url: '',
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: r => {
        if (r.success) $('#modalEditar').modal('close');
        location.reload();
      }
    });
  });

  // Excluir com modal de confirmação
  $('.btnExcluir').on('click', function() {
    idParaExcluir = $(this).data('id');
    $('#modalConfirmar').modal('open');
  });

  $('#btnConfirmarExclusao').on('click', function() {
    $.post('', {acao: 'deletar', id: idParaExcluir}, function(r) {
      if (r.success) $('#modalConfirmar').modal('close');
      location.reload();
    }, 'json');
  });
});
</script>

</body>
</html>
