-- Migration: v35_create_api_clients_and_logs.sql
-- Description: Create API clients and request logs tables for external system integration (SIS, ERP, Payment Gateway)

CREATE TABLE IF NOT EXISTS api_clients (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    client_key VARCHAR(64) UNIQUE NOT NULL,
    secret_token VARCHAR(128) NOT NULL,
    ip_whitelist TEXT NULL,
    permissions JSONB DEFAULT '["read:admitted", "read:catalog"]'::jsonb,
    rate_limit_per_minute INT DEFAULT 120,
    is_active BOOLEAN DEFAULT TRUE,
    description TEXT NULL,
    last_used_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS api_logs (
    id BIGSERIAL PRIMARY KEY,
    client_id INT NULL REFERENCES api_clients(id) ON DELETE SET NULL,
    endpoint VARCHAR(255) NOT NULL,
    method VARCHAR(10) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    request_params JSONB NULL,
    response_code INT NOT NULL,
    duration_ms INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_api_logs_created_at ON api_logs(created_at DESC);
CREATE INDEX IF NOT EXISTS idx_api_logs_client_id ON api_logs(client_id);
CREATE INDEX IF NOT EXISTS idx_api_clients_key ON api_clients(client_key);

-- Add MSSV and class columns to ket_qua_trung_tuyen if not exists
DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='ket_qua_trung_tuyen' AND column_name='ma_sinh_vien') THEN
        ALTER TABLE ket_qua_trung_tuyen ADD COLUMN ma_sinh_vien VARCHAR(50) NULL;
    END IF;
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='ket_qua_trung_tuyen' AND column_name='lop_sinh_hoat') THEN
        ALTER TABLE ket_qua_trung_tuyen ADD COLUMN lop_sinh_hoat VARCHAR(50) NULL;
    END IF;
END $$;
