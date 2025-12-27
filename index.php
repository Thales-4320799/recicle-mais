<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Recicle+</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <div class="profile-circle"><i class="fas fa-recycle"></i></div>
        
        <ul class="menu">
            <li><i class="fas fa-home"></i> <a href="index.php">Inicio</a></li>
            <li><i class="fas fa-sign-in-alt"></i> <a href="login.php">Fazer Login</a></li>
        </ul>
        <button class="btn-suggestion">Envie sua Sugestão</button>
    </div>

    <div class="content">
        <div class="header-top" style="justify-content: center;">
            <h1>Toque na lixeira para reciclar</h1>
        </div>

        <div class="recycling-container">
            <div class="recycle-item color-red" onclick="processarEntrega('Plástico')">
                <div class="dashed-circle"></div>
                <div class="connector-line"></div>
                <div class="bin-lid"></div>
                <div class="bin-icon bin-body"><i class="fas fa-wine-bottle"></i></div>
                <div class="label" style="color:#e74c3c">PLÁSTICO</div>
            </div>

            <div class="recycle-item color-blue" onclick="processarEntrega('Papel')">
                <div class="dashed-circle"></div>
                <div class="connector-line"></div>
                <div class="bin-lid"></div>
                <div class="bin-icon bin-body"><i class="fas fa-newspaper"></i></div>
                <div class="label" style="color:#2980b9">PAPEL</div>
            </div>

            <div class="recycle-item color-green" onclick="processarEntrega('Vidro')">
                <div class="dashed-circle"></div>
                <div class="connector-line"></div>
                <div class="bin-lid"></div>
                <div class="bin-icon bin-body"><i class="fas fa-glass-martini-alt"></i></div>
                <div class="label" style="color:#27ae60">VIDRO</div>
            </div>

            <div class="recycle-item color-yellow" onclick="processarEntrega('Metal')">
                <div class="dashed-circle"></div>
                <div class="connector-line"></div>
                <div class="bin-lid"></div>
                <div class="bin-icon bin-body"><i class="fas fa-hdd"></i></div>
                <div class="label" style="color:#f1c40f">METAL</div>
            </div>
        </div>
    </div>

    <script>
        function processarEntrega(tipo) {
            // Pergunta o peso
            let peso = prompt(`Quantos KG de ${tipo} você vai entregar?`);
            
            // Valida se digitou um número e se é maior que 0
            if (peso && peso > 0) {
                // Redireciona para o processador PHP
                // Ele vai decidir se manda para Login ou Dashboard
                window.location.href = `process.php?tipo=${tipo}&peso=${peso}`;
            }
        }
    </script>
</body>
</html>