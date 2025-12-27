<?php 
require 'db.php'; 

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

// Cupons disponíveis
$cupons = [
    [
        'id' => 1,
        'titulo' => '10% OFF - Supermercado Verde',
        'descricao' => 'Desconto de 10% em compras acima de R$ 50',
        'pontos' => 50,
        'validade' => '30 dias',
        'categoria' => 'Alimentação',
        'icone' => 'fa-shopping-cart',
        'cor' => '#27ae60'
    ],
    [
        'id' => 2,
        'titulo' => 'R$ 15 OFF - Farmácia Saúde',
        'descricao' => 'R$ 15 de desconto em compras acima de R$ 80',
        'pontos' => 100,
        'validade' => '45 dias',
        'categoria' => 'Saúde',
        'icone' => 'fa-heartbeat',
        'cor' => '#e74c3c'
    ],
    [
        'id' => 3,
        'titulo' => '20% OFF - Livraria Cultura',
        'descricao' => '20% de desconto em qualquer livro',
        'pontos' => 80,
        'validade' => '30 dias',
        'categoria' => 'Educação',
        'icone' => 'fa-book',
        'cor' => '#3498db'
    ],
    [
        'id' => 4,
        'titulo' => 'Café Grátis - Cafeteria Aroma',
        'descricao' => '1 café expresso grátis',
        'pontos' => 30,
        'validade' => '15 dias',
        'categoria' => 'Alimentação',
        'icone' => 'fa-coffee',
        'cor' => '#795548'
    ],
    [
        'id' => 5,
        'titulo' => '15% OFF - Loja de Roupas Estilo',
        'descricao' => '15% de desconto em toda a loja',
        'pontos' => 120,
        'validade' => '60 dias',
        'categoria' => 'Moda',
        'icone' => 'fa-tshirt',
        'cor' => '#9b59b6'
    ],
    [
        'id' => 6,
        'titulo' => 'R$ 20 OFF - Pizzaria Sabor',
        'descricao' => 'R$ 20 de desconto em pizzas grandes',
        'pontos' => 70,
        'validade' => '30 dias',
        'categoria' => 'Alimentação',
        'icone' => 'fa-pizza-slice',
        'cor' => '#e67e22'
    ],
    [
        'id' => 7,
        'titulo' => '25% OFF - Academia FitLife',
        'descricao' => '25% de desconto na mensalidade',
        'pontos' => 200,
        'validade' => '90 dias',
        'categoria' => 'Saúde',
        'icone' => 'fa-dumbbell',
        'cor' => '#1abc9c'
    ],
    [
        'id' => 8,
        'titulo' => 'Ingresso Cinema - CinePlex',
        'descricao' => '1 ingresso grátis para qualquer filme',
        'pontos' => 150,
        'validade' => '45 dias',
        'categoria' => 'Entretenimento',
        'icone' => 'fa-film',
        'cor' => '#34495e'
    ]
];

$mensagem = "";
$tipoMensagem = "";

// Processar resgate
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['resgatar'])) {
    $cupomId = $_POST['cupom_id'];
    $pontosNecessarios = $_POST['pontos_necessarios'];
    $tituloCupom = $_POST['titulo_cupom'];
    
    if ($user['pontos_totais'] >= $pontosNecessarios) {
        // Debita os pontos
        $novoSaldo = $user['pontos_totais'] - $pontosNecessarios;
        $stmt = $conn->prepare("UPDATE usuarios SET pontos_totais = ? WHERE id = ?");
        $stmt->bind_param("ii", $novoSaldo, $userId);
        $stmt->execute();
        
        // Gera código do cupom
        $codigoCupom = 'REC' . strtoupper(substr(md5(time() . $userId), 0, 8));
        
        $mensagem = "Cupom resgatado com sucesso! Código: <strong>$codigoCupom</strong><br>Use este código na loja parceira.";
        $tipoMensagem = "sucesso";
        
        // Atualiza saldo do usuário
        $user['pontos_totais'] = $novoSaldo;
    } else {
        $pontosRestantes = $pontosNecessarios - $user['pontos_totais'];
        $mensagem = "Pontos insuficientes! Você precisa de mais <strong>$pontosRestantes pontos</strong> para resgatar este cupom.";
        $tipoMensagem = "erro";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resgates - Recicle+</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f4f6f9;
        }
        .resgates-content {
            padding: 30px 50px;
        }
        .resgates-header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .resgates-header h1 {
            color: #27ae60;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .saldo-pontos {
            background: #27ae60;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 18px;
            font-weight: bold;
        }
        .cupons-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .cupom-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .cupom-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        .cupom-header {
            padding: 20px;
            color: white;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .cupom-icone {
            font-size: 30px;
        }
        .cupom-body {
            padding: 20px;
        }
        .cupom-titulo {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        .cupom-descricao {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        .cupom-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        .cupom-pontos {
            font-size: 20px;
            font-weight: bold;
            color: #27ae60;
        }
        .cupom-validade {
            font-size: 12px;
            color: #999;
        }
        .btn-resgatar {
            width: 100%;
            padding: 12px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-resgatar:hover {
            background: #229954;
        }
        .btn-resgatar:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .mensagem {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 16px;
        }
        .mensagem-sucesso {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .mensagem-erro {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .categoria-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: bold;
            color: white;
            background: #95a5a6;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="profile-circle">
            <?php echo strtoupper(substr($user['nome'], 0, 2)); ?>
        </div> 
        
        <ul class="menu">
            <li><i class="fas fa-home"></i> <a href="dashboard.php">Inicio</a></li>
            <li><i class="fas fa-file-alt"></i> <a href="extrato.php">Extrato de Pontos</a></li>
            <li><i class="fas fa-trophy"></i> <a href="resgates.php" style="text-decoration: underline;">Resgates</a></li>
            <li><i class="fas fa-map-marker-alt"></i> <a href="pontos_coleta.php">Pontos de Coleta</a></li>
            <li><i class="fas fa-sign-out-alt"></i> <a href="logout.php">Sair</a></li>
        </ul>

        <button class="btn-suggestion">Envie sua Sugestão</button>
    </div>

    <div class="content resgates-content">
        <div class="resgates-header">
            <h1><i class="fas fa-gift"></i> Resgatar Cupons</h1>
            <div class="saldo-pontos">
                <i class="fas fa-coins"></i> <?php echo $user['pontos_totais']; ?> pontos
            </div>
        </div>

        <?php if($mensagem): ?>
            <div class="mensagem mensagem-<?php echo $tipoMensagem; ?>">
                <i class="fas fa-<?php echo $tipoMensagem == 'sucesso' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>

        <div class="cupons-grid">
            <?php foreach($cupons as $cupom): ?>
                <div class="cupom-card">
                    <div class="cupom-header" style="background: <?php echo $cupom['cor']; ?>;">
                        <div class="cupom-icone">
                            <i class="fas <?php echo $cupom['icone']; ?>"></i>
                        </div>
                        <div>
                            <div style="font-size: 12px; opacity: 0.9;"><?php echo $cupom['categoria']; ?></div>
                        </div>
                    </div>
                    
                    <div class="cupom-body">
                        <div class="cupom-titulo"><?php echo $cupom['titulo']; ?></div>
                        <div class="cupom-descricao"><?php echo $cupom['descricao']; ?></div>
                        
                        <div class="cupom-info">
                            <div class="cupom-pontos">
                                <i class="fas fa-coins"></i> <?php echo $cupom['pontos']; ?> pontos
                            </div>
                            <div class="cupom-validade">
                                <i class="fas fa-clock"></i> Válido por <?php echo $cupom['validade']; ?>
                            </div>
                        </div>
                        
                        <form method="POST">
                            <input type="hidden" name="cupom_id" value="<?php echo $cupom['id']; ?>">
                            <input type="hidden" name="pontos_necessarios" value="<?php echo $cupom['pontos']; ?>">
                            <input type="hidden" name="titulo_cupom" value="<?php echo $cupom['titulo']; ?>">
                            
                            <?php if($user['pontos_totais'] >= $cupom['pontos']): ?>
                                <button type="submit" name="resgatar" class="btn-resgatar">
                                    <i class="fas fa-ticket-alt"></i> RESGATAR CUPOM
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn-resgatar" disabled>
                                    <i class="fas fa-lock"></i> PONTOS INSUFICIENTES
                                </button>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>