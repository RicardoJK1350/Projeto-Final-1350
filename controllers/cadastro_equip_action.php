<?php
require_once '../classes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = db_connect();

    $nome = $_POST['nome_equip'];
    $descricao = $_POST['desc_equip'];
    
    // --- EDITE ESTA PARTE ---
    $imagem_binaria = null;
    
    // Verifica se o arquivo foi enviado e se não há erros
    if (isset($_FILES['foto_equip']) && $_FILES['foto_equip']['error'] === UPLOAD_ERR_OK) {
        $imagem_binaria = file_get_contents($_FILES['foto_equip']['tmp_name']);
    }
    // -----------------------

    $stmt = $conn->prepare("INSERT INTO equipment (name, description, image) VALUES (?, ?, ?)");
    
    // Criamos uma variável nula para o bind
    $null = NULL; 
    $stmt->bind_param("ssb", $nome, $descricao, $null);
    
    // Só enviamos os dados longos se a imagem existir
    if ($imagem_binaria !== null) {
        $stmt->send_long_data(2, $imagem_binaria);
    }

    if ($stmt->execute()) {
        header("Location: ../views/cadastro_equip.php?status=sucesso");
    } else {
        header("Location: ../views/cadastro_equip.php?status=erro");
    }

    $stmt->close();
    $conn->close();
}
?>