<?php
// lista_equip_action.php
require_once '../classes/config.php';

function buscarEquipamentos() {
    $conn = db_connect();
    $sql = "SELECT * FROM equipment ORDER BY created_at DESC";
    $result = $conn->query($sql);

    $lista = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $lista[] = $row;
        }
    }

    $conn->close();
    return $lista;
}

// Chamamos a função para disponibilizar os dados para a View
$equipamentos = buscarEquipamentos();