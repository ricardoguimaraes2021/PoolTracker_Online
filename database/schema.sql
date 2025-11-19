-- PoolTracker Database Schema
-- Compatível com MySQL/MariaDB

-- NOTA: Na Hostinger, a base de dados já está criada
-- Use: u758421840_pooltracker
-- Não é necessário executar CREATE DATABASE

-- USE u758421840_pooltracker; -- Descomente se necessário

-- Tabela principal para o estado da piscina
CREATE TABLE IF NOT EXISTS pool_status (
    id INT PRIMARY KEY AUTO_INCREMENT,
    current_count INT NOT NULL DEFAULT 0,
    max_capacity INT NOT NULL DEFAULT 120,
    is_open TINYINT(1) NOT NULL DEFAULT 1,
    last_updated DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    location_name VARCHAR(255) NOT NULL DEFAULT 'Piscina Municipal da Sobreposta',
    address VARCHAR(255) NOT NULL DEFAULT 'R. da Piscina 22, 4715-553 Sobreposta',
    phone VARCHAR(50) NOT NULL DEFAULT '253 636 948',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_is_open (is_open),
    INDEX idx_last_updated (last_updated)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir estado inicial
INSERT INTO pool_status (current_count, max_capacity, is_open, location_name, address, phone)
VALUES (0, 120, 1, 'Piscina Municipal da Sobreposta', 'R. da Piscina 22, 4715-553 Sobreposta', '253 636 948')
ON DUPLICATE KEY UPDATE id=id;

