<?php 
// faz a ligação com o config.php, com o lista_equip_action.php
// e com o header.php
require_once '../classes/config.php';
require_once '../controllers/lista_equip_action.php'; 
include 'includes/header.php'; 
?>

<div class="mb-4 pb-2 border-bottom">
    <h2 class="h3 fw-bold text-dark">Equipamentos Disponíveis</h2>
</div>

<div class="row">
    <?php if (empty($equipamentos)): ?>
        <div class="col-12">
            <div class="alert alert-info text-center shadow-sm">
                Nenhum equipamento encontrado no banco de dados.
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($equipamentos as $equip): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    
                    <div style="height: 200px; overflow: hidden; background-color: #f0f0f0;">
                        <?php if ($equip['image']): ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($equip['image']) ?>" 
                                 class="card-img-top w-100 h-100" 
                                 style="object-fit: cover;" 
                                 alt="<?= htmlspecialchars($equip['name']) ?>">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                <span>Sem imagem</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold text-dark mb-1">
                            <?= htmlspecialchars($equip['name']) ?>
                        </h5>
                        
                        <div class="mb-3">
                            <?php if ($equip['equip_status'] == 'disp'): ?>
                                <span class="badge bg-success-subtle text-success border border-success">Disponível</span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger border border-danger">Em uso</span>
                            <?php endif; ?>
                        </div>

                        <p class="card-text text-secondary small flex-grow-1">
                            <?= nl2br(htmlspecialchars($equip['description'])) ?>
                        </p>

                        <div class="mt-3 pt-3 border-top">
                            <?php if ($equip['equip_status'] == 'disp'): ?>
                                <a href="reserva.php?id=<?= $equip['equip_id'] ?>" class="btn btn-outline-primary w-100 py-2">
                                    Reservar Agora
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary w-100 py-2" disabled>Indisponível</button>
                            <?php endif; ?>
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