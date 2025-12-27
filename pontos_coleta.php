<?php 
require 'db.php'; 

// --- BLOQUEIO DE SEGURANÇA ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Buscar dados do usuário
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Dados fictícios dos pontos de coleta
$pontosColeta = [
    [
        'nome' => 'Centro Principal - Bosque Municipal Dr. Alberto Gaspar Gomes',
        'endereco' => 'Av. Francisco Faggioni, 274 - Jardim Anselmo Testa',
        'horario' => 'Seg a Sex: 8h às 18h | Sáb: 8h às 12h',
        'materiais' => 'Plástico, Papel, Vidro, Metal'
    ],
    [
        'nome' => 'Praça Matriz',
        'endereco' => 'Praça Cônego Joaquim Alves, Centro',
        'horario' => 'Seg a Sex: 8h às 18h | Sáb: 8h às 12h',
        'materiais' => 'Plástico, Papel, Vidro, Metal'
    ],
    [
        'nome' => 'Teatro Municipal Fausto Bellini Degani',
        'endereco' => 'Praça Dona Carolina Zanetti Soriani, s/n - Centro',
        'horario' => 'Seg a Sex: 8h às 18h | Sáb: 8h às 12h',
        'materiais' => 'Plástico, Papel, Vidro, Metal'
    ]
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pontos de Coleta - Recicle+</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="sidebar">
        <div class="profile-circle">
            <?php echo strtoupper(substr($user['nome'], 0, 2)); ?>
        </div> 
        
            <ul class="menu">
            <li><i class="fas fa-home"></i> <a href="dashboard.php">Inicio</a></li>
            <li><i class="fas fa-file-alt"></i> <a href="extrato.php">Extrato de Pontos</a></li>
            <li><i class="fas fa-trophy"></i> <a href="resgates.php">Resgates</a></li>
            <li><i class="fas fa-map-marker-alt"></i> <a href="pontos_coleta.php" style="text-decoration: underline;">Pontos de Coleta</a></li>
            <li><i class="fas fa-sign-out-alt"></i> <a href="logout.php">Sair</a></li>
            </ul>

        <button class="btn-suggestion">Envie sua Sugestão</button>
    </div>

    <div class="content pontos-content">
        <div class="pontos-header">
            <h1><i class="fas fa-map-marker-alt"></i> Pontos de Coleta</h1>
        </div>

        <div class="info-box">
            <h3><i class="fas fa-info-circle"></i> Como Funciona</h3>
            <p>
                Leve seus materiais recicláveis em qualquer um dos pontos de coleta listados abaixo. 
            </p>
        </div>

        <div class="pontos-grid">
            <?php foreach($pontosColeta as $ponto): ?>
                <div class="ponto-card">
                    <div class="ponto-nome">
                        <i class="fas fa-recycle"></i>
                        <?php echo $ponto['nome']; ?>
                    </div>
                    
                    <div class="ponto-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo $ponto['endereco']; ?></span>
                    </div>
                    
                    <div class="ponto-info">
                        <i class="fas fa-clock"></i>
                        <span><?php echo $ponto['horario']; ?></span>
                    </div>
                    
                    <div class="ponto-info">
                        <i class="fas fa-check-circle"></i>
                        <span>Materiais aceitos:</span>
                    </div>
                    
                    <div class="materiais-aceitos">
                        <?php 
                        $materiais = explode(', ', $ponto['materiais']);
                        foreach($materiais as $material):
                            // Mapeia os materiais para as classes CSS corretas
                            $materialLower = strtolower($material);
                            if ($materialLower == 'plástico') {
                                $classe = 'tag-Plástico';
                            } elseif ($materialLower == 'papel') {
                                $classe = 'tag-Papel';
                            } elseif ($materialLower == 'vidro') {
                                $classe = 'tag-Vidro';
                            } elseif ($materialLower == 'metal') {
                                $classe = 'tag-Metal';
                            } else {
                                $classe = 'tag-tipo';
                            }
                        ?>
                            <span class="tag-tipo <?php echo $classe; ?>">
                                <?php echo $material; ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>