<?php 
//Faz a conecção com o config.php
require_once '../classes/config.php';

// Segurança. Caso usuario não seja admin, redireciona para outra pagina.
// if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'dire') {
    // header("Location: lista_equip.php");
    // exit();
// }

include 'includes/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white p-3 text-center">
                <h4 class="mb-0 h5"><i class="bi bi-person-plus"></i> Novo Usuário</h4>
            </div>
            
            <div class="card-body p-4">
                <form action="../controllers/cadastro_usu_action.php" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nome Completo</label>
                        <input type="text" name="name" class="form-control" placeholder="Ex: Prof. João Silva" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">E-mail (Login)</label>
                        <input type="email" name="email" class="form-control" placeholder="joao@escola.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Senha Inicial</label>
                        <input type="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Tipo de Acesso</label>
                        <select name="user_type" class="form-select" required>
                            <option value="" selected disabled>Selecione o nível...</option>
                            <option value="prof">Professor (Apenas Reservar)</option>
                            <option value="dire">Diretoria (Admin Total)</option>
                        </select>
                        <div class="form-text">Cuidado ao atribuir acesso de Diretoria.</div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm">Criar Conta</button>
                        <a href="lista_equip.php" class="btn btn-link text-muted">Voltar</a>
                    </div>
                </form>

                <?php if (isset($_GET['status'])): ?>
                    <div class="mt-3">
                        <?php if ($_GET['status'] == 'sucesso'): ?>
                            <div class="alert alert-success border-0 text-center">
                                Usuário cadastrado com sucesso!
                            </div>
                        <?php elseif ($_GET['status'] == 'erro'): ?>
                            <div class="alert alert-danger border-0 text-center">
                                Erro ao cadastrar. Verifique se o e-mail já existe.
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>