-- ==============================================
-- SCRIPT DE CONFIGURAÇÃO DO BANCO DE DADOS
-- Portal Premium de Viagens v2.0
-- ==============================================

-- 1. Criar tabela de Empresas
-- ============================
CREATE TABLE IF NOT EXISTS `empresas` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nome` VARCHAR(100) NOT NULL,
    `cidade` VARCHAR(50) NOT NULL,
    `clientes` INT DEFAULT 0,
    `preco_base` DECIMAL(10, 2) NOT NULL,
    `descricao` TEXT,
    `certificado` BOOLEAN DEFAULT 1,
    `data_criacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `data_atualizacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_cidade` (`cidade`),
    INDEX `idx_clientes` (`clientes`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Criar tabela de Transações
-- ===============================
CREATE TABLE IF NOT EXISTS `transacoes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT,
    `empresa_id` INT NOT NULL,
    `valor` DECIMAL(10, 2) NOT NULL,
    `data_transacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`empresa_id`) REFERENCES `empresas`(`id`) ON DELETE CASCADE,
    INDEX `idx_usuario` (`usuario_id`),
    INDEX `idx_empresa` (`empresa_id`),
    INDEX `idx_data` (`data_transacao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Criar tabela de Usuários (se ainda não existir)
-- ===================================================
CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nome` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `senha` VARCHAR(255) NOT NULL,
    `data_criacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Inserir Empresas de Exemplo
-- ========================================

-- Limpar dados anteriores (opcional - comentar se quiser manter dados)
-- TRUNCATE TABLE empresas;

-- Inserir empresas com dados iniciais
INSERT INTO `empresas` (`id`, `nome`, `cidade`, `clientes`, `preco_base`, `descricao`, `certificado`) VALUES
(1, 'Viagens Brasil Premium', 'Rio de Janeiro', 1250, 850.00, 'Especializada em pacotes para o Rio de Janeiro com tours profissionais e guias certificados', 1),
(2, 'Turismo Nordeste Elite', 'Recife', 1100, 750.00, 'Melhor custo-benefício para o Nordeste com pacotes personalizados', 1),
(3, 'Aventura Sul', 'Porto Alegre', 950, 800.00, 'Destinos incríveis no sul do Brasil com experiências inesquecíveis', 1),
(4, 'Viajando pelo Mundo', 'São Paulo', 1450, 920.00, 'Tours internacionais certificados com passagens aéreas incluídas', 1),
(5, 'Destinos Paradisíacos', 'Salvador', 880, 700.00, 'Praias e resorts de luxo com all-inclusive premium', 1),
(6, 'Ecoturismo Brasil', 'Manaus', 620, 550.00, 'Experiências únicas na Amazônia com preservação ambiental', 1),
(7, 'Roteiros Personalizados', 'Belo Horizonte', 740, 680.00, 'Pacotes sob medida para você com itinerários flexíveis', 1),
(8, 'Turismo Cultural', 'Ouro Preto', 580, 600.00, 'Histórico e cultural em cidades coloniais brasileiras', 1),
(9, 'Praia e Diversão', 'Fortaleza', 1020, 780.00, 'Praias e entretenimento com parques aquáticos e shows', 1),
(10, 'Internacional Tours', 'Brasília', 890, 950.00, 'Europa, Ásia e mais com roteiros temáticos internacionais', 1),
(11, 'Ecos Turismo', 'Belo Horizonte', 760, 650.00, 'Turismo sustentável e responsável em região montanhosa', 1),
(12, 'Viagem Total', 'Curitiba', 920, 700.00, 'Passagens aéreas + hospedagem + tours inclusos', 1),
(13, 'Dreams Travel', 'Brasília', 1100, 850.00, 'Sonho realizado com viagens de luxo e exclusivas', 1),
(14, 'Natureza Tours', 'Manaus', 540, 600.00, 'Aventura na selva com segurança profissional', 1),
(15, 'Resort Paradise', 'Salvador', 780, 720.00, 'Resort premium com tudo incluído', 1) ON DUPLICATE KEY UPDATE 
    `clientes` = VALUES(`clientes`),
    `preco_base` = VALUES(`preco_base`);

-- 5. Criar View para Ranking de Empresas
-- =========================================
CREATE OR REPLACE VIEW `vw_ranking_empresas` AS
SELECT 
    ROW_NUMBER() OVER (ORDER BY e.clientes DESC) AS `ranking`,
    e.`id`,
    e.`nome`,
    e.`cidade`,
    e.`clientes`,
    e.`preco_base`,
    COUNT(t.`id`) AS `total_vendas`,
    AVG(t.`valor`) AS `preco_medio`,
    e.`data_criacao`
FROM `empresas` e
LEFT JOIN `transacoes` t ON e.`id` = t.`empresa_id`
GROUP BY e.`id`
ORDER BY e.`clientes` DESC;

-- 6. Criar Índices para Otimização
-- ==================================
ALTER TABLE `empresas` ADD INDEX IF NOT EXISTS `idx_preco` (`preco_base`);
ALTER TABLE `empresas` ADD FULLTEXT INDEX IF NOT EXISTS `ft_nome` (`nome`);
ALTER TABLE `empresas` ADD FULLTEXT INDEX IF NOT EXISTS `ft_cidade` (`cidade`);

-- 7. Verificar dados inseridos
-- =============================
-- SELECT * FROM empresas ORDER BY clientes DESC;
-- SELECT * FROM vw_ranking_empresas;

-- ==============================================
-- FIM DO SCRIPT
-- ==============================================
