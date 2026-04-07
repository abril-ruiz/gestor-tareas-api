-- Crear la base de datos (si no existe)
CREATE DATABASE IF NOT EXISTS task_api 
DEFAULT CHARACTER SET utf8mb4 
DEFAULT COLLATE utf8mb4_unicode_ci;

-- Seleccionar la base de datos
USE task_api;

-- Crear la tabla de tareas
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    completed TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar datos de ejemplo
INSERT INTO tasks (title, description, completed) VALUES
('Aprender PHP', 'Estudiar los fundamentos de PHP', 1),
('Crear API REST', 'Desarrollar una API con CRUD completo', 0),
('Practicar PDO', 'Usar Prepared Statements para seguridad', 0);