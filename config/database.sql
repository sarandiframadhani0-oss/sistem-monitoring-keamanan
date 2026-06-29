-- =====================================================
-- DATABASE SCHEMA
-- Sistem Deteksi Jarak dan Keamanan Ruangan
-- Menggunakan Sensor Ultrasonik Berbasis ESP32 dan Buzzer
-- =====================================================

CREATE DATABASE IF NOT EXISTS sistem_deteksi_jarak
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sistem_deteksi_jarak;

-- -----------------------------------------------------
-- Tabel sensor_data
-- Menyimpan data jarak dari sensor ultrasonik HC-SR04
-- status: 'aman' = jarak > 3cm | 'bahaya' = jarak <= 3cm
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS sensor_data (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    distance   FLOAT       NOT NULL,
    status     VARCHAR(20) NOT NULL DEFAULT 'aman',
    created_at TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabel device_control
-- Menyimpan perintah ON/OFF buzzer dari web dashboard
-- command_device: 'buzzer_on' atau 'buzzer_off'
-- status: 'pending' = belum dieksekusi | 'done' = sudah
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS device_control (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    command_device VARCHAR(50) NOT NULL,
    status         VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at     TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabel device_info
-- Informasi perangkat ESP32
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS device_info (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(50),
    firmware   VARCHAR(50),
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
