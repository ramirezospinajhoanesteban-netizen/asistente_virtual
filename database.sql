-- Base de datos para el sistema AVIS
CREATE DATABASE IF NOT EXISTS avis_db;
USE avis_db;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    rol ENUM('ADMIN', 'INSTRUCTOR', 'USER', 'INVITADO') NOT NULL DEFAULT 'INVITADO',
    estado TINYINT(1) DEFAULT 1, -- 1: Activo, 0: Inactivo
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar usuarios por defecto (La contraseña es '123456' para todos)
-- Hash generado con password_hash('123456', PASSWORD_DEFAULT)
-- Hash: $2y$10$LXdABqoEerERiZvP3.s7M.Z.8EPrLDTX4/GmHcTZkTmShgJ5C03D2
INSERT INTO users (nombre, usuario, contrasena, rol) VALUES 
('Administrador', 'admin', '$2y$10$LXdABqoEerERiZvP3.s7M.Z.8EPrLDTX4/GmHcTZkTmShgJ5C03D2', 'ADMIN'),
('Instructor Jefe', 'instructor', '$2y$10$LXdABqoEerERiZvP3.s7M.Z.8EPrLDTX4/GmHcTZkTmShgJ5C03D2', 'INSTRUCTOR'),
('Estudiante 1', 'user', '$2y$10$LXdABqoEerERiZvP3.s7M.Z.8EPrLDTX4/GmHcTZkTmShgJ5C03D2', 'USER'),
('Visitante', 'invitado', '$2y$10$LXdABqoEerERiZvP3.s7M.Z.8EPrLDTX4/GmHcTZkTmShgJ5C03D2', 'INVITADO')
ON DUPLICATE KEY UPDATE nombre=nombre;

-- Tabla de consultas (Chatbot)
CREATE TABLE IF NOT EXISTS consultas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    pregunta TEXT NOT NULL,
    respuesta TEXT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
