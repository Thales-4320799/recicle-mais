<?php
session_start();

// Remove apenas as variáveis de admin, mantendo outras se existirem
unset($_SESSION['admin_id']);
unset($_SESSION['admin_nome']);
unset($_SESSION['is_admin']);

header("Location: admin_login.php");
exit;
?>