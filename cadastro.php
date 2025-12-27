<?php
require 'db.php';

$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // 1. Verifica se o e-mail já existe
    $check = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        $erro = "Este e-mail já está cadastrado!";
    } else {
        // 2. Criptografa a senha antes de salvar
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        // 3. Insere no banco
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nome, $email, $senhaHash);
        
        if ($stmt->execute()) {
            // 4. Login automático após sucesso
            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['user_nome'] = $nome;

            // 5. Se tinha pontos pendentes, processa agora
            if (isset($_SESSION['entrega_pendente'])) {
                $pendente = $_SESSION['entrega_pendente'];
                processarEntrega($_SESSION['user_id'], $pendente['tipo'], $pendente['peso']);
                unset($_SESSION['entrega_pendente']);
            }

            header("Location: dashboard.php");
            exit;
        } else {
            $erro = "Erro ao cadastrar no banco de dados.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Recicle+</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <h2>Criar Nova Conta</h2>
        
        <?php if($erro): ?>
            <p style="color:red; font-weight:bold;"><?php echo $erro; ?></p>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nome Completo</label>
                <input type="text" name="nome" required placeholder="Ex: João da Silva">
            </div>
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" required placeholder="seu@email.com">
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" required placeholder="Crie uma senha segura">
            </div>
            <button type="submit" class="btn-green">CADASTRAR E ENTRAR</button>
        </form>

        <div style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 15px;">
    <p style="font-size: 12px; color: #666; margin-bottom: 10px;">Não quer criar conta nem acumular pontos?</p>
    <a href="process_solidario.php" class="btn-gray">Fazer Doação Solidária (Sem Cadastro)</a>
</div>

        <div class="auth-links">
            Já tem conta? <a href="login.php">Faça Login</a>
             <br><br>
            <a href="index.php">← Voltar ao Início</a>
        </div>
    </div>
</body>
</html>