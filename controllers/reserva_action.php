<?php
// reserva_controller.php
require_once '../classes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = db_connect();

    // Dados que vêm do formulário
    $equip_id = $_POST['equip_id'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    
    // DADO QUE VEM DA SESSÃO (A mágica do Login!)
    $user_id = $_SESSION['user_id'];

    // Preparamos o INSERT na tabela 'reservation'
    $stmt = $conn->prepare("INSERT INTO reservation (user_id, equip_id, start_time, end_time) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $user_id, $equip_id, $start_time, $end_time);

    if ($stmt->execute()) {
        // Opcional: Atualizar o status do equipamento para 'ndisp' (não disponível)
        $conn->query("UPDATE equipment SET equip_status = 'ndisp' WHERE equip_id = $equip_id");
        
        header("Location: ../views/minhas_reservas.php?status=sucesso");
    } else {
        echo "Erro ao reservar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}