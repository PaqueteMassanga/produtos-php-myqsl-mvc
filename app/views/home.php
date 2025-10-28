<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_nome = $_SESSION['usuario_nome'] ?? 'Usuário';
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Home - Sistema de Produtos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Materialize CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">

    <!-- Ícones -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Fonte Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f2f2f2;
            font-family: 'Poppins', sans-serif;
        }
        nav {
            background-color: #ffffff;
            box-shadow: none;
        }
        nav a {
            color: #000 !important;
            font-weight: 500;
        }
        .brand-logo {
            color: #000 !important;
        }
        .hero {
            background: #000;
            color: white;
            padding: 100px 20px;
            text-align: center;
            border-radius: 0 0 20px 20px;
        }
        .section-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 40px;
            text-align: center;
        }
        .card {
            border-radius: 15px;
            transition: transform .2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        footer {
            background-color: #fff;
            padding: 30px 0;
            color: #000;
            text-align: center;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
<nav>
  <div class="nav-wrapper container">
    <a href="#!" class="brand-logo"><i class="material-icons left">storefront</i>Produtos</a>
                <ul id="nav-mobile" class="right hide-on-med-and-down">
                <li><a href="produtos.php"><i class="material-icons left">home</i>Home</a></li>
               
                <li><a href="logout.php"><i class="material-icons left">logout</i>Sair</a></li>
            </ul>
  </div>
</nav>

    <!-- Hero -->
    <div class="hero">
        <h3>Bem-vindo ao Sistema de Gestão de Produtos</h3>
        <p>Gerencie seus produtos de forma prática e moderna</p>
        <a href="produtos.php" class="btn waves-effect waves-light grey darken-3">
            <i class="material-icons left">inventory_2</i>Ver Produtos
        </a>
    </div>

    <!-- Seção de Destaques -->
    <section class="container" style="margin-top:60px;">
        <h4 class="section-title">Destaques</h4>

        <div class="row">
            <div class="col s12 m6 l4">
                <div class="card white z-depth-1">
                    <div class="card-image">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Gestão">
                    </div>
                    <div class="card-content">
                        <span class="card-title black-text">Gestão Simples</span>
                        <p>Gerencie produtos facilmente com interface intuitiva.</p>
                    </div>
                </div>
            </div>

            <div class="col s12 m6 l4">
                <div class="card white z-depth-1">
                    <div class="card-image">
                        <img src="https://cdn-icons-png.flaticon.com/512/4315/4315609.png" alt="Controle">
                    </div>
                    <div class="card-content">
                        <span class="card-title black-text">Controle Total</span>
                        <p>Tenha controle sobre preços, descrições e imagens.</p>
                    </div>
                </div>
            </div>

            <div class="col s12 m6 l4">
                <div class="card white z-depth-1">
                    <div class="card-image">
                        <img src="https://cdn-icons-png.flaticon.com/512/2103/2103633.png" alt="Relatórios">
                    </div>
                    <div class="card-content">
                        <span class="card-title black-text">Relatórios Modernos</span>
                        <p>Acompanhe o desempenho dos seus produtos em tempo real.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rodapé -->
    <footer>
        <p>&copy; <?= date('Y'); ?> Sistema de Produtos — Todos os direitos reservados.</p>
    </footer>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
