<?php 
require 'db.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

function getPointsByTypes($conn, $userId, $type) {
    $stmt = $conn->prepare("SELECT SUM(pontos) as total FROM entregas WHERE usuario_id = ? AND tipo = ?");
    $stmt->bind_param("is", $userId, $type);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row['total'] ? $row['total'] : 0;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Recicle+</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="sidebar">
        <div class="profile-circle">
            <?php echo strtoupper(substr($user['nome'], 0, 2)); ?>
        </div> 
        
        <ul class="menu">
            <li><i class="fas fa-home"></i> <a href="dashboard.php" style="text-decoration: underline;">Inicio</a></li>
            <li><i class="fas fa-file-alt"></i> <a href="extrato.php">Extrato de Pontos</a></li>
            <li><i class="fas fa-trophy"></i> <a href="resgates.php">Resgates</a></li>
            <li><i class="fas fa-map-marker-alt"></i> <a href="pontos_coleta.php">Pontos de Coleta</a></li>
            <li><i class="fas fa-sign-out-alt"></i> <a href="logout.php">Sair</a></li>
        </ul>

        <button class="btn-suggestion">Envie sua Sugestão</button>
    </div>

    <div class="content">
        <div class="header-top">
            <h1>Bem vindo, <?php echo $user['nome']; ?></h1>
            <div class="points-box"><?php echo $user['pontos_totais']; ?> pontos</div>
        </div>

        <div class="recycling-container">
            <div class="recycle-item color-red" onclick="novoDeposito('Plástico')">
                <div class="dashed-circle"><?php echo getPointsByTypes($conn, $userId, 'Plástico'); ?></div>
                <div class="connector-line"></div>
                <div class="bin-lid"></div>
                <div class="bin-icon bin-body"><i class="fas fa-wine-bottle"></i></div>
                <div class="label" style="color:#e74c3c">PLÁSTICO</div>
            </div>

            <div class="recycle-item color-blue" onclick="novoDeposito('Papel')">
                <div class="dashed-circle"><?php echo getPointsByTypes($conn, $userId, 'Papel'); ?></div>
                <div class="connector-line"></div>
                <div class="bin-lid"></div>
                <div class="bin-icon bin-body"><i class="fas fa-newspaper"></i></div>
                <div class="label" style="color:#2980b9">PAPEL</div>
            </div>

            <div class="recycle-item color-green" onclick="novoDeposito('Vidro')">
                <div class="dashed-circle"><?php echo getPointsByTypes($conn, $userId, 'Vidro'); ?></div>
                <div class="connector-line"></div>
                <div class="bin-lid"></div>
                <div class="bin-icon bin-body"><i class="fas fa-glass-martini-alt"></i></div>
                <div class="label" style="color:#27ae60">VIDRO</div>
            </div>

            <div class="recycle-item color-yellow" onclick="novoDeposito('Metal')">
                <div class="dashed-circle"><?php echo getPointsByTypes($conn, $userId, 'Metal'); ?></div>
                <div class="connector-line"></div>
                <div class="bin-lid"></div>
                <div class="bin-icon bin-body"><i class="fas fa-hdd"></i></div>
                <div class="label" style="color:#f1c40f">METAL</div>
            </div>
        </div>

        <button class="btn-bottom" onclick="window.location.href='extrato.php'">Ultimas Entregas</button>
        <button type="button" class="btn-novo-envio" onclick="abrirModal()">
            <i class="fas fa-plus"></i> Novo envio
        </button>
    </div>

    <div id="modalNovoEnvio" class="modal">
        <div class="modal-content">
            <button class="modal-close" onclick="fecharModal()">&times;</button>
            <h2 class="modal-title">Escolha o tipo de material</h2>
            
            <div class="modal-bins">
                <div class="modal-bin-option bin-plastico" onclick="novoDeposito('Plástico')">
                    <i class="fas fa-wine-bottle"></i>
                    <div class="bin-name">Plástico</div>
                </div>
                
                <div class="modal-bin-option bin-papel" onclick="novoDeposito('Papel')">
                    <i class="fas fa-newspaper"></i>
                    <div class="bin-name">Papel</div>
                </div>
                
                <div class="modal-bin-option bin-vidro" onclick="novoDeposito('Vidro')">
                    <i class="fas fa-glass-martini-alt"></i>
                    <div class="bin-name">Vidro</div>
                </div>
                
                <div class="modal-bin-option bin-metal" onclick="novoDeposito('Metal')">
                    <i class="fas fa-hdd"></i>
                    <div class="bin-name">Metal</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function abrirModal() {
            document.getElementById('modalNovoEnvio').style.display = 'flex';
        }

        function fecharModal() {
            document.getElementById('modalNovoEnvio').style.display = 'none';
        }

        function novoDeposito(tipo) {
            // Fecha o modal se estiver aberto
            fecharModal();
            
            // Pergunta o peso
            let peso = prompt(`Quantos KG de ${tipo} você vai entregar?`);
            
            // Valida se digitou um número e se é maior que 0
            if (peso && peso > 0) {
                // Como já está logado, vai direto pro process.php
                window.location.href = `process.php?tipo=${tipo}&peso=${peso}`;
            }
        }

        // Fechar modal ao clicar fora dele
        window.onclick = function(event) {
            const modal = document.getElementById('modalNovoEnvio');
            if (event.target == modal) {
                fecharModal();
            }
        }
    </script>

</body>
</html>