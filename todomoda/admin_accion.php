<?php
include "sesion_usuario.php";

// Bloqueo estricto: si no está logueado como administrador, se rechaza inmediatamente
if (!$esAdmin) {
    http_response_code(403);
    die("Acceso denegado: solo los administradores pueden agregar, modificar o eliminar registros.");
}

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
    $tabla = $_POST["tabla"] ?? "";
    $volver = $_POST["volver"] ?? "index.php";

    if (!array_key_exists($tabla, $tablasCatalogo)) {
        header("Location: index.php");
        exit;
    }

    $camposTexto = $tablasCatalogo[$tabla];
    $esSubcatProducto = array_key_exists($tabla, $subcategoriasConCatalogo);

    // ELIMINAR
    if ($accion === "eliminar") {
        $id = (int)($_POST["id"] ?? 0);
        if ($id > 0) {
            $st = $con->prepare("DELETE FROM `$tabla` WHERE id = ?");
            $st->bind_param("i", $id);
            $st->execute();
            $st->close();
        }
        header("Location: " . $volver);
        exit;
    }

    // AGREGAR
    if ($accion === "agregar") {
        $valores = [];
        foreach ($camposTexto as $col) {
            $valores[$col] = trim($_POST[$col] ?? "");
        }

        if ($esSubcatProducto) {
            $idCatalogo = $subcategoriasConCatalogo[$tabla];
            $idEtiqueta = (int)($_POST["id_etiqueta"] ?? 0);
            $idEtiquetaParam = $idEtiqueta > 0 ? $idEtiqueta : null;
            $precio = (int)($_POST["precio"] ?? 0);
            $stock = max(0, (int)($_POST["stock"] ?? 0));

            $colsSql = array_merge(["id_catalogo", "id_etiqueta"], $camposTexto, ["precio", "stock"]);
            $placeholders = implode(", ", array_fill(0, count($colsSql), "?"));
            $sql = "INSERT INTO `$tabla` (" . implode(", ", $colsSql) . ") VALUES ($placeholders)";

            $tipos = "ii" . str_repeat("s", count($camposTexto)) . "ii";
            $params = array_merge([$idCatalogo, $idEtiquetaParam], array_values($valores), [$precio, $stock]);

            $st = $con->prepare($sql);
            $st->bind_param($tipos, ...$params);
            $st->execute();
            $st->close();
        } else {
            // Tablas padre simples: etiquetas_caracteristicas, marcas_colaboracion, sugerencias_regalo
            $placeholders = implode(", ", array_fill(0, count($camposTexto), "?"));
            $sql = "INSERT INTO `$tabla` (" . implode(", ", $camposTexto) . ") VALUES ($placeholders)";
            $tipos = str_repeat("s", count($camposTexto));
            $params = array_values($valores);

            $st = $con->prepare($sql);
            $st->bind_param($tipos, ...$params);
            $st->execute();
            $st->close();
        }

        header("Location: " . $volver);
        exit;
    }

    // EDITAR / MODIFICAR
    if ($accion === "editar") {
        $id = (int)($_POST["id"] ?? 0);
        if ($id <= 0) {
            header("Location: " . $volver);
            exit;
        }

        $valores = [];
        foreach ($camposTexto as $col) {
            $valores[$col] = trim($_POST[$col] ?? "");
        }

        if ($esSubcatProducto) {
            $idEtiqueta = (int)($_POST["id_etiqueta"] ?? 0);
            $idEtiquetaParam = $idEtiqueta > 0 ? $idEtiqueta : null;
            $precio = (int)($_POST["precio"] ?? 0);
            $stock = max(0, (int)($_POST["stock"] ?? 0));

            $sets = [];
            foreach ($camposTexto as $col) {
                $sets[] = "`$col` = ?";
            }
            $sets[] = "id_etiqueta = ?";
            $sets[] = "precio = ?";
            $sets[] = "stock = ?";

            $sql = "UPDATE `$tabla` SET " . implode(", ", $sets) . " WHERE id = ?";
            $tipos = str_repeat("s", count($camposTexto)) . "iiii";
            $params = array_merge(array_values($valores), [$idEtiquetaParam, $precio, $stock, $id]);

            $st = $con->prepare($sql);
            $st->bind_param($tipos, ...$params);
            $st->execute();
            $st->close();
        } else {
            $sets = [];
            foreach ($camposTexto as $col) {
                $sets[] = "`$col` = ?";
            }
            $sql = "UPDATE `$tabla` SET " . implode(", ", $sets) . " WHERE id = ?";
            $tipos = str_repeat("s", count($camposTexto)) . "i";
            $params = array_merge(array_values($valores), [$id]);

            $st = $con->prepare($sql);
            $st->bind_param($tipos, ...$params);
            $st->execute();
            $st->close();
        }

        header("Location: " . $volver);
        exit;
    }
}

header("Location: index.php");
exit;
