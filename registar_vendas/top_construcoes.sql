-- ============================================================
--  TOP CONSTRUÇÕES — Base de Dados
--  Versão actualizada com 4 tabelas:
--  clientes, produtos, vendas, item_venda
--
--  Como importar:
--  Opção 1 (phpMyAdmin): Clica em "Importar" e seleciona este ficheiro
--  Opção 2 (terminal):   mysql -u root -p < top_construcoes.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS `top_construcoes`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `top_construcoes`;

-- ------------------------------------------------------------
-- TABELA: clientes
-- Guarda os clientes — um cliente pode ter muitas vendas
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `clientes` (
  `id`   INT          NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- TABELA: produtos
-- Guarda os produtos com preço e stock
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `produtos` (
  `id`      INT           NOT NULL AUTO_INCREMENT,
  `nome`    VARCHAR(150)  NOT NULL,
  `preco`   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `estoque` INT           NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Produtos de exemplo (podes apagar depois)
INSERT INTO `produtos` (`nome`, `preco`, `estoque`) VALUES
('Cimento',        2500.00, 100),
('Tintas de água', 8000.00,  50),
('Tinta de óleo', 10000.00,  30),
('Varão',          8000.00, 200),
('Lâmpadas',        450.00,  80),
('Martelo',       12000.00,  25),
('Mosaico',        9500.00,  60);

-- ------------------------------------------------------------
-- TABELA: vendas
-- Guarda o cabeçalho da venda — ligada ao cliente
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `vendas` (
  `id`                 INT           NOT NULL AUTO_INCREMENT,
  `data`               DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total`              DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `forma_de_pagamento` VARCHAR(50)   NOT NULL DEFAULT '',
  `cliente_id`         INT           NOT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_venda_cliente`
    FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`)
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- TABELA: item_venda
-- Guarda os itens de cada venda — ligada a venda e produto
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `item_venda` (
  `id`         INT           NOT NULL AUTO_INCREMENT,
  `quantidade` INT           NOT NULL DEFAULT 1,
  `preco`      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `subtotal`   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `venda_id`   INT           NOT NULL,
  `produto_id` INT           NOT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_item_venda`
    FOREIGN KEY (`venda_id`) REFERENCES `vendas` (`id`)
    ON DELETE RESTRICT,
  CONSTRAINT `fk_item_produto`
    FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`)
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
--  NOTA SOBRE O LOGIN
--  Utilizador: Admin  |  Senha: 2204
-- ============================================================
