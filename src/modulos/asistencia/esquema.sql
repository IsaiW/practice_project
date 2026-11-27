USE erp9a;

CREATE TABLE IF NOT EXISTS asistencia (
    id_asistencia INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNSIGNED NOT NULL,
    tipo ENUM('ENTRADA','SALIDA') NOT NULL,
    fecha_hora DATETIME NOT NULL,
    INDEX idx_usuario_fecha (id_usuario, fecha_hora)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
