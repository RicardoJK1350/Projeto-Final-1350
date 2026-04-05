<?php
// Faz a ligação com o config.php
require_once '../classes/config.php';
// Puxa a variavel db_connect do config.php
$conn = db_connect();
$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];

// Parte do codigo que verifica se você esta logado como usuario ou admin.
// Se logado como usuario, vera apenas suas reservas.
// se logado como admin, vera as reservas de todos.
if ($user_type == 'dire') {
    $sql = "SELECT r.*, e.name as equip_name, u.name as user_name 
            FROM reservation r 
            JOIN equipment e ON r.equip_id = e.equip_id 
            JOIN users u ON r.user_id = u.user_id 
            ORDER BY r.start_time DESC";
    $stmt = $conn->prepare($sql);
} else {
    $sql = "SELECT r.*, e.name as equip_name 
            FROM reservation r 
            JOIN equipment e ON r.equip_id = e.equip_id 
            WHERE r.user_id = ? 
            ORDER BY r.start_time DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

// Define como vazio caso não haja dados no banco.
$reservas = [];
while ($row = $result->fetch_assoc()) {
    $reservas[] = $row;
}