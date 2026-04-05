<?php
// controllers/logout_action.php
session_start();
session_unset(); // Limpa as variáveis da sessão
session_destroy(); // Destrói a sessão

header("Location: ../index.php");
exit();