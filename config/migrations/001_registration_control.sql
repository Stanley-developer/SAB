-- Migration: Registration Control
-- Added: 2026-05-08
-- Purpose: Control user registration status

-- Site settings for registration control
CREATE TABLE site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(50) NOT NULL UNIQUE,
    `value` TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default registration status (true = open)
INSERT INTO site_settings (`key`, `value`) VALUES ('registration_open', '1');

CREATE INDEX idx_site_settings_key ON site_settings(`key`);