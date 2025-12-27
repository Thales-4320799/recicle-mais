<?php
require 'db.php';

// Verifica se tem algo para doar na memória
if (isset($_SESSION['entrega_pendente'])) {
    $pendente = $_SESSION['entrega_pendente'];
    
    processarEntrega(null, $pendente['tipo'], $pendente['peso']);
    
    // Limpa a memória
    unset($_SESSION['entrega_pendente']);
    
    // Manda para a tela de agradecimento
    header("Location: obrigado.php");
    exit;
} else {
    // Se não tiver nada, volta pro início
    header("Location: index.php");
    exit;
}
?>