<?php 
require 'db.php'; 

// Segurança: Se não estiver logado, tchau
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$nomeUser = $_SESSION['user_nome'];

// Busca o histórico do usuário ordenado pela data
$sql = "SELECT tipo, peso, pontos, data_registro FROM entregas WHERE usuario_id = ? ORDER BY data_registro DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Extrato - Recicle+</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>
<body>

    <div class="sidebar">
        <div class="profile-circle">
            <?php echo strtoupper(substr($nomeUser, 0, 2)); ?>
        </div> 
        
            <ul class="menu">
            <li><i class="fas fa-home"></i> <a href="dashboard.php">Inicio</a></li>
            <li><i class="fas fa-file-alt"></i> <a href="extrato.php" style="text-decoration: underline;">Extrato de Pontos</a></li>
            <li><i class="fas fa-trophy"></i> <a href="resgates.php">Resgates</a></li>
            <li><i class="fas fa-map-marker-alt"></i> <a href="pontos_coleta.php">Pontos de Coleta</a></li>
            <li><i class="fas fa-sign-out-alt"></i> <a href="logout.php">Sair</a></li>
            </ul>
    </div>

    <div class="content">
        <div class="header-top">
            <h1>Extrato de Atividades</h1>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Data e Hora</th>
                            <th>Material</th>
                            <th>Quantidade</th>
                            <th>Pontos Ganhos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <?php 
                                // Formata data (ex: 20/12/2025 14:30)
                                $data = date('d/m/Y H:i', strtotime($row['data_registro'])); 
                            ?>
                            <tr>
                                <td><?php echo $data; ?></td>
                                <td>
                                    <span class="tag-tipo tag-<?php echo $row['tipo']; ?>">
                                        <?php echo $row['tipo']; ?>
                                    </span>
                                </td>
                                <td><?php echo $row['peso']; ?> KG</td>
                                <td style="color: #27ae60; font-weight: bold;">+ <?php echo $row['pontos']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="text-align: center; color: #666; margin-top: 50px;">
                Nenhuma reciclagem encontrada. <br>
                <a href="index.php" style="color: #27ae60; font-weight: bold;">Comece a reciclar agora!</a>
            </p>
        <?php endif; ?>
    </div>

</body>
</html>