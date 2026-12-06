-- Base de datos TODOMODA - Nivel Principiante
-- Estructura pedida por el profesor:
--   Tabla carrito (sin id autoincremental):
--     id = 1, id_cliente = 4, id_producto = 2
--     id = 1, id_cliente = 4, id_producto = 4
--     id = 1, id_cliente = 4, id_producto = 8
--   Tabla compras (guarda los productos comprados con el mismo id de carrito/compra):
--     id_compra = 1, id_cliente = 4, id_producto = 2 ...
--     id_compra = 1, id_cliente = 4, id_producto = 4 ...

CREATE DATABASE IF NOT EXISTS todomoda CHARACTER SET utf8mb4;
USE todomoda;

DROP VIEW IF EXISTS vista_resumen_usuarios;
DROP VIEW IF EXISTS vista_compras_usuarios;
DROP VIEW IF EXISTS vista_carrito_usuarios;

DROP TABLE IF EXISTS detalle_compra;
DROP TABLE IF EXISTS compras;
DROP TABLE IF EXISTS carrito;
DROP TABLE IF EXISTS accesorios;
DROP TABLE IF EXISTS seccion_infantil;
DROP TABLE IF EXISTS carteras_mochilas;
DROP TABLE IF EXISTS biyuteria;
DROP TABLE IF EXISTS accesorios_pelo;
DROP TABLE IF EXISTS cinturones;
DROP TABLE IF EXISTS make_up;
DROP TABLE IF EXISTS fragancia_kbeauty_selfcare;
DROP TABLE IF EXISTS papeleria_libro_giftcard;
DROP TABLE IF EXISTS invierno_botellas_loncheras;
DROP TABLE IF EXISTS peluches_tazas;
DROP TABLE IF EXISTS catalogo_general;
DROP TABLE IF EXISTS etiquetas_caracteristicas;
DROP TABLE IF EXISTS marcas_colaboracion;
DROP TABLE IF EXISTS sugerencias_regalo;
DROP TABLE IF EXISTS usuarios;

-- ---------- Tablas padre ----------

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL DEFAULT 'cliente'
) ENGINE=InnoDB;

CREATE TABLE catalogo_general (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subcategoria VARCHAR(100),
    archivo VARCHAR(100)
) ENGINE=InnoDB;

CREATE TABLE etiquetas_caracteristicas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hashtag VARCHAR(50)
) ENGINE=InnoDB;

CREATE TABLE marcas_colaboracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marca VARCHAR(100),
    coleccion VARCHAR(100)
) ENGINE=InnoDB;

CREATE TABLE sugerencias_regalo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    para_quien VARCHAR(100),
    idea VARCHAR(100)
) ENGINE=InnoDB;

-- ---------- Subcatálogos ----------

CREATE TABLE accesorios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    tipo VARCHAR(100),
    color VARCHAR(50),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
) ENGINE=InnoDB;

CREATE TABLE seccion_infantil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    personaje VARCHAR(100),
    producto VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
) ENGINE=InnoDB;

CREATE TABLE carteras_mochilas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    modelo VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
) ENGINE=InnoDB;

CREATE TABLE biyuteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    material VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
) ENGINE=InnoDB;

CREATE TABLE accesorios_pelo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
) ENGINE=InnoDB;

CREATE TABLE cinturones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    talle VARCHAR(10),
    color VARCHAR(50),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
) ENGINE=InnoDB;

CREATE TABLE make_up (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
) ENGINE=InnoDB;

CREATE TABLE fragancia_kbeauty_selfcare (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    categoria VARCHAR(100),
    producto VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
) ENGINE=InnoDB;

CREATE TABLE papeleria_libro_giftcard (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    uso_tipo VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
) ENGINE=InnoDB;

CREATE TABLE invierno_botellas_loncheras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    temporada VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
) ENGINE=InnoDB;

CREATE TABLE peluches_tazas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    personaje VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
) ENGINE=InnoDB;

-- ---------- TABLA CARRITO (SIN id autoincremental, exactamente como el ejemplo del profe) ----------
-- Ejemplo de filas:
--   id = 1, id_cliente = 4, id_producto = 2
--   id = 1, id_cliente = 4, id_producto = 4
--   id = 1, id_cliente = 4, id_producto = 8
CREATE TABLE carrito (
    id INT NOT NULL,
    id_cliente INT NOT NULL,
    tabla_producto VARCHAR(60) NOT NULL,
    id_producto INT NOT NULL,
    nombre_producto VARCHAR(150) NOT NULL,
    marca_detalle VARCHAR(100) NOT NULL,
    precio_unitario INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    fecha_agregado DATETIME NOT NULL,
    PRIMARY KEY (id, id_cliente, tabla_producto, id_producto),
    FOREIGN KEY (id_cliente) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- ---------- TABLA COMPRAS (guarda todas las filas compradas con el mismo id_compra) ----------
-- Ejemplo de filas cuando compra todo el carrito 1:
--   id_compra = 1, id_cliente = 4, id_producto = 2 ...
--   id_compra = 1, id_cliente = 4, id_producto = 4 ...
--   id_compra = 1, id_cliente = 4, id_producto = 8 ...
CREATE TABLE compras (
    id_compra INT NOT NULL,
    id_cliente INT NOT NULL,
    tabla_producto VARCHAR(60) NOT NULL,
    id_producto INT NOT NULL,
    nombre_producto VARCHAR(150) NOT NULL,
    marca_detalle VARCHAR(100) NOT NULL,
    precio_unitario INT NOT NULL,
    cantidad INT NOT NULL,
    subtotal INT NOT NULL,
    fecha_compra DATETIME NOT NULL,
    PRIMARY KEY (id_compra, id_cliente, tabla_producto, id_producto),
    FOREIGN KEY (id_cliente) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- ---------- Datos: usuarios ----------
INSERT INTO usuarios (nombre, email, password, rol) VALUES
    ('Cliente Demo', 'cliente@todomoda.com', 'cliente123', 'cliente'),
    ('Admin TODOMODA', 'admin@todomoda.com', 'admin123', 'admin'),
    ('Maria', 'maria@todomoda.com', 'maria123', 'cliente');

-- ---------- Datos: tablas padre ----------

INSERT INTO catalogo_general (subcategoria, archivo) VALUES
    ('Accesorios', 'accesorios.php'),
    ('Sección Infantil', 'seccion_infantil.php'),
    ('Carteras y Mochilas', 'carteras_mochilas.php'),
    ('Biyutería', 'biyuteria.php'),
    ('Accesorios de Pelo', 'accesorios_pelo.php'),
    ('Cinturones', 'cinturones.php'),
    ('Make Up', 'make_up.php'),
    ('Fragancia, K-Beauty y Self-Care', 'fragancia_kbeauty_selfcare.php'),
    ('Papelería, Libros y Gift Card', 'papeleria_libro_giftcard.php'),
    ('Invierno, Botellas y Loncheras', 'invierno_botellas_loncheras.php'),
    ('Peluches y Tazas', 'peluches_tazas.php');

INSERT INTO etiquetas_caracteristicas (hashtag) VALUES
    ('#Y2K'),
    ('#Coquette'),
    ('#Soft Girl'),
    ('#Kawaii'),
    ('#Aesthetic'),
    ('#Minimalista'),
    ('#Regalo'),
    ('#Escuela');

INSERT INTO marcas_colaboracion (marca, coleccion) VALUES
    ('Kitty', 'Hello Kitty'),
    ('Disney', 'Princesas'),
    ('Stitch', 'Lilo y Stitch'),
    ('Miffy', 'Miffy Friends'),
    ('Cinnamoroll', 'Sanrio'),
    ('Kuromi', 'Sanrio'),
    ('My Melody', 'Sanrio');

INSERT INTO sugerencias_regalo (para_quien, idea) VALUES
    ('Amiga', 'Kit Make Up'),
    ('Hermana', 'Peluches'),
    ('Mamá', 'Crema de manos'),
    ('Prima', 'Gift Card'),
    ('Mejor amiga', 'Set de anillos');

-- ---------- Datos: subcatálogos ----------

INSERT INTO accesorios (id_catalogo, id_etiqueta, tipo, color, precio, stock) VALUES
    (1, 5, 'Cinturón', 'Negro', 4500, 12),
    (1, 2, 'Vincha', 'Rosa', 2500, 20),
    (1, 1, 'Lentes de sol', 'Rosa', 6000, 8),
    (1, 6, 'Gorra', 'Beige', 7000, 10),
    (1, 3, 'Pañuelo', 'Blanco', 3000, 15),
    (1, 4, 'Llavero', 'Celeste', 1800, 30),
    (1, 5, 'Paraguas', 'Transparente', 9000, 0);

INSERT INTO seccion_infantil (id_catalogo, id_etiqueta, personaje, producto, precio, stock) VALUES
    (2, 4, 'Stitch', 'Mochila', 18000, 6),
    (2, 4, 'Cinnamoroll', 'Cartuchera', 6500, 14),
    (2, 3, 'Miffy', 'Taza', 5000, 10),
    (2, 4, 'Stitch', 'Cartuchera', 6500, 9),
    (2, 2, 'Hello Kitty', 'Botella', 8500, 12),
    (2, 3, 'My Melody', 'Mochila', 17500, 4),
    (2, 4, 'Kuromi', 'Cuaderno', 4200, 25),
    (2, 8, 'Cinnamoroll', 'Set de stickers', 2200, 0);

INSERT INTO carteras_mochilas (id_catalogo, id_etiqueta, modelo, precio, stock) VALUES
    (3, 6, 'Cartera Tote', 15000, 7),
    (3, 8, 'Mochila Escolar', 22000, 10),
    (3, 5, 'Bandolera Mini', 12000, 9),
    (3, 1, 'Riñonera', 9500, 6),
    (3, 2, 'Cartera Matelassé', 17500, 0),
    (3, 3, 'Mochila Transparente', 19000, 5),
    (3, 5, 'Cartera Baguette', 16000, 8);

INSERT INTO biyuteria (id_catalogo, id_etiqueta, producto, material, precio, stock) VALUES
    (4, 5, 'Aros', 'Acero', 3500, 25),
    (4, 2, 'Collares', 'Perlas', 4800, 15),
    (4, 5, 'Pulsera', 'Acero', 3200, 18),
    (4, 6, 'Anillo', 'Plata', 5500, 10),
    (4, 2, 'Aros', 'Perlas', 3900, 20),
    (4, 1, 'Collar Corazón', 'Acero', 4200, 12),
    (4, 3, 'Tobillera', 'Dorado', 2800, 0),
    (4, 4, 'Set de anillos', 'Plateado', 4600, 16);

INSERT INTO accesorios_pelo (id_catalogo, id_etiqueta, producto, precio, stock) VALUES
    (5, 5, 'Hebillas', 2000, 40),
    (5, 2, 'Vinchas', 2500, 22),
    (5, 4, 'Colitas', 1200, 60),
    (5, 2, 'Scrunchie de seda', 1800, 30),
    (5, 1, 'Pinza mariposa', 2200, 35),
    (5, 3, 'Cinta con lazo', 1500, 28),
    (5, 2, 'Hebilla de perlas', 2600, 0),
    (5, 4, 'Set de broches', 2900, 18);

INSERT INTO cinturones (id_catalogo, id_etiqueta, producto, talle, color, precio, stock) VALUES
    (6, 5, 'Cinturón clásico', 'S', 'Negro', 4500, 10),
    (6, 6, 'Cinturón clásico', 'M', 'Beige', 4500, 12),
    (6, 5, 'Cinturón clásico', 'L', 'Negro', 4800, 8),
    (6, 2, 'Cinturón con moño', 'S', 'Rosa', 5200, 6),
    (6, 1, 'Cinturón cadena', 'M', 'Plateado', 5800, 9),
    (6, 6, 'Cinturón trenzado', 'M', 'Marrón', 5000, 0),
    (6, 3, 'Cinturón fino', 'L', 'Blanco', 4200, 7);

INSERT INTO make_up (id_catalogo, id_etiqueta, producto, precio, stock) VALUES
    (7, 2, 'Labial', 4500, 20),
    (7, 3, 'Rubor', 5000, 14),
    (7, 4, 'Brillo labial', 3200, 25),
    (7, 5, 'Delineador', 3800, 18),
    (7, 1, 'Máscara de pestañas', 4900, 16),
    (7, 3, 'Paleta de sombras', 6500, 9),
    (7, 6, 'Iluminador', 5400, 0),
    (7, 7, 'Kit Make Up', 12000, 5);

INSERT INTO fragancia_kbeauty_selfcare (id_catalogo, id_etiqueta, categoria, producto, precio, stock) VALUES
    (8, 3, 'Fragancia', 'Body Splash', 7500, 15),
    (8, 4, 'K-Beauty', 'Mascarilla', 2800, 40),
    (8, 3, 'Self-Care', 'Crema de manos', 3600, 22),
    (8, 2, 'Fragancia', 'Perfume Vainilla', 14000, 6),
    (8, 4, 'K-Beauty', 'Sérum facial', 9800, 10),
    (8, 3, 'Self-Care', 'Exfoliante labial', 3200, 17),
    (8, 5, 'Fragancia', 'Bruma corporal', 6900, 0),
    (8, 4, 'K-Beauty', 'Parches para ojos', 4500, 24);

INSERT INTO papeleria_libro_giftcard (id_catalogo, id_etiqueta, producto, uso_tipo, precio, stock) VALUES
    (9, 4, 'Libro para colorear', 'Infantil', 4800, 14),
    (9, 8, 'Papelería Kitty', 'Escuela', 3500, 30),
    (9, 7, 'Gift Card', 'Regalo', 10000, 100),
    (9, 8, 'Cuaderno espiralado', 'Escuela', 3900, 26),
    (9, 5, 'Agenda 2027', 'Oficina', 8500, 11),
    (9, 4, 'Set de lapiceras', 'Escuela', 2900, 35),
    (9, 7, 'Gift Card', 'Regalo', 20000, 100),
    (9, 1, 'Stickers holográficos', 'Hobby', 1500, 0);

INSERT INTO invierno_botellas_loncheras (id_catalogo, id_etiqueta, producto, temporada, precio, stock) VALUES
    (10, 6, 'Bufanda', 'Invierno', 8500, 12),
    (10, 6, 'Botella térmica', 'Todo el año', 11000, 16),
    (10, 4, 'Lonchera Stitch', 'Escuela', 13500, 7),
    (10, 2, 'Gorro de lana', 'Invierno', 6200, 10),
    (10, 3, 'Guantes de lana', 'Invierno', 4800, 0),
    (10, 4, 'Botella Hello Kitty', 'Todo el año', 9800, 13),
    (10, 4, 'Lonchera Miffy', 'Escuela', 13500, 5),
    (10, 5, 'Medias térmicas', 'Invierno', 3900, 21);

INSERT INTO peluches_tazas (id_catalogo, id_etiqueta, producto, personaje, precio, stock) VALUES
    (11, 4, 'Peluche', 'Cinnamoroll', 12500, 8),
    (11, 2, 'Taza', 'Hello Kitty', 6800, 15),
    (11, 3, 'Vaso térmico', 'Miffy', 9500, 9),
    (11, 4, 'Peluche', 'Stitch', 14500, 6),
    (11, 4, 'Taza', 'Kuromi', 6800, 0),
    (11, 2, 'Peluche', 'Hello Kitty', 13500, 10),
    (11, 4, 'Taza', 'Stitch', 6800, 12),
    (11, 3, 'Peluche', 'My Melody', 12800, 7);

-- ---------- STORED PROCEDURES SENCILLOS ----------

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_agregar_al_carrito$$
CREATE PROCEDURE sp_agregar_al_carrito(
    IN p_id INT,
    IN p_id_cliente INT,
    IN p_tabla_producto VARCHAR(60),
    IN p_id_producto INT,
    IN p_nombre_producto VARCHAR(150),
    IN p_marca_detalle VARCHAR(100),
    IN p_precio_unitario INT,
    IN p_cantidad INT
)
BEGIN
    INSERT INTO carrito (
        id,
        id_cliente,
        tabla_producto,
        id_producto,
        nombre_producto,
        marca_detalle,
        precio_unitario,
        cantidad,
        fecha_agregado
    )
    VALUES (
        p_id,
        p_id_cliente,
        p_tabla_producto,
        p_id_producto,
        p_nombre_producto,
        p_marca_detalle,
        p_precio_unitario,
        p_cantidad,
        NOW()
    )
    ON DUPLICATE KEY UPDATE
        cantidad = cantidad + p_cantidad,
        fecha_agregado = NOW();
END$$

DROP PROCEDURE IF EXISTS sp_confirmar_compra$$
CREATE PROCEDURE sp_confirmar_compra(
    IN p_id_carrito INT,
    IN p_id_cliente INT
)
BEGIN
    DECLARE v_nueva_compra INT DEFAULT 1;

    -- 1. Calculamos el siguiente número de compra (1, 2, 3...)
    SELECT COALESCE(MAX(id_compra), 0) + 1
    INTO v_nueva_compra
    FROM compras;

    -- 2. Copiamos todos los productos del carrito a la tabla compras con el mismo id_compra
    INSERT INTO compras (
        id_compra,
        id_cliente,
        tabla_producto,
        id_producto,
        nombre_producto,
        marca_detalle,
        precio_unitario,
        cantidad,
        subtotal,
        fecha_compra
    )
    SELECT
        v_nueva_compra,
        id_cliente,
        tabla_producto,
        id_producto,
        nombre_producto,
        marca_detalle,
        precio_unitario,
        cantidad,
        (precio_unitario * cantidad),
        NOW()
    FROM carrito
    WHERE id = p_id_carrito
      AND id_cliente = p_id_cliente;

    -- 3. Vaciamos el carrito del cliente
    DELETE FROM carrito
    WHERE id = p_id_carrito
      AND id_cliente = p_id_cliente;

    SELECT v_nueva_compra AS id_compra;
END$$

DELIMITER ;

-- ---------- VISTAS SENCILLAS ----------

CREATE VIEW vista_carrito_usuarios AS
SELECT
    c.id,
    c.id_cliente,
    u.nombre AS usuario,
    u.email,
    c.tabla_producto,
    c.id_producto,
    c.nombre_producto,
    c.marca_detalle,
    c.precio_unitario,
    c.cantidad,
    (c.precio_unitario * c.cantidad) AS subtotal,
    c.fecha_agregado
FROM carrito c
JOIN usuarios u ON u.id = c.id_cliente;

CREATE VIEW vista_compras_usuarios AS
SELECT
    co.id_compra,
    co.id_cliente,
    u.nombre AS usuario,
    u.email,
    co.tabla_producto,
    co.id_producto,
    co.nombre_producto,
    co.marca_detalle,
    co.precio_unitario,
    co.cantidad,
    co.subtotal,
    co.fecha_compra
FROM compras co
JOIN usuarios u ON u.id = co.id_cliente;

CREATE VIEW vista_resumen_usuarios AS
SELECT
    u.id AS id_usuario,
    u.nombre,
    u.email,
    u.rol,
    COALESCE((SELECT SUM(c.cantidad) FROM carrito c WHERE c.id_cliente = u.id), 0) AS items_en_carrito,
    COALESCE((SELECT COUNT(DISTINCT co.id_compra) FROM compras co WHERE co.id_cliente = u.id), 0) AS compras_realizadas,
    COALESCE((SELECT SUM(co.subtotal) FROM compras co WHERE co.id_cliente = u.id), 0) AS total_gastado
FROM usuarios u;
