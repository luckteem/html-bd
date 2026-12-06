<?php
include "requiere_sesion.php";

// Seguridad: si el usuario NO es administrador, detiene todo con die()
if (!$esAdmin) {
    die("Acceso denegado: solo los administradores pueden editar registros.");
}

// Diccionario que indica qué campos de texto tiene cada tabla editable
$tablasCatalogo = [
    "accesorios" => ["tipo", "color"],
    "seccion_infantil" => ["personaje", "producto"],
    "carteras_mochilas" => ["modelo"],
    "biyuteria" => ["producto", "material"],
    "accesorios_pelo" => ["producto"],
    "cinturones" => ["producto", "talle", "color"],
    "make_up" => ["producto"],
    "fragancia_kbeauty_selfcare" => ["categoria", "producto"],
    "papeleria_libro_giftcard" => ["producto", "uso_tipo"],
    "invierno_botellas_loncheras" => ["producto", "temporada"],
    "peluches_tazas" => ["producto", "personaje"],
    "etiquetas_caracteristicas" => ["hashtag"],
    "marcas_colaboracion" => ["marca", "coleccion"],
    "sugerencias_regalo" => ["para_quien", "idea"]
];

// Relaciona cada tabla de productos con su id_catalogo correspondiente
$subcategoriasConCatalogo = [
    "accesorios" => 1,
    "seccion_infantil" => 2,
    "carteras_mochilas" => 3,
    "biyuteria" => 4,
    "accesorios_pelo" => 5,
    "cinturones" => 6,
    "make_up" => 7,
    "fragancia_kbeauty_selfcare" => 8,
    "papeleria_libro_giftcard" => 9,
    "invierno_botellas_loncheras" => 10,
    "peluches_tazas" => 11
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";
    $tabla  = $_POST["tabla"] ?? "";
    $volver = $_POST["volver"] ?? "index.php";

    // array_key_exists() verifica que el nombre de tabla sea válido
    if (!array_key_exists($tabla, $tablasCatalogo)) {
        header("Location: index.php");
        exit;
    }

    $camposTexto = $tablasCatalogo[$tabla];
    $esSubcatProducto = array_key_exists($tabla, $subcategoriasConCatalogo);

    // 1. ELIMINAR REGISTRO (DELETE)
    if ($accion === "eliminar") {
        $id = (int)($_POST["id"] ?? 0);
        if ($id > 0) {
            mysqli_query($con, "DELETE FROM `$tabla` WHERE id = $id");
        }
        header("Location: " . $volver);
        exit;
    }

    // 2. CREAR NUEVO REGISTRO (INSERT)
    if ($accion === "agregar") {
        if ($esSubcatProducto) {
            $idCatalogo = $subcategoriasConCatalogo[$tabla];
            $idEtiqueta = (int)($_POST["id_etiqueta"] ?? 0);
            $etqSql = $idEtiqueta > 0 ? $idEtiqueta : "NULL";
            $precio = (int)($_POST["precio"] ?? 0);
            $stock = max(0, (int)($_POST["stock"] ?? 0));

            $cols = ["id_catalogo", "id_etiqueta"];
            $vals = [$idCatalogo, $etqSql];

            foreach ($camposTexto as $col) {
                $cols[] = "`$col`";
                $vals[] = "'" . mysqli_real_escape_string($con, trim($_POST[$col] ?? "")) . "'";
            }
            $cols[] = "precio";
            $cols[] = "stock";
            $vals[] = $precio;
            $vals[] = $stock;

            mysqli_query($con, "INSERT INTO `$tabla` (" . implode(", ", $cols) . ") VALUES (" . implode(", ", $vals) . ")");
        } else {
            // Tablas simples sin precio ni stock (etiquetas, marcas, regalos)
            $cols = [];
            $vals = [];
            foreach ($camposTexto as $col) {
                $cols[] = "`$col`";
                $vals[] = "'" . mysqli_real_escape_string($con, trim($_POST[$col] ?? "")) . "'";
            }
            mysqli_query($con, "INSERT INTO `$tabla` (" . implode(", ", $cols) . ") VALUES (" . implode(", ", $vals) . ")");
        }

        header("Location: " . $volver);
        exit;
    }

    // 3. ACTUALIZAR REGISTRO EXISTENTE (UPDATE)
    if ($accion === "editar") {
        $id = (int)($_POST["id"] ?? 0);
        if ($id > 0) {
            $sets = [];
            foreach ($camposTexto as $col) {
                $valEsc = mysqli_real_escape_string($con, trim($_POST[$col] ?? ""));
                $sets[] = "`$col` = '$valEsc'";
            }

            if ($esSubcatProducto) {
                $idEtiqueta = (int)($_POST["id_etiqueta"] ?? 0);
                $etqSql = $idEtiqueta > 0 ? $idEtiqueta : "NULL";
                $precio = (int)($_POST["precio"] ?? 0);
                $stock = max(0, (int)($_POST["stock"] ?? 0));

                $sets[] = "id_etiqueta = $etqSql";
                $sets[] = "precio = $precio";
                $sets[] = "stock = $stock";
            }

            mysqli_query($con, "UPDATE `$tabla` SET " . implode(", ", $sets) . " WHERE id = $id");
        }

        header("Location: " . $volver);
        exit;
    }
}

header("Location: index.php");
exit;
