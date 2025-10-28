<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema</title>

    <!-- Materialize CSS e Ícones -->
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
        .login-container {
            max-width: 400px;
            margin: 6rem auto;
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        .login-container h4 {
            font-weight: 600;
            text-align: center;
            margin-bottom: 2rem;
        }
        .btn {
            border-radius: 6px;
            text-transform: none;
            font-weight: 500;
        }
        .input-field input:focus {
            border-bottom: 1px solid #000 !important;
            box-shadow: 0 1px 0 0 #000 !important;
        }
        .input-field label {
            color: #777;
        }
        .input-field input:focus + label {
            color: #000 !important;
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-wrapper container">
        <a href="#!" class="brand-logo"><i class="material-icons left">lock</i>Login</a>
    </div>
</nav>

<div class="login-container">
    <h4><i class="material-icons left">person</i> Acesso ao Sistema</h4>
    <form id="loginForm">
        <div class="input-field">
            <i class="material-icons prefix">email</i>
            <input type="email" id="email" name="email" required>
            <label for="email">E-mail</label>
        </div>
        <div class="input-field">
            <i class="material-icons prefix">lock</i>
            <input type="password" id="senha" name="senha" required>
            <label for="senha">Senha</label>
        </div>
        <div class="center-align" style="margin-top: 2rem;">
            <button type="submit" class="btn black waves-effect waves-light">
                <i class="material-icons left">login</i> Entrar
            </button>
        </div>
    </form>
</div>

<!-- Modal de Feedback -->
<div id="modalFeedback" class="modal">
    <div class="modal-content center-align">
        <i id="iconFeedback" class="material-icons large" style="color: #000;">info</i>
        <h5 id="tituloFeedback"></h5>
        <p id="mensagemFeedback"></p>
    </div>
    <div class="modal-footer center-align">
        <a href="#!" class="modal-close btn black">Fechar</a>
    </div>
</div>

<script>
$(document).ready(function() {
    M.AutoInit();

    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: '../controller/UserController.php',
            type: 'POST',
            data: {
                acao: 'login',
                email: $('#email').val(),
                senha: $('#senha').val()
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    $('#iconFeedback').text('check_circle').css('color', 'green');
                    $('#tituloFeedback').text('Sucesso!');
                    $('#mensagemFeedback').text('Login efetuado com sucesso.');
                    $('#modalFeedback').modal('open');
                    setTimeout(() => window.location.href = './home.php', 1200);
                } else {
                    $('#iconFeedback').text('error').css('color', 'red');
                    $('#tituloFeedback').text('Erro');
                    $('#mensagemFeedback').text(res.message || 'Falha ao efetuar login.');
                    $('#modalFeedback').modal('open');
                }
            },
            error: function() {
                $('#iconFeedback').text('warning').css('color', 'orange');
                $('#tituloFeedback').text('Erro de conexão');
                $('#mensagemFeedback').text('Não foi possível comunicar com o servidor.');
                $('#modalFeedback').modal('open');
            }
        });
    });
});
</script>

</body>
</html>
