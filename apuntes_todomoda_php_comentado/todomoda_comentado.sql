-- Crea la base de datos si no existe y selecciona utf8mb4 para aceptar tildes y ñ
CREATE DATABASE IF NOT EXISTS todomoda CHARACTER SET utf8mb4;
USE todomoda;

-- Borra las tablas si ya existían (primero las hijas con claves foráneas, luego las padre)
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

-- Tabla de usuarios (clientes y administradores)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY, -- Se numera solo: 1, 2, 3...
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE, -- UNIQUE evita correos repetidos
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL DEFAULT 'cliente' -- Por defecto se crean como 'cliente'
);

-- Tabla carrito: NO tiene AUTO_INCREMENT en id porque varios productos comparten el mismo id de carrito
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
    -- Clave primaria compuesta: identifica cada producto dentro de un carrito específico
    PRIMARY KEY (id, id_cliente, tabla_producto, id_producto),
    FOREIGN KEY (id_cliente) REFERENCES usuarios(id)
);

-- Tabla compras: guarda todos los ítems comprados juntos bajo el mismo id_compra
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
);

-- Stored Procedures (procedimientos almacenados) sencillos

DELIMITER $$

-- Procedimiento 1: Agrega un producto al carrito (si ya estaba, suma la cantidad; si no, lo inserta)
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
    DECLARE v_cantidad_actual INT DEFAULT 0;

    -- Busca si ese producto ya estaba en ese carrito
    SELECT cantidad INTO v_cantidad_actual
    FROM carrito
    WHERE id = p_id
      AND id_cliente = p_id_cliente
      AND tabla_producto = p_tabla_producto
      AND id_producto = p_id_producto;

    -- Si ya estaba, actualiza sumando la cantidad; si no, inserta una fila nueva
    IF v_cantidad_actual > 0 THEN
        UPDATE carrito
        SET cantidad = v_cantidad_actual + p_cantidad,
            fecha_agregado = NOW()
        WHERE id = p_id
          AND id_cliente = p_id_cliente
          AND tabla_producto = p_tabla_producto
          AND id_producto = p_id_producto;
    ELSE
        INSERT INTO carrito (id, id_cliente, tabla_producto, id_producto, nombre_producto, marca_detalle, precio_unitario, cantidad, fecha_agregado)
        VALUES (p_id, p_id_cliente, p_tabla_producto, p_id_producto, p_nombre_producto, p_marca_detalle, p_precio_unitario, p_cantidad, NOW());
    END IF;
END$$

-- Procedimiento 2: Confirma la compra pasando todo del carrito a 'compras' y vaciando 'carrito'
DROP PROCEDURE IF EXISTS sp_confirmar_compra$$
CREATE PROCEDURE sp_confirmar_compra(
    IN p_id_carrito INT,
    IN p_id_cliente INT
)
BEGIN
    DECLARE v_nueva_compra INT DEFAULT 1;

    -- Calcula el próximo número de compra (el máximo actual + 1)
    SELECT COALESCE(MAX(id_compra), 0) + 1
    INTO v_nueva_compra
    FROM compras;

    -- Copia todas las filas del carrito a la tabla compras con ese número de compra
    INSERT INTO compras (id_compra, id_cliente, tabla_producto, id_producto, nombre_producto, marca_detalle, precio_unitario, cantidad, subtotal, fecha_compra)
    SELECT v_nueva_compra, id_cliente, tabla_producto, id_producto, nombre_producto, marca_detalle, precio_unitario, cantidad, (precio_unitario * cantidad), NOW()
    FROM carrito
    WHERE id = p_id_carrito
      AND id_cliente = p_id_cliente;

    -- Borra esos productos del carrito
    DELETE FROM carrito
    WHERE id = p_id_carrito
      AND id_cliente = p_id_cliente;

    -- Devuelve el número de compra generado para que PHP lo reciba
    SELECT v_nueva_compra AS id_compra;
END$$

DELIMITER ;
