-- ============================================
-- BANCO DE DADOS: RECICLE+
-- Sistema de Reciclagem com Pontos
-- ============================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS recicle_mais CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE recicle_mais;

-- ============================================
-- TABELA: usuarios
-- Armazena dados dos usuários do sistema
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    email VARCHAR(200) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    pontos_totais INT DEFAULT 0,
    is_admin TINYINT(1) DEFAULT 0,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABELA: entregas
-- Registra todas as entregas de materiais
-- ============================================
CREATE TABLE IF NOT EXISTS entregas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    tipo ENUM('Plástico', 'Papel', 'Vidro', 'Metal') NOT NULL,
    peso DECIMAL(10,2) NOT NULL,
    pontos INT DEFAULT 0,
    local_atendimento VARCHAR(100) DEFAULT 'Centro Principal',
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABELA: locais_coleta
-- Pontos de coleta cadastrados pelos admins
-- ============================================
CREATE TABLE IF NOT EXISTS locais_coleta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    endereco VARCHAR(300) NOT NULL,
    horario VARCHAR(200),
    materiais VARCHAR(200),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- DADOS INICIAIS
-- ============================================

-- Inserir usuário administrador padrão
-- Email: admin@reciclemais.com
-- Senha: admin123
INSERT INTO usuarios (nome, email, senha, pontos_totais, is_admin) 
VALUES ('Administrador', 'admin@reciclemais.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1);

-- Inserir locais de coleta fictícios (exemplos)
INSERT INTO locais_coleta (nome, endereco, horario, materiais) VALUES
('Ecoponto Centro', 'Rua das Flores, 123 - Centro', 'Seg a Sex: 8h às 18h | Sáb: 8h às 12h', 'Plástico, Papel, Vidro, Metal'),
('Recicle+ Shopping', 'Av. Principal, 456 - Shopping Center', 'Todos os dias: 10h às 22h', 'Plástico, Papel, Metal'),
('Posto Verde Jardim', 'Rua das Palmeiras, 789 - Jardim Primavera', 'Seg a Sex: 7h às 17h', 'Plástico, Papel, Vidro, Metal'),
('Cooperativa EcoVida', 'Av. Sustentável, 321 - Bairro Novo', 'Seg a Sex: 8h às 16h', 'Plástico, Papel, Vidro, Metal'),
('Ponto Ecológico Parque', 'Rua do Parque, 654 - Vila Verde', 'Seg a Sáb: 6h às 20h', 'Plástico, Papel, Vidro'),
('Centro de Reciclagem Norte', 'Av. Industrial, 987 - Zona Norte', 'Seg a Sex: 8h às 17h | Sáb: 8h às 12h', 'Plástico, Papel, Vidro, Metal'),
('EcoPonto Universitário', 'Rua Acadêmica, 147 - Campus Central', 'Seg a Sex: 7h às 22h', 'Plástico, Papel, Metal'),
('Reciclagem Comunitária Sul', 'Rua da Comunidade, 258 - Zona Sul', 'Seg a Sex: 8h às 18h', 'Plástico, Papel, Vidro, Metal');

-- ============================================
-- ÍNDICES PARA MELHOR PERFORMANCE
-- ============================================
CREATE INDEX idx_usuario_id ON entregas(usuario_id);
CREATE INDEX idx_tipo_material ON entregas(tipo);
CREATE INDEX idx_data_registro ON entregas(data_registro);
CREATE INDEX idx_email ON usuarios(email);

-- ============================================
-- FIM DO SCRIPT
-- ============================================

-- Mensagem de sucesso
SELECT 'Banco de dados criado com sucesso!' AS status,
       'Email Admin: admin@reciclemais.com' AS login,
       'Senha Admin: admin123' AS senha,
       'IMPORTANTE: Altere a senha do administrador após o primeiro login!' AS aviso;