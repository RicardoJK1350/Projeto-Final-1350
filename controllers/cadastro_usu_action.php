<?php
require_once '../classes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = db_connect();

    $nome = $_POST['name'];
    $email = $_POST['email'];
    $senha = $_POST['password'];
    $tipo = $_POST['user_type'];

    // CRIPTOGRAFIA: O segredo dos profissionais
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, user_type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $email, $senha_hash, $tipo);

    if ($stmt->execute()) {
        header("Location: ../index.php?status=cadastrado");
    } else {
        echo "Erro ao cadastrar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>