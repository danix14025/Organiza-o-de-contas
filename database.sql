CREATE DATABASE IF NOT EXISTS controle_gastos CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE controle_gastos;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categorias_padrao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

INSERT INTO categorias_padrao (nome) VALUES
('Alimentação'),
('Transporte'),
('Moradia'),
('Contas'),
('Lazer'),
('Saúde'),
('Educação'),
('Assinaturas'),
('Compras'),
('Investimentos');

CREATE TABLE IF NOT EXISTS categorias_personalizadas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS gastos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    categoria VARCHAR(120) NOT NULL,
    descricao VARCHAR(255),
    valor DECIMAL(10,2) NOT NULL,
    data_gasto DATE NOT NULL,
    parcelas_total INT DEFAULT 1,
    parcelas_restantes INT DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE IF NOT EXISTS parcelas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gasto_id INT NOT NULL,
    numero_parcela INT NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    data_vencimento DATE NOT NULL,
    pago TINYINT(1) DEFAULT 0,
    FOREIGN KEY (gasto_id) REFERENCES gastos(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS recuperacao_senha (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    codigo VARCHAR(6) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expirado TINYINT DEFAULT 0
);

-- Create an admin user (email admin@admin.com, password admin123)
INSERT INTO usuarios (nome, email, senha, is_admin)
VALUES ('Administrador', 'admin@admin.com', '$2y$10$8f7n31cE3mWd/TG6QH05FeUmm7sCkBz3FvIKp1hTRwZxqPzpJqcSO', 1);
