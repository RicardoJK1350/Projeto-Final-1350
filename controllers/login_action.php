<?php
// Faz a conecção com o config.php
require_once '../classes/config.php';

// pega a variavel que definimos no config.php para usar
// e prepara variavel email/password para serem usadas aqui
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = db_connect();
    
    $email = $_POST['email'];
    $senha_digitada = $_POST['password'];

    //Busca o usuário pelo e-mail
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);   
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // Verifica se a senha bate com o "hash" no banco de dados
        if (password_verify($senha_digitada, $user['password'])) {
            
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type'];

            // Redireciona para a lista de equipamentos
            header("Location: ../views/lista_equip.php");
            exit();
        }
    }

    // Mensagem de erro caso não consiga fazer login
    header("Location: ../index.php?erro=1");
    exit();
}