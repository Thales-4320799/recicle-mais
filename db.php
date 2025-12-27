<?php
session_start();

$conn = new mysqli('127.0.0.1', 'root', '', 'recicle_mais');

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Função atualizada para salvar o PESO também
function processarEntrega($userId, $tipo, $peso) {
    global $conn;
    
    // Regra: 10 pontos por KG (Arredondado para cima)
    $pontos = ceil($peso * 10); 
    
    // Se userId for NULL, é uma doação solidária (não salva pontos para ninguém, mas registra a entrega)
    if ($userId === null) {
        $stmt = $conn->prepare("INSERT INTO entregas (usuario_id, tipo, peso, pontos) VALUES (NULL, ?, ?, 0)");
        $stmt->bind_param("sd", $tipo, $peso);
    } else {
        // Fluxo normal com pontos
        $stmt = $conn->prepare("INSERT INTO entregas (usuario_id, tipo, peso, pontos) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isdi", $userId, $tipo, $peso, $pontos);

        // Atualiza saldo do usuário
        $stmt2 = $conn->prepare("UPDATE usuarios SET pontos_totais = pontos_totais + ? WHERE id = ?");
        $stmt2->bind_param("ii", $pontos, $userId);
        $stmt2->execute();
    }
    
    $stmt->execute();
    return $pontos;
}
?>