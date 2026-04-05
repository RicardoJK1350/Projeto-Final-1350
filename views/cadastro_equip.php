<?php 
// Faz a ligação com o config.php
require_once '../classes/config.php';

// Segurança. Caso usuario não seja admin, redireciona para outra pagina.
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'dire') {
    header("Location: lista_equip.php");
    exit();
}

include 'includes/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white p-3">
                <h4 class="mb-0 h5"><i class="bi bi-tools"></i> Novo Equipamento</h4>
            </div>
            
            <div class="card-body p-4">
                <form action="../controllers/cadastro_equip_action.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nome do Equipamento</label>
                        <input type="text" name="nome_equip" class="form-control" placeholder="Ex: Projetor Epson X41" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Descrição / Especificações</label>
                        <textarea name="desc_equip" class="form-control" rows="4" placeholder="Detalhes técnicos, cabos inclusos, etc."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Foto do Equipamento</label>
                        <input type="file" name="foto_equip" class="form-control" accept="image/*">
                        <div class="form-text">Formatos aceitos: JPG, PNG. Tamanho ideal: 800x600px.</div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg">Salvar Equipamento</button>
                        <a href="lista_equip.php" class="btn btn-link text-muted">Cancelar e Voltar</a>
                    </div>
                </form>

                <?php if (isset($_GET['status'])): ?>
                    <div class="mt-3">
                        <?php if ($_GET['status'] == 'sucesso'): ?>
                            <div class="alert alert-success border-0 shadow-sm text-center">
                                <i class="bi bi-check-circle"></i> Equipamento salvo com sucesso!
                            </div>
                        <?php elseif ($_GET['status'] == 'erro'): ?>
                            <div class="alert alert-danger border-0 shadow-sm text-center">
                                <i class="bi bi-exclamation-triangle"></i> Erro ao salvar o equipamento.
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>