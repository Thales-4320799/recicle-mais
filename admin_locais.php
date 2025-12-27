<?php
require 'db.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit;
}

$mensagem = "";
$tipoMensagem = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar_local'])) {
    $nome = trim($_POST['nome']);
    $endereco = trim($_POST['endereco']);
    $horario = trim($_POST['horario']);
    $materiais = trim($_POST['materiais']);
    
    if (!empty($nome) && !empty($endereco)) {
        $stmt = $conn->prepare("INSERT INTO locais_coleta (nome, endereco, horario, materiais) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nome, $endereco, $horario, $materiais);
        
        if ($stmt->execute()) {
            $mensagem = "Local cadastrado com sucesso!";
            $tipoMensagem = "sucesso";
        } else {
            $mensagem = "Erro ao cadastrar local.";
            $tipoMensagem = "erro";
        }
    } else {
        $mensagem = "Nome e endereço são obrigatórios!";
        $tipoMensagem = "erro";
    }
}

if (isset($_GET['excluir'])) {
    $idExcluir = $_GET['excluir'];
    $stmt = $conn->prepare("DELETE FROM locais_coleta WHERE id = ?");
    $stmt->bind_param("i", $idExcluir);
    
    if ($stmt->execute()) {
        $mensagem = "Local excluído com sucesso!";
        $tipoMensagem = "sucesso";
    } else {
        $mensagem = "Erro ao excluir local.";
        $tipoMensagem = "erro";
    }
}

$locais = $conn->query("SELECT * FROM locais_coleta ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Locais - Recicle+</title>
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
            <li><i class="fas fa-recycle"></i> <a href="admin_entregas.php">Todas Entregas</a></li>
            <li><i class="fas fa-map-marker-alt"></i> <a href="admin_locais.php"  style="text-decoration: underline;">Gerenciar Locais</a></li>
            <li><i class="fas fa-sign-out-alt"></i> <a href="admin_logout.php">Sair</a></li>
        </ul>

        <button class="btn-suggestion">Envie sua Sugestão</button>
    </div>

    <div class="content admin-content">
        <div class="admin-header">
            <h1><i class="fas fa-map-marker-alt"></i> Gerenciar Locais de Coleta</h1>
        </div>

        <?php if($mensagem): ?>
            <div class="mensagem mensagem-<?php echo $tipoMensagem; ?>">
                <i class="fas fa-<?php echo $tipoMensagem == 'sucesso' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>


        <div class="form-container">
            <h3 class="form-title">
                <i class="fas fa-plus-circle"></i> Cadastrar Novo Local
            </h3>
            
            <div class="info-box">
                <i class="fas fa-info-circle"></i> Preencha os dados do novo ponto de coleta. Os locais cadastrados aqui serão exibidos na página "Pontos de Coleta" para os usuários.
            </div>

            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-building"></i> Nome do Local *</label>
                        <input type="text" name="nome" required placeholder="Ex: Ecoponto Centro">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> Horário de Funcionamento</label>
                        <input type="text" name="horario" placeholder="Ex: Seg a Sex: 8h às 18h">
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label><i class="fas fa-map-marker-alt"></i> Endereço Completo *</label>
                        <input type="text" name="endereco" required placeholder="Ex: Rua das Flores, 123 - Centro">
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label><i class="fas fa-recycle"></i> Materiais Aceitos</label>
                        <input type="text" name="materiais" placeholder="Ex: Plástico, Papel, Vidro, Metal">
                    </div>
                </div>
                
                <button type="submit" name="cadastrar_local" class="btn-cadastrar">
                    <i class="fas fa-save"></i> CADASTRAR LOCAL
                </button>
            </form>
        </div>


        <div class="chart-container">
            <h3 class="chart-title">
                <i class="fas fa-list"></i> Locais Cadastrados
            </h3>
            
            <?php if($locais && $locais->num_rows > 0): ?>
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome do Local</th>
                            <th>Endereço</th>
                            <th>Horário</th>
                            <th>Materiais</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($local = $locais->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $local['id']; ?></td>
                                <td>
                                    <i class="fas fa-map-marker-alt" style="color: #27ae60;"></i>
                                    <strong><?php echo $local['nome']; ?></strong>
                                </td>
                                <td><?php echo $local['endereco']; ?></td>
                                <td><?php echo $local['horario'] ?: '-'; ?></td>
                                <td><?php echo $local['materiais'] ?: '-'; ?></td>
                                <td>
                                    <a href="?excluir=<?php echo $local['id']; ?>" 
                                       onclick="return confirm('Tem certeza que deseja excluir este local?')">
                                        <button class="btn-excluir">
                                            <i class="fas fa-trash"></i> Excluir
                                        </button>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; padding: 30px; color: #999;">
                    <i class="fas fa-map-marked-alt" style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                    Nenhum local cadastrado ainda. Cadastre o primeiro local acima!
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>