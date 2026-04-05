<?php 
// Linha que faz a ligação com o config.php
require_once '../classes/config.php';
$equip_id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Fazer Reserva</title>
</head>
<body>
    <h2>Solicitar Reserva</h2>
    <p>Você está reservando o equipamento ID: <strong><?= $equip_id ?></strong></p>

    <form action="../controllers/reserva_action.php" method="POST">
        <input type="hidden" name="equip_id" value="<?= $equip_id ?>">

        <label>Data e Hora de Início:</label><br>
        <input type="datetime-local" name="start_time" required><br><br>

        <label>Data e Hora de Entrega:</label><br>
        <input type="datetime-local" name="end_time" required><br><br>

        <button type="submit">Confirmar Reserva</button>
        <a href="lista_equip.php">Cancelar</a>
    </form>
</body>
</html>