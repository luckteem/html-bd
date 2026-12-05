-- ================================================================
-- CONSULTAS DE EJEMPLO
-- Se ejecutan en phpMyAdmin: elegí la base todomoda y andá a la pestaña "SQL".
-- Cada consulta se corta con punto y coma (;)
--
-- Palabras clave:
--   SELECT ... FROM  = "mostrame ... de la tabla ..."   (* = todas las columnas)
--   WHERE            = filtrar (solo las filas que cumplan la condición)
--   ORDER BY         = ordenar el resultado
--   COUNT(*)         = contar cuántas filas hay
--   JOIN             = unir dos tablas usando la clave foránea
-- ================================================================

USE todomoda;

-- Todo el catálogo general (una fila por subcategoría)
SELECT * FROM catalogo_general;

-- Todas las marcas de colaboración
SELECT * FROM marcas_colaboracion;

-- Todos los productos infantiles
SELECT * FROM seccion_infantil;

-- Productos de make up que cuestan menos de 5000
SELECT * FROM make_up WHERE precio < 5000;

-- Carteras y mochilas con stock (stock mayor a 0)
SELECT * FROM carteras_mochilas WHERE stock > 0;

-- Bijouterie hecha de acero (el texto va entre comillas simples)
SELECT * FROM biyuteria WHERE material = 'Acero';

-- Hashtags ordenados de la A a la Z
SELECT * FROM etiquetas_caracteristicas ORDER BY hashtag;

-- Marcas ordenadas alfabéticamente
SELECT * FROM marcas_colaboracion ORDER BY marca;

-- Solo dos columnas (producto y precio) de make up, ordenado del más barato al más caro
SELECT producto, precio FROM make_up ORDER BY precio;

-- Productos infantiles del personaje Stitch
SELECT * FROM seccion_infantil WHERE personaje = 'Stitch';

-- Peluches y tazas de Hello Kitty
SELECT * FROM peluches_tazas WHERE personaje = 'Hello Kitty';

-- Cuántas marcas de colaboración hay en total
SELECT COUNT(*) FROM marcas_colaboracion;

-- Cuántos productos infantiles hay en total
SELECT COUNT(*) FROM seccion_infantil;

-- Los usuarios registrados (sin mostrar la contraseña)
SELECT id, nombre, email FROM usuarios;

-- ---------------- Consultas con JOIN (unir tablas por las claves foráneas) ----------------

-- Une biyuteria con catalogo_general para mostrar el nombre de la subcategoría junto a cada producto.
-- "b" y "c" son apodos cortos para escribir menos. ON dice cuál columna une las dos tablas
SELECT c.subcategoria, b.producto, b.precio
FROM biyuteria b
INNER JOIN catalogo_general c ON b.id_catalogo = c.id;

-- Une biyuteria con etiquetas_caracteristicas para mostrar el hashtag de cada producto
SELECT b.producto, b.precio, e.hashtag
FROM biyuteria b
INNER JOIN etiquetas_caracteristicas e ON b.id_etiqueta = e.id;

-- Accesorios de pelo agotados (stock igual a 0)
SELECT a.producto, a.precio, a.stock
FROM accesorios_pelo a
WHERE a.stock = 0;

-- Productos de make up que tienen el hashtag #Coquette (une con etiquetas y filtra con WHERE)
SELECT m.producto, m.precio
FROM make_up m
INNER JOIN etiquetas_caracteristicas e ON m.id_etiqueta = e.id
WHERE e.hashtag = '#Coquette';
