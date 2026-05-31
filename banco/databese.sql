-- ==================== SISTEMA DE GESTÃO DE PRODUTOS ====================
-- Desenvolvido por: Ardiles Amando Diogo
-- Email: adiogo5@isced.ac.mz

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS gestao_db;
USE gestao_db;

-- ==================== TABELA DE PRODUTOS ====================
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    quantidade INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserir produtos de exemplo
INSERT INTO produtos (nome, descricao, preco, quantidade) VALUES
('Smartphone X', 'Tela 6.5", 128GB, Câmera 48MP', 1499.99, 15),
('Notebook Pro', 'Intel i5, 8GB RAM, SSD 256GB', 3499.99, 8),
('Fone Bluetooth', 'Cancelamento de ruído, bateria 20h', 199.90, 30),
('Mouse Gamer', 'RGB, 7 botões, 16000 DPI', 89.90, 25)
ON DUPLICATE KEY UPDATE id = id;

-- ==================== TABELA DE USUÁRIOS ====================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Usuário padrão (senha: 123456)
INSERT INTO usuarios (nome, email, senha) VALUES 
('Ardiles Amando Diogo', 'adiogo5@isced.ac.mz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE id = id;

-- ==================== VERIFICAR DADOS ====================
SELECT '✅ Banco de dados configurado com sucesso!' as Status;
SELECT COUNT(*) as Total_Produtos FROM produtos;
SELECT COUNT(*) as Total_Usuarios FROM usuarios;