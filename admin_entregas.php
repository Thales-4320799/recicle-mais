<?php
require 'db.php';


if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit;
}

$entregas = $conn->query("
    SELECT e.*, u.nome as nome_usuario
    FROM entregas e
    LEFT JOIN usuarios u ON e.usuario_id = u.id
    ORDER BY e.data_registro DESC
");

$totalEntregas = $entregas->num_rows;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Todas as Entregas - Recicle+</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>
<body>
    <div class="sidebar">
        <div class="profile-circle">
            <i class="fas fa-user-shield"></i>
        </div>
        
        <ul class="menu">
            <li><i class="fas fa-chart-line"></i> <a href="admin_dashboard.php">Dashboard Admin</a></li>
            <li><i class="fas fa-home"></i> <a href="dashboard.php">Área do Usuário</a></li>
            <li><i class="fas fa-users"></i> <a href="admin_usuarios.php">Usuários</a></li>
            <li><i class="fas fa-recycle"></i> <a href="admin_entregas.php"  style="text-decoration: underline;">Todas Entregas</a></li>
            <li><i class="fas fa-map-marker-alt"></i> <a href="admin_locais.php">Gerenciar Locais</a></li>
            <li><i class="fas fa-sign-out-alt"></i> <a href="admin_logout.php">Sair</a></li>
        </ul>

        <button class="btn-suggestion">Envie sua Sugestão</button>
    </div>

    <div class="content admin-content">
        <div class="admin-header">
            <h1><i class="fas fa-recycle"></i> Todas as Entregas</h1>
            <div>
                <span style="color: #666;">Total: <strong><?php echo $totalEntregas; ?></strong> entregas</span>
            </div>
        </div>

        <div class="chart-container">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Data/Hora</th>
                        <th>Usuário</th>
                        <th>Material</th>
                        <th>Peso (KG)</th>
                        <th>Pontos</th>
                        <th>Local</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($totalEntregas > 0): ?>
                        <?php while($row = $entregas->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['data_registro'])); ?></td>
                                <td>
                                    <?php if($row['usuario_id']): ?>
                                        <span class="badge-usuario">
                                            <i class="fas fa-user"></i> <?php echo $row['nome_usuario']; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-solidario">
                                            <i class="fas fa-heart"></i> Anônimo
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="tag-tipo tag-<?php echo $row['tipo']; ?>">
                                        <?php echo $row['tipo']; ?>
                                    </span>
                                </td>
                                <td><?php echo $row['peso']; ?> KG</td>
                                <td style="color: #27ae60; font-weight: bold;">
                                    <?php echo $row['pontos'] > 0 ? '+' . $row['pontos'] : '-'; ?>
                                </td>
                                <td>
                                    <i class="fas fa-map-marker-alt" style="color: #27ae60;"></i>
                                    <?php echo $row['local_atendimento']; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #999;">
                                <i class="fas fa-recycle" style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                                Nenhuma entrega registrada ainda
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>