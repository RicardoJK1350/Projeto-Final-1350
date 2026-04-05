<!-- Pagina de cabeçalho que vai estar em quase todas as paginas do projeto -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <title>Reserva 1350</title>
</head>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="lista_equip.php">RESERVA 1350</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="lista_equip.php">Equipamentos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="lista_reserva.php">Minhas Reservas</a>
                </li>

                <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'dire'): ?>
                    <li class="nav-item border-start ms-lg-2 ps-lg-3">
                        <a class="nav-link text-warning" href="cadastro_equip.php">Adicionar Equipamento</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-warning" href="cadastro_usu.php">Adicionar Usuário</a>
                    </li>
                <?php endif; ?>
            </ul>
            
            <div class="navbar-nav ms-auto align-items-center">
                <span class="navbar-text me-3 text-white small">
                    Logado como: <strong><?= $_SESSION['user_name'] ?? 'Usuário' ?></strong>
                </span>
                <a href="../controllers/logout_action.php" class="btn btn-outline-danger btn-sm">Sair</a>
            </div>
        </div>
    </div>
</nav>