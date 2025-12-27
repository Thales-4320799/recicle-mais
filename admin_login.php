<?php
require 'db.php';
$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    
    $stmt = $conn->prepare("SELECT id, nome, senha, is_admin FROM usuarios WHERE email = ? AND is_admin = 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($user = $result->fetch_assoc()) {
        if (password_verify($senha, $user['senha'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_nome'] = $user['nome'];
            $_SESSION['is_admin'] = true;
            
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $erro = "Senha incorreta!";
        }
    } else {
        $erro = "Acesso negado! Você não tem permissão de administrador.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Admin - Recicle+</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background: linear-gradient(135deg, #27ae60 0%, #229954 100%);">
    <div class="auth-container" style="border-color: #27ae60; margin-top: 100px;">
        <div style="text-align: center; margin-bottom: 20px;">
            <i class="fas fa-user-shield" style="font-size: 50px; color: #27ae60;"></i>
        </div>
        <h2 style="color: #27ae60;">Acesso Administrativo</h2>
        
        <?php if($erro): ?>
            <p style="color:red; font-weight:bold; background: #ffe6e6; padding: 10px; border-radius: 5px;">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $erro; ?>
            </p>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> E-mail Administrativo</label>
                <input type="email" name="email" required placeholder="seu@email.com" autocomplete="username">
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Senha</label>
                <input type="password" name="senha" required placeholder="Senha de administrador" autocomplete="current-password">
            </div>
            <button type="submit" class="btn-green">
                <i class="fas fa-sign-in-alt"></i> ACESSAR PAINEL
            </button>
        </form>
        
        <div class="auth-links">
            <a href="index.php"><i class="fas fa-home"></i> Voltar ao Site</a>
        </div>
    </div>
</body>
</html>