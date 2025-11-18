-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 12/11/2025 às 15:48
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `viagens_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `empresas`
--

CREATE TABLE `empresas` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cidade` varchar(50) NOT NULL,
  `clientes` int(11) DEFAULT 0,
  `preco_base` decimal(10,2) NOT NULL,
  `descricao` text DEFAULT NULL,
  `certificado` tinyint(1) DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `site_oficial` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `empresas`
--

INSERT INTO `empresas` (`id`, `nome`, `cidade`, `clientes`, `preco_base`, `descricao`, `certificado`, `data_criacao`, `data_atualizacao`, `site_oficial`) VALUES
(1, 'Viagens Brasil Premium', 'Rio de Janeiro', 1251, 850.00, 'Especializada em pacotes para o Rio de Janeiro com tours profissionais e guias certificados', 1, '2025-11-11 19:35:24', '2025-11-11 22:54:57', 'https://www.viagensbrasilpremium.com'),
(2, 'Turismo Nordeste Elite', 'Recife', 1102, 750.00, 'Melhor custo-benefício para o Nordeste com pacotes personalizados', 1, '2025-11-11 19:35:24', '2025-11-11 22:54:44', 'https://www.turismonordesteelite.com'),
(3, 'Aventura Sul', 'Porto Alegre', 951, 800.00, 'Destinos incríveis no sul do Brasil com experiências inesquecíveis', 1, '2025-11-11 19:35:24', '2025-11-11 22:54:27', 'https://www.aventurasul.com'),
(4, 'Viajando pelo Mundo', 'São Paulo', 1452, 920.00, 'Tours internacionais certificados com passagens aéreas incluídas', 1, '2025-11-11 19:35:24', '2025-11-11 22:54:50', 'https://www.viajandopelomundo.com'),
(5, 'Destinos Paradisíacos', 'Salvador', 880, 700.00, 'Praias e resorts de luxo com all-inclusive premium', 1, '2025-11-11 19:35:24', '2025-11-11 21:24:18', 'https://www.destinosparadisiacos.com'),
(6, 'Ecoturismo Brasil', 'Manaus', 620, 550.00, 'Experiências únicas na Amazônia com preservação ambiental', 1, '2025-11-11 19:35:24', '2025-11-11 21:24:18', 'https://www.ecoturismobrasil.com'),
(7, 'Roteiros Personalizados', 'Belo Horizonte', 740, 680.00, 'Pacotes sob medida para você com itinerários flexíveis', 1, '2025-11-11 19:35:24', '2025-11-11 21:24:18', 'https://www.roteirospersonalizados.com'),
(8, 'Turismo Cultural', 'Ouro Preto', 580, 600.00, 'Histórico e cultural em cidades coloniais brasileiras', 1, '2025-11-11 19:35:24', '2025-11-11 21:24:18', 'https://www.turismocultural.com'),
(9, 'Praia e Diversão', 'Fortaleza', 1021, 780.00, 'Praias e entretenimento com parques aquáticos e shows', 1, '2025-11-11 19:35:24', '2025-11-11 22:54:36', 'https://www.praiaediversao.com'),
(10, 'Internacional Tours', 'Brasília', 890, 950.00, 'Europa, Ásia e mais com roteiros temáticos internacionais', 1, '2025-11-11 19:35:24', '2025-11-11 21:24:18', 'https://www.internationaltours.com'),
(11, 'Ecos Turismo', 'Belo Horizonte', 760, 650.00, 'Turismo sustentável e responsável em região montanhosa', 1, '2025-11-11 19:35:24', '2025-11-11 19:35:24', NULL),
(12, 'Viagem Total', 'Curitiba', 920, 700.00, 'Passagens aéreas + hospedagem + tours inclusos', 1, '2025-11-11 19:35:24', '2025-11-11 19:35:24', NULL),
(13, 'Dreams Travel', 'Brasília', 1100, 850.00, 'Sonho realizado com viagens de luxo e exclusivas', 1, '2025-11-11 19:35:24', '2025-11-11 19:35:24', NULL),
(14, 'Natureza Tours', 'Manaus', 540, 600.00, 'Aventura na selva com segurança profissional', 1, '2025-11-11 19:35:24', '2025-11-11 19:35:24', NULL),
(15, 'Resort Paradise', 'Salvador', 780, 720.00, 'Resort premium com tudo incluído', 1, '2025-11-11 19:35:24', '2025-11-11 19:35:24', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `transacoes`
--

CREATE TABLE `transacoes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `empresa_id` int(11) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `data_transacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`) VALUES
(1, 'Lucas da conceição e silva', 'lcs586540@gmail.com', '$2y$10$YeCOPFibd5TDZv0Q4qVZCe8mF8PbOLoXsvfVUJRoQbLspoTF8wfgu');

-- --------------------------------------------------------

--
-- Estrutura stand-in para view `vw_ranking_empresas`
-- (Veja abaixo para a visão atual)
--
CREATE TABLE `vw_ranking_empresas` (
`ranking` bigint(21)
,`id` int(11)
,`nome` varchar(100)
,`cidade` varchar(50)
,`clientes` int(11)
,`preco_base` decimal(10,2)
,`total_vendas` bigint(21)
,`preco_medio` decimal(14,6)
,`data_criacao` timestamp
);

-- --------------------------------------------------------

--
-- Estrutura para view `vw_ranking_empresas`
--
DROP TABLE IF EXISTS `vw_ranking_empresas`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_ranking_empresas`  AS SELECT row_number() over ( order by `e`.`clientes` desc) AS `ranking`, `e`.`id` AS `id`, `e`.`nome` AS `nome`, `e`.`cidade` AS `cidade`, `e`.`clientes` AS `clientes`, `e`.`preco_base` AS `preco_base`, count(`t`.`id`) AS `total_vendas`, avg(`t`.`valor`) AS `preco_medio`, `e`.`data_criacao` AS `data_criacao` FROM (`empresas` `e` left join `transacoes` `t` on(`e`.`id` = `t`.`empresa_id`)) GROUP BY `e`.`id` ORDER BY `e`.`clientes` DESC ;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `empresas`
--
ALTER TABLE `empresas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cidade` (`cidade`),
  ADD KEY `idx_clientes` (`clientes`),
  ADD KEY `idx_preco` (`preco_base`);
ALTER TABLE `empresas` ADD FULLTEXT KEY `ft_nome` (`nome`);
ALTER TABLE `empresas` ADD FULLTEXT KEY `ft_cidade` (`cidade`);

--
-- Índices de tabela `transacoes`
--
ALTER TABLE `transacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario` (`usuario_id`),
  ADD KEY `idx_empresa` (`empresa_id`),
  ADD KEY `idx_data` (`data_transacao`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `empresas`
--
ALTER TABLE `empresas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `transacoes`
--
ALTER TABLE `transacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `transacoes`
--
ALTER TABLE `transacoes`
  ADD CONSTRAINT `transacoes_ibfk_1` FOREIGN KEY (`empresa_id`) REFERENCES `empresas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
