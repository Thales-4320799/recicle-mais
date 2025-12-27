<?php
require 'db.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// Busca todos os usuários não-admin
$usuarios = $conn->query("
    SELECT id, nome, email, data_cadastro, pontos_totais
    FROM usuarios 
    WHERE is_admin = 0
    ORDER BY data_cadastro DESC
");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Usuários Cadastrados - Recicle+</title>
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
            <li><i class="fas fa-users"></i> <a href="admin_usuarios.php"  style="text-decoration: underline;">Usuários</a></li>
            <li><i class="fas fa-recycle"></i> <a href="admin_entregas.php">Todas Entregas</a></li>
            <li><i class="fas fa-map-marker-alt"></i> <a href="admin_locais.php">Gerenciar Locais</a></li>
            <li><i class="fas fa-sign-out-alt"></i> <a href="admin_logout.php">Sair</a></li>
        </ul>

        <button class="btn-suggestion">Envie sua Sugestão</button>
    </div>

    <div class="content admin-content">
        <div class="admin-header">
            <h1><i class="fas fa-users"></i> Usuários Cadastrados</h1>
            <div>
                <span style="color: #666;">Total: <strong><?php echo $usuarios->num_rows; ?></strong> usuários</span>
            </div>
        </div>

        <div class="chart-container">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Data de Cadastro</th>
                        <th>Pontos Totais</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($usuarios->num_rows > 0): ?>
                        <?php while($user = $usuarios->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $user['id']; ?></td>
                                <td><i class="fas fa-user" style="color: #27ae60;"></i> <?php echo $user['nome']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($user['data_cadastro'])); ?></td>
                                <td>
                                    <span class="badge-pontos">
                                        <i class="fas fa-trophy"></i> <?php echo $user['pontos_totais']; ?> pontos
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 30px; color: #999;">
                                <i class="fas fa-users" style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                                Nenhum usuário cadastrado ainda
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>