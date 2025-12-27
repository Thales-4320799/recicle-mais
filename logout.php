<?php
session_start();
session_destroy(); // Apaga todos os dados da memória
header("Location: index.php"); // Redireciona para o início
exit;
?>