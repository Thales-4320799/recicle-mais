<?php
require 'db.php';
$erro = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    // Busca o usuário pelo email
    $stmt = $conn->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($user = $result->fetch_assoc()) {
        // Verifica se a senha bate com o hash no banco
        // Nota: Usuários antigos sem senha precisarão recriar a conta ou resetar manualmente
        if ($user['senha'] && password_verify($senha, $user['senha'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nome'] = $user['nome'];
            // Se o usuário tinha pontos pendentes (começou a reciclar antes de logar), salva agora
            if (isset($_SESSION['entrega_pendente'])) {
                $pendente = $_SESSION['entrega_pendente'];
                processarEntrega($user['id'], $pendente['tipo'], $pendente['peso']);
                unset($_SESSION['entrega_pendente']); // Limpa a memória
            }
            header("Location: dashboard.php");
            exit;
        } else {
            $erro = "Senha incorreta!";
        }
    } else {
        $erro = "E-mail não encontrado!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Recicle+</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <h2>Entrar no Recicle+</h2>
        
        <?php if($erro): ?>
            <p style="color:red; font-weight:bold;"><?php echo $erro; ?></p>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" required placeholder="seu@email.com">
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" required placeholder="Sua senha">
            </div>
            <button type="submit" class="btn-green">ENTRAR</button>
        </form>

        <div style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 15px;">
            <p style="font-size: 12px; color: #666; margin-bottom: 10px;">Não quer fazer login nem acumular pontos?</p>
            <a href="process_solidario.php" class="btn-gray">Fazer Doação Solidária (Sem Cadastro)</a>
        </div>

        <div class="auth-links">
            Não tem conta? <a href="cadastro.php">Cadastre-se aqui</a>
            <br><br>
            <a href="index.php">← Voltar ao Início</a>
        </div>
    </div>
</body>
</html>