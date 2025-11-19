-- =====================================================
-- PoolTracker - Schema Completo e Atualizado
-- Versão: 1.0 (Última)
-- Compatível com MySQL/MariaDB
-- =====================================================
-- Este script pode ser executado múltiplas vezes sem erros
-- Cria tabelas se não existirem e adiciona campos que faltam
-- =====================================================

-- =====================================================
-- 1. TABELA: pool_status
-- =====================================================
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

-- Inserir estado inicial (ignora se já existir)
INSERT IGNORE INTO pool_status (id, current_count, max_capacity, is_open, location_name, address, phone)
VALUES (1, 0, 120, 1, 'Piscina Municipal da Sobreposta', 'R. da Piscina 22, 4715-553 Sobreposta', '253 636 948');

-- =====================================================
-- 2. TABELA: daily_visitors
-- =====================================================
CREATE TABLE IF NOT EXISTS daily_visitors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    visit_date DATE NOT NULL,
    total_visitors INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_date (visit_date),
    INDEX idx_visit_date (visit_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 3. TABELA: workers
-- =====================================================
CREATE TABLE IF NOT EXISTS workers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    worker_id VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    role ENUM('nadador_salvador', 'bar', 'vigilante', 'bilheteira') NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 4. TABELA: active_workers
-- =====================================================
CREATE TABLE IF NOT EXISTS active_workers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    worker_id VARCHAR(50) NOT NULL,
    role ENUM('nadador_salvador', 'bar', 'vigilante', 'bilheteira') NOT NULL,
    start_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    end_time DATETIME NULL,
    FOREIGN KEY (worker_id) REFERENCES workers(worker_id) ON DELETE CASCADE,
    INDEX idx_worker_id (worker_id),
    INDEX idx_role (role),
    INDEX idx_start_time (start_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Adicionar coluna shift_type se não existir
SET @dbname = DATABASE();
SET @tablename = 'active_workers';
SET @columnname = 'shift_type';
SET @preparedStatement = (SELECT IF(
    (
        SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
        WHERE
            (TABLE_SCHEMA = @dbname)
            AND (TABLE_NAME = @tablename)
            AND (COLUMN_NAME = @columnname)
    ) > 0,
    'SELECT 1',
    CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' ENUM(\'manha\', \'tarde\') NULL AFTER role')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Adicionar índice idx_shift_type se não existir
SET @indexname = 'idx_shift_type';
SET @preparedStatement = (SELECT IF(
    (
        SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
        WHERE
            (TABLE_SCHEMA = @dbname)
            AND (TABLE_NAME = @tablename)
            AND (INDEX_NAME = @indexname)
    ) > 0,
    'SELECT 1',
    CONCAT('CREATE INDEX ', @indexname, ' ON ', @tablename, '(shift_type)')
));
PREPARE createIndexIfNotExists FROM @preparedStatement;
EXECUTE createIndexIfNotExists;
DEALLOCATE PREPARE createIndexIfNotExists;

-- =====================================================
-- 5. TABELA: cleanings
-- =====================================================
CREATE TABLE IF NOT EXISTS cleanings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cleaning_type ENUM('balnearios', 'wc') NOT NULL,
    cleaned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notes TEXT NULL,
    INDEX idx_cleaned_at (cleaned_at),
    INDEX idx_cleaning_type (cleaning_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 6. TABELA: water_quality
-- =====================================================
CREATE TABLE IF NOT EXISTS water_quality (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pool_type ENUM('criancas', 'adultos') NOT NULL,
    ph_level DECIMAL(4,2) NOT NULL,
    temperature DECIMAL(5,2) NOT NULL,
    measured_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notes TEXT NULL,
    INDEX idx_pool_type (pool_type),
    INDEX idx_measured_at (measured_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 7. TABELA: daily_reports
-- =====================================================
CREATE TABLE IF NOT EXISTS daily_reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_date DATE NOT NULL,
    total_visitors INT NOT NULL DEFAULT 0,
    max_occupancy INT NOT NULL DEFAULT 0,
    avg_occupancy DECIMAL(5,2) NULL,
    opening_time DATETIME NULL,
    closing_time DATETIME NOT NULL,
    water_quality_children JSON NULL,
    water_quality_adults JSON NULL,
    active_workers_count JSON NULL,
    cleaning_records JSON NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_report_date (report_date),
    INDEX idx_report_date (report_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 8. TABELA: shopping_list
-- =====================================================
CREATE TABLE IF NOT EXISTS shopping_list (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    category ENUM('bar', 'limpeza', 'qualidade') NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- FIM DO SCRIPT
-- =====================================================
-- Todas as tabelas foram criadas/verificadas
-- O campo shift_type foi adicionado à active_workers se não existir
-- Pode executar este script múltiplas vezes sem erros
-- =====================================================

