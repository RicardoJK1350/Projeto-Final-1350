<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Reservas</title>
</head>
<body>
    <h2>Acesse o Sistema</h2>
    <form action="../controllers/login_action.php" method="POST">
        <input type="email" name="email" placeholder="Seu E-mail" required><br><br>
        <input type="password" name="password" placeholder="Sua Senha" required><br><br>
        <button type="submit">Entrar</button>
    </form>

    <?php
    if (isset($_GET['erro'])) {
        echo "<p style='color: red;'>E-mail ou senha incorretos!</p>";
    }
    ?>
</body>
</html>