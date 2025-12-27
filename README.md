# 🌿 Recicle+ | Sistema de Reciclagem com Pontos

Sistema web de incentivo à reciclagem onde usuários acumulam pontos ao entregar materiais.

## 📋 Sobre o Projeto

Sistema criado para Atividade Extensionista II - UNINTER.
O **Recicle+** é um sistema de gamificação para reciclagem que visa incentivar práticas sustentáveis através de recompensas. Os usuários podem:

- 🗑️ Registrar entregas de materiais recicláveis (Plástico, Papel, Vidro, Metal)
- 🏆 Acumular pontos (10 pontos por KG)
- 🎁 Resgatar cupons de desconto em lojas parceiras
- 📍 Localizar pontos de coleta
- 📊 Acompanhar histórico de entregas

## 🚀 Tecnologias Utilizadas

- **Backend:** PHP 7.4+
- **Banco de Dados:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript
- **Servidor Local:** XAMPP
- **Ícones:** Font Awesome 6.0
- **Fontes:** Google Fonts (Roboto)

## 📦 Instalação

### Pré-requisitos

- XAMPP (ou similar com Apache + MySQL + PHP)
- Navegador web moderno

### Passo a Passo

1. **Clone o repositório:**
```bash
git clone https://github.com/Thales-4320799/recicle-mais.git
cd recicle-mais
```

2. **Mova para a pasta do XAMPP:**
```bash
# Windows
move recicle-mais C:\xampp\htdocs\

# Linux/Mac
mv recicle-mais /opt/lampp/htdocs/
```

3. **Configure o banco de dados:**
   - Abra o **phpMyAdmin** (http://localhost/phpmyadmin)
   - Clique em **"Importar"**
   - Selecione o arquivo `recicle_mais.sql`
   - Clique em **"Executar"**

4. **Acesse o sistema:**
   - Área do Usuário: http://localhost/recicle-mais/
   - Área Administrativa: http://localhost/recicle-mais/admin_login.php

## 🔐 Credenciais Padrão

**Administrador:**
- **Email:** admin@reciclemais.com
- **Senha:** admin123

⚠️ **IMPORTANTE:** Altere a senha padrão após o primeiro acesso!

## 📁 Estrutura do Projeto

```
recicle-mais/
│
├── index.php              # Página inicial (lixeiras)
├── login.php              # Login de usuários
├── cadastro.php           # Cadastro de novos usuários
├── dashboard.php          # Painel do usuário
├── extrato.php            # Histórico de pontos
├── resgates.php           # Sistema de resgate de cupons
├── pontos_coleta.php      # Locais de coleta
├── process.php            # Processa entregas
├── process_solidario.php  # Doações anônimas
│
├── admin_login.php        # Login administrativo
├── admin_dashboard.php    # Painel administrativo
├── admin_usuarios.php     # Gerenciar usuários
├── admin_entregas.php     # Todas as entregas
├── admin_locais.php       # Gerenciar locais de coleta
├── admin_logout.php       # Logout admin
│
├── db.php                 # Conexão com banco de dados
├── logout.php             # Logout de usuários
├── obrigado.php          # Confirmação de doação
│
├── style.css              # Estilos do sistema
├── recicle_mais.sql       # Script SQL do banco
└── README.md              # Este arquivo
```

## 🎯 Funcionalidades

### 👤 Área do Usuário

- ✅ Cadastro e login com senha criptografada
- ✅ Dashboard com pontos acumulados por tipo de material
- ✅ Sistema de entregas com cálculo automático de pontos
- ✅ Extrato detalhado de todas as entregas
- ✅ Resgate de cupons de desconto
- ✅ Visualização de pontos de coleta
- ✅ Opção de doação anônima (sem cadastro)

### 🛡️ Área Administrativa

- ✅ Dashboard com estatísticas completas
- ✅ Visualização de todos os usuários
- ✅ Listagem de todas as entregas
- ✅ Gerenciamento de locais de coleta
- ✅ Análise por tipo de material
- ✅ Ranking de locais mais ativos

## 🎨 Paleta de Cores

- **Verde Principal:** #27ae60 (Sustentabilidade)
- **Plástico:** #e74c3c (Vermelho)
- **Papel:** #2980b9 (Azul)
- **Vidro:** #27ae60 (Verde)
- **Metal:** #f1c40f (Amarelo)

## 💾 Banco de Dados

### Tabelas

**usuarios**
- Armazena dados dos usuários
- Campos: id, nome, email, senha, pontos_totais, is_admin, data_cadastro

**entregas**
- Registra todas as entregas de materiais
- Campos: id, usuario_id, tipo, peso, pontos, local_atendimento, data_registro

**locais_coleta**
- Pontos de coleta cadastrados
- Campos: id, nome, endereco, horario, materiais, data_cadastro

## 🔄 Fluxo de Uso

1. Usuário clica na lixeira do material que vai entregar
2. Informa o peso em KG
3. Sistema calcula pontos (10 pontos/KG)
4. Se não estiver logado, redireciona para cadastro/login
5. Pontos são creditados automaticamente
6. Usuário pode visualizar saldo e resgatar cupons

🌍 **Juntos por um planeta mais sustentável!** ♻️