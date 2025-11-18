-- Script de atualização do banco de dados para o novo sistema

-- Tabela de Empresas (se não existir, criar)
CREATE TABLE IF NOT EXISTS empresas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cidade VARCHAR(50) NOT NULL,
    clientes INT DEFAULT 0,
    preco_base DECIMAL(10, 2) NOT NULL,
    site_oficial VARCHAR(255) DEFAULT NULL,
    descricao TEXT,
    certificado BOOLEAN DEFAULT 1,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de Transações
CREATE TABLE IF NOT EXISTS transacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    empresa_id INT NOT NULL,
    valor DECIMAL(10, 2) NOT NULL,
    data_transacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id)
);

-- Tabela de Usuários (se não existir)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Dados de exemplo - Empresas mais populares
INSERT IGNORE INTO empresas (id, nome, cidade, clientes, preco_base, descricao) VALUES
(1, 'Viagens Brasil Premium', 'Rio de Janeiro', 1250, 850.00, 'Especializada em pacotes para o Rio de Janeiro'),
(2, 'Turismo Nordeste Elite', 'Recife', 1100, 750.00, 'Melhor custo-benefício para o Nordeste'),
(3, 'Aventura Sul', 'Porto Alegre', 950, 800.00, 'Destinos incríveis no sul do Brasil'),
(4, 'Viajando pelo Mundo', 'São Paulo', 1450, 920.00, 'Tours internacionais certificados'),
(5, 'Destinos Paradisíacos', 'Salvador', 880, 700.00, 'Praias e resorts de luxo'),
(6, 'Ecoturismo Brasil', 'Manaus', 620, 550.00, 'Experiências na Amazônia'),
(7, 'Roteiros Personalizados', 'Belo Horizonte', 740, 680.00, 'Pacotes sob medida para você'),
(8, 'Turismo Cultural', 'Ouro Preto', 580, 600.00, 'Histórico e cultural'),
(9, 'Praia e Diversão', 'Fortaleza', 1020, 780.00, 'Praias e entretenimento'),
(10, 'Internacional Tours', 'Brasília', 890, 950.00, 'Europa, Ásia e mais');

-- Se estiver atualizando um banco já existente: adiciona a coluna site_oficial caso não exista
-- Nota: ALTER ... ADD COLUMN IF NOT EXISTS requer MySQL 8+. Se sua versão for anterior, rode manualmente:
-- ALTER TABLE empresas ADD COLUMN site_oficial VARCHAR(255) DEFAULT NULL;

ALTER TABLE empresas ADD COLUMN IF NOT EXISTS site_oficial VARCHAR(255) DEFAULT NULL;

-- Exemplos de URLs oficiais para as empresas de exemplo (ajuste conforme necessário)
UPDATE empresas SET site_oficial = 'https://www.viagensbrasilpremium.com' WHERE id = 1;
UPDATE empresas SET site_oficial = 'https://www.turismonordesteelite.com' WHERE id = 2;
UPDATE empresas SET site_oficial = 'https://www.aventurasul.com' WHERE id = 3;
UPDATE empresas SET site_oficial = 'https://www.viajandopelomundo.com' WHERE id = 4;
UPDATE empresas SET site_oficial = 'https://www.destinosparadisiacos.com' WHERE id = 5;
UPDATE empresas SET site_oficial = 'https://www.ecoturismobrasil.com' WHERE id = 6;
UPDATE empresas SET site_oficial = 'https://www.roteirospersonalizados.com' WHERE id = 7;
UPDATE empresas SET site_oficial = 'https://www.turismocultural.com' WHERE id = 8;
UPDATE empresas SET site_oficial = 'https://www.praiaediversao.com' WHERE id = 9;
UPDATE empresas SET site_oficial = 'https://www.internationaltours.com' WHERE id = 10;

-- Instruções rápidas (Windows/XAMPP):
-- 1) Coloque este arquivo em c:\xampp\htdocs\LCSVG\atualizar_banco.sql
-- 2) No terminal PowerShell execute, por exemplo:
--    cd c:\xampp\htdocs\LCSVG; mysql -u root -p viagens_db < atualizar_banco.sql
-- Ou importe via phpMyAdmin: abra o banco 'viagens_db' e importe este arquivo.
