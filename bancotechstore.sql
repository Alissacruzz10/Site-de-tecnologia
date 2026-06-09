CREATE DATABASE IF NOT EXISTS techstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techstore;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('admin', 'comum') DEFAULT 'comum',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    categoria VARCHAR(100),
    imagem VARCHAR(255),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefone VARCHAR(20),
    cep VARCHAR(10),
    endereco VARCHAR(200),
    numero VARCHAR(10),
    bairro VARCHAR(100),
    cidade VARCHAR(100),
    estado VARCHAR(2),
    forma_pagamento ENUM('cartao','boleto','pix') NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pendente','confirmado','cancelado') DEFAULT 'pendente',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS itens_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    produto_id INT NOT NULL,
    nome_produto VARCHAR(150) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE
);

INSERT INTO usuarios (nome, email, senha, perfil) VALUES
('Administrador', 'admin@techstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO produtos (nome, descricao, preco, categoria, imagem) VALUES
('Notebook Ultra', 'Notebook com processador i7, 16GB RAM e SSD 512GB', 4999.90, 'Notebooks', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400'),
('Smartphone X12', 'Tela AMOLED 6.5", câmera 108MP, bateria 5000mAh', 2799.90, 'Smartphones', 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400'),
('Fone Bluetooth Pro', 'Cancelamento de ruído ativo, 30h de bateria', 599.90, 'Acessórios', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400'),
('Monitor 27" 4K', 'Resolução 4K, painel IPS, 144Hz, HDR400', 3199.90, 'Monitores', 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=400'),
('Teclado Mecânico', 'Switch blue, RGB, layout ABNT2', 449.90, 'Periféricos', 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=400'),
('Mouse Gamer', 'DPI ajustável até 25600, 8 botões programáveis', 299.90, 'Periféricos', 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400');