<?php
// Faz a ligação com o config.php
require_once 'classes/config.php';

// verifica se usuario ja esta logado. Se sim, redireciona ele para outra pagina.
if (isset($_SESSION['user_id'])) {
    header("Location: views/lista_equip.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="views/assets/css/bootstrap.css">
    <title>Login - projeto final turma 1350</title>
    <style>
        body { height: 100vh; display: flex; align-items: center; background-color: #f8f9fa; }
        .login-form { width: 100%; max-width: 400px; padding: 15px; margin: auto; }
    </style>
</head>
<body>

<div class="login-form">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="text-center mb-4 fw-bold text-primary">projeto final turma 1350</h2>
            <p class="text-center text-muted">Acesse sua conta</p>
            
            <form action="controllers/login_action.php" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">E-mail</label>
                    <input type="email" name="email" class="form-control" placeholder="professor@escola.com" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Senha</label>
                    <input type="password" name="password" class="form-control" placeholder="Sua senha" required>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 py-2 shadow-sm">Entrar</button>
            </form>

            <?php if (isset($_GET['erro'])): ?>
                <div class="alert alert-danger mt-3 py-2 text-center small" role="alert">
                    E-mail ou senha inválidos!
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="text-center mt-4">
        <p class="text-muted small mb-0">Projeto final turma 1350 &copy; 2026</p>
    </div>
</div>

</body>
</html>