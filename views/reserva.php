<?php 
require_once '../classes/config.php';

// 1. Pega o ID e valida
$equip_id = $_GET['id'] ?? null;

if (!$equip_id) {
    header("Location: lista_equip.php");
    exit();
}

$conn = db_connect();

// 2. Busca os dados do equipamento específico
$sql = "SELECT * FROM equipment WHERE equip_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $equip_id);
$stmt->execute();
$result = $stmt->get_result();
$equip = $result->fetch_assoc();

// Se o ID não existir no banco, volta para a lista
if (!$equip) {
    header("Location: lista_equip.php");
    exit();
}

include 'includes/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white p-3 text-center">
                <h4 class="mb-0 h5"><i class="bi bi-calendar-check"></i> Solicitar Reserva</h4>
            </div>

            <div class="card-body p-4">
                
                <div class="d-flex align-items-center p-3 mb-4 bg-light rounded border">
                    <div style="width: 80px; height: 80px; overflow: hidden;" class="rounded me-3 border">
                        <?php if ($equip['image']): ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($equip['image']) ?>" 
                                 class="w-100 h-100" style="object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-secondary-subtle h-100 d-flex align-items-center justify-content-center text-muted">
                                <i class="bi bi-image" style="font-size: 1.5rem;"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($equip['name']) ?></h6>
                        <p class="text-secondary small mb-0 text-truncate" style="max-width: 250px;">
                            <?= htmlspecialchars($equip['description']) ?>
                        </p>
                    </div>
                </div>

                <form action="../controllers/reserva_action.php" method="POST">
                    <input type="hidden" name="equip_id" value="<?= htmlspecialchars($equip_id) ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Data/Hora Início</label>
                            <input type="datetime-local" name="start_time" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Data/Hora Entrega</label>
                            <input type="datetime-local" name="end_time" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-text mb-4 text-center">
                        O equipamento ficará vinculado ao seu perfil de professor.
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm">Confirmar Reserva</button>
                        <a href="lista_equip.php" class="btn btn-primary btn-lg shadow-sm">Voltar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
include 'includes/footer.php'; 
?>