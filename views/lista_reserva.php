<?php 
// Faz a conecção com o config.php, lista_reserva_action.php e header.php
require_once '../classes/config.php';
require_once '../controllers/lista_reserva_action.php'; 

include 'includes/header.php'; 
?>

<div class="mb-4 pb-2 border-bottom d-flex justify-content-between align-items-center">
    <h2 class="h3 fw-bold text-dark">Minhas Reservas</h2>
    <span class="badge bg-secondary"><?= count($reservas) ?> Registros</span>
</div>

<div class="row">
    <?php if (empty($reservas)): ?>
        <div class="col-12 text-center py-5">
            <div class="display-6 text-muted mb-3">📅</div>
            <p class="text-muted">Você ainda não possui reservas efetuadas.</p>
            <a href="lista_equip.php" class="btn btn-primary">Reservar um Equipamento</a>
        </div>
    <?php else: ?>
        <?php foreach ($reservas as $res): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0 border-start border-4 border-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title fw-bold mb-0">
                                <?= htmlspecialchars($res['equip_name']) ?>
                            </h5>
                            <span class="text-primary">
                                <i class="bi bi-clock-history"></i>
                            </span>
                        </div>

                        <div class="mb-3">
                            <div class="text-muted small">Data da utilização:</div>
                            <div class="fw-bold text-dark">
                                <?= date('d/m/Y', strtotime($res['start_time'])) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="text-muted small">Início:</div>
                                <div class="badge bg-light text-dark border w-100"><?= $res['start_time'] ?></div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted small">Fim:</div>
                                <div class="badge bg-light text-dark border w-100"><?= $res['end_time'] ?></div>
                            </div>
                        </div>

                        <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'dire'): ?>
                            <div class="mt-3 pt-2 border-top">
                                <small class="text-muted">Reservado por:</small>
                                <div class="small fw-bold text-primary"><?= htmlspecialchars($res['user_name']) ?></div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>