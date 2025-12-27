<?php
require 'db.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit;
}
$totalUsuarios = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE is_admin = 0")->fetch_assoc()['total'];

$totalEntregas = $conn->query("SELECT COUNT(*) as total FROM entregas")->fetch_assoc()['total'];

$entregasComLogin = $conn->query("SELECT COUNT(*) as total FROM entregas WHERE usuario_id IS NOT NULL")->fetch_assoc()['total'];

$entregasSemLogin = $totalEntregas - $entregasComLogin;

$totalKG = $conn->query("SELECT SUM(peso) as total FROM entregas")->fetch_assoc()['total'];
$totalKG = $totalKG ? $totalKG : 0;

$totalPontos = $conn->query("SELECT SUM(pontos) as total FROM entregas WHERE usuario_id IS NOT NULL")->fetch_assoc()['total'];
$totalPontos = $totalPontos ? $totalPontos : 0;

$porTipo = $conn->query("
    SELECT tipo, 
           COUNT(*) as quantidade,
           SUM(peso) as peso_total
    FROM entregas 
    GROUP BY tipo
    ORDER BY quantidade DESC
");
$porLocal = $conn->query("
    SELECT local_atendimento,
           COUNT(*) as total_entregas,
           SUM(peso) as peso_total
    FROM entregas 
    GROUP BY local_atendimento
    ORDER BY total_entregas DESC
    LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo - Recicle+</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>
<body>
    <div class="sidebar">
        <div class="profile-circle">
            <i class="fas fa-user-shield"></i>
        </div>
        
        <ul class="menu">
            <li><i class="fas fa-chart-line"></i> <a href="admin_dashboard.php" style="text-decoration: underline;">Dashboard Admin</a></li>
            <li><i class="fas fa-home"></i> <a href="dashboard.php">Área do Usuário</a></li>
            <li><i class="fas fa-users"></i> <a href="admin_usuarios.php">Usuários</a></li>
            <li><i class="fas fa-recycle"></i> <a href="admin_entregas.php">Todas Entregas</a></li>
            <li><i class="fas fa-map-marker-alt"></i> <a href="admin_locais.php">Gerenciar Locais</a></li>
            <li><i class="fas fa-sign-out-alt"></i> <a href="admin_logout.php">Sair</a></li>
        </ul>

        <button class="btn-suggestion">Envie sua Sugestão</button>
    </div>

    <div class="content admin-content">
        <div class="admin-header">
            <h1><i class="fas fa-tachometer-alt"></i> Painel Administrativo</h1>
            <div>
                <span style="color: #666;">Bem-vindo, <strong><?php echo $_SESSION['admin_nome']; ?></strong></span>
            </div>
        </div>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>Usuários Cadastrados</h3>
                    <p><?php echo $totalUsuarios; ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-info">
                    <h3>Total de Entregas</h3>
                    <p><?php echo $totalEntregas; ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-weight"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Reciclado (KG)</h3>
                    <p><?php echo number_format($totalKG, 2); ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-info">
                    <h3>Pontos Distribuídos</h3>
                    <p><?php echo number_format($totalPontos); ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-info">
                    <h3>Com Login</h3>
                    <p><?php echo $entregasComLogin; ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="stat-info">
                    <h3>Doações Solidárias</h3>
                    <p><?php echo $entregasSemLogin; ?></p>
                </div>
            </div>
        </div>


        <div class="chart-container">
            <h3 class="chart-title">
                <i class="fas fa-chart-pie"></i> Entregas por Tipo de Material
            </h3>
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Material</th>
                        <th>Quantidade de Entregas</th>
                        <th>Peso Total (KG)</th>
                        <th>Percentual</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $porTipo->fetch_assoc()): ?>
                        <?php 
                            $percentual = ($row['quantidade'] / $totalEntregas) * 100;
                        ?>
                        <tr>
                            <td>
                                <span class="tag-tipo tag-<?php echo $row['tipo']; ?>">
                                    <?php echo $row['tipo']; ?>
                                </span>
                            </td>
                            <td><?php echo $row['quantidade']; ?></td>
                            <td><?php echo number_format($row['peso_total'], 2); ?> KG</td>
                            <td><?php echo number_format($percentual, 1); ?>%</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>


        <div class="chart-container">
            <h3 class="chart-title">
                <i class="fas fa-map-marked-alt"></i> Top 10 Locais de Atendimento
            </h3>
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Local</th>
                        <th>Total de Entregas</th>
                        <th>Peso Total (KG)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $porLocal->fetch_assoc()): ?>
                        <tr>
                            <td><i class="fas fa-map-marker-alt" style="color: #27ae60;"></i> <?php echo $row['local_atendimento']; ?></td>
                            <td><?php echo $row['total_entregas']; ?></td>
                            <td><?php echo number_format($row['peso_total'], 2); ?> KG</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>