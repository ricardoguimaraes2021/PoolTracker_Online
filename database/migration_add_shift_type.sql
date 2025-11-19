-- Migration: Adicionar campo shift_type à tabela active_workers
-- Execute este script se a tabela já existir

ALTER TABLE active_workers 
ADD COLUMN IF NOT EXISTS shift_type ENUM('manha', 'tarde') NULL AFTER role;

CREATE INDEX IF NOT EXISTS idx_shift_type ON active_workers(shift_type);

