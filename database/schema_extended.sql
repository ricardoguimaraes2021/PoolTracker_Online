-- Schema Estendido - PoolTracker
-- Execute este script após o schema.sql inicial

-- Tabela de registo diário de visitantes
CREATE TABLE IF NOT EXISTS daily_visitors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    visit_date DATE NOT NULL,
    total_visitors INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_date (visit_date),
    INDEX idx_visit_date (visit_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de trabalhadores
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

-- Tabela de trabalhadores ativos (turno atual)
CREATE TABLE IF NOT EXISTS active_workers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    worker_id VARCHAR(50) NOT NULL,
    role ENUM('nadador_salvador', 'bar', 'vigilante', 'bilheteira') NOT NULL,
    shift_type ENUM('manha', 'tarde') NULL,
    start_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    end_time DATETIME NULL,
    FOREIGN KEY (worker_id) REFERENCES workers(worker_id) ON DELETE CASCADE,
    INDEX idx_worker_id (worker_id),
    INDEX idx_role (role),
    INDEX idx_shift_type (shift_type),
    INDEX idx_start_time (start_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de limpezas (balneários e WC)
CREATE TABLE IF NOT EXISTS cleanings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cleaning_type ENUM('balnearios', 'wc') NOT NULL,
    cleaned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notes TEXT NULL,
    INDEX idx_cleaned_at (cleaned_at),
    INDEX idx_cleaning_type (cleaning_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de métricas de qualidade da água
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

-- Tabela de relatórios diários (gerados ao fechar)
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

-- Tabela de lista de compras
CREATE TABLE IF NOT EXISTS shopping_list (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    category ENUM('bar', 'limpeza', 'qualidade') NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir dados iniciais de exemplo (opcional)
-- INSERT INTO workers (worker_id, name, role) VALUES
-- ('NS001', 'João Silva', 'nadador_salvador'),
-- ('VIG001', 'Maria Santos', 'vigilante'),
-- ('BAR001', 'Pedro Costa', 'bar'),
-- ('BIL001', 'Ana Oliveira', 'bilheteira');

