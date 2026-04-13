<?php 
require_once '../classes/config.php';
require_once '../controllers/lista_equip_action.php'; 
include  'includes/header.php'; 
?>

<div class="mb-4 pb-2 border-bottom">
    <h2 class="h3 fw-bold text-dark">Equipamentos Disponíveis</h2>
</div>

<div class="row justify-content-center">
    <?php if (empty($equipamentos)): ?>
        <?php else: ?>
        <?php foreach ($equipamentos as $equip): ?>
            <div class="col-12 mb-3"> <div class="card shadow-sm border-0 overflow-hidden mx-auto" style="max-width: 700px; border-radius: 8px;">
                    <div class="row g-0">
                        
                        <div class="col-md-4" style="height: 180px; background-color: #f8f9fa;">
                            <?php if ($equip['image']): ?>
                                <img src="data:image/jpeg;base64,<?= base64_encode($equip['image']) ?>" 
                                     class="w-100 h-100" 
                                     style="object-fit: cover;" 
                                     alt="<?= htmlspecialchars($equip['name']) ?>">
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center h-100 text-muted small">
                                    <i class="bi bi-image me-1"></i> Sem foto
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-8">
                            <div class="card-body d-flex flex-column" style="height: 180px; padding: 1rem;">
                                
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="card-title fw-bold text-dark mb-0 text-truncate" style="max-width: 70%;">
                                        <?= htmlspecialchars($equip['name']) ?>
                                    </h6>
                                    <div>
                                        <?php if ($equip['equip_status'] == 'disp'): ?>
                                            <span class="badge bg-success" style="font-size: 0.7rem;">Disponível</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger" style="font-size: 0.7rem;">Em uso</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <p class="card-text text-secondary mt-1 flex-grow-1" style="font-size: 0.85rem; overflow-y: auto; line-height: 1.2;">
                                    <?= nl2br(htmlspecialchars($equip['description'])) ?>
                                </p>

                                <div class="mt-2 pt-2 border-top d-flex justify-content-end">
                                    <?php if ($equip['equip_status'] == 'disp'): ?>
                                        <a href="reserva.php?id=<?= $equip['equip_id'] ?>" class="btn btn-primary btn-sm px-4">
                                            Reservar
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary btn-sm px-4" disabled>Indisponível</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php 
include 'includes/footer.php'; 
?>