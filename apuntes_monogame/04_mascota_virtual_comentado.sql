-- Base de datos normalizada para el proyecto Mascota Virtual (Firulais)
CREATE DATABASE IF NOT EXISTS mascota_virtual CHARACTER SET utf8mb4;
USE mascota_virtual;

-- 1. Tabla de jugadores
CREATE TABLE IF NOT EXISTS players (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabla de mascotas (relacionada con players mediante id_player)
CREATE TABLE IF NOT EXISTS pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_player INT NOT NULL,
    name VARCHAR(50) NOT NULL,
    hunger INT NOT NULL DEFAULT 80,
    energy INT NOT NULL DEFAULT 80,
    happiness INT NOT NULL DEFAULT 80,
    hygiene INT NOT NULL DEFAULT 80,
    health INT NOT NULL DEFAULT 80,
    FOREIGN KEY (id_player) REFERENCES players(id)
);

-- 3. Tabla de sesiones de juego
CREATE TABLE IF NOT EXISTS sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_player INT NOT NULL,
    started_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ended_at DATETIME NULL,
    FOREIGN KEY (id_player) REFERENCES players(id)
);

-- 4. Historial de acciones realizadas sobre la mascota (auditoría / log)
CREATE TABLE IF NOT EXISTS actions_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_player INT NOT NULL,
    id_pet INT NOT NULL,
    id_session INT NOT NULL,
    action_type VARCHAR(30) NOT NULL, -- 'ALIMENTAR', 'JUGAR', 'LIMPIAR', 'DORMIR'
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_player) REFERENCES players(id),
    FOREIGN KEY (id_pet) REFERENCES pets(id),
    FOREIGN KEY (id_session) REFERENCES sessions(id)
);

-- Datos iniciales de prueba
INSERT IGNORE INTO players (id, username) VALUES (1, 'Luciana');
INSERT IGNORE INTO pets (id, id_player, name) VALUES (1, 1, 'Firulais');
INSERT IGNORE INTO sessions (id, id_player) VALUES (1, 1);

-- Stored Procedures (Procedimientos Almacenados) con validación de límites 0..100

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_alimentar$$
CREATE PROCEDURE sp_alimentar(
    IN p_id_player INT,
    IN p_id_pet INT,
    IN p_id_session INT
)
BEGIN
    -- Actualiza las estadísticas evitando que superen 100 (LEAST) o bajen de 0 (GREATEST)
    UPDATE pets
    SET hunger    = LEAST(100, hunger + 20),
        happiness = LEAST(100, happiness + 5),
        hygiene   = GREATEST(0, hygiene - 5),
        health    = ROUND((LEAST(100, hunger + 20) + energy + LEAST(100, happiness + 5) + GREATEST(0, hygiene - 5)) / 4)
    WHERE id = p_id_pet AND id_player = p_id_player;

    -- Registra la acción en el historial actions_log
    INSERT INTO actions_log (id_player, id_pet, id_session, action_type, created_at)
    VALUES (p_id_player, p_id_pet, p_id_session, 'ALIMENTAR', NOW());
END$$

DROP PROCEDURE IF EXISTS sp_jugar$$
CREATE PROCEDURE sp_jugar(
    IN p_id_player INT,
    IN p_id_pet INT,
    IN p_id_session INT
)
BEGIN
    UPDATE pets
    SET happiness = LEAST(100, happiness + 20),
        energy    = GREATEST(0, energy - 15),
        hunger    = GREATEST(0, hunger - 10),
        hygiene   = GREATEST(0, hygiene - 10)
    WHERE id = p_id_pet AND id_player = p_id_player AND energy >= 15;

    INSERT INTO actions_log (id_player, id_pet, id_session, action_type, created_at)
    VALUES (p_id_player, p_id_pet, p_id_session, 'JUGAR', NOW());
END$$

DROP PROCEDURE IF EXISTS sp_limpiar$$
CREATE PROCEDURE sp_limpiar(
    IN p_id_player INT,
    IN p_id_pet INT,
    IN p_id_session INT
)
BEGIN
    UPDATE pets
    SET hygiene   = LEAST(100, hygiene + 30),
        happiness = LEAST(100, happiness + 5)
    WHERE id = p_id_pet AND id_player = p_id_player;

    INSERT INTO actions_log (id_player, id_pet, id_session, action_type, created_at)
    VALUES (p_id_player, p_id_pet, p_id_session, 'LIMPIAR', NOW());
END$$

DROP PROCEDURE IF EXISTS sp_dormir$$
CREATE PROCEDURE sp_dormir(
    IN p_id_player INT,
    IN p_id_pet INT,
    IN p_id_session INT
)
BEGIN
    UPDATE pets
    SET energy = LEAST(100, energy + 30),
        hunger = GREATEST(0, hunger - 10)
    WHERE id = p_id_pet AND id_player = p_id_player;

    INSERT INTO actions_log (id_player, id_pet, id_session, action_type, created_at)
    VALUES (p_id_player, p_id_pet, p_id_session, 'DORMIR', NOW());
END$$

DELIMITER ;
