# Apuntes del Proyecto: Mascota Virtual — Firulais (MonoGame + C# + MySQL)

Guía de estudio completa y actualizada sobre la arquitectura, clases, estructuras de datos, algoritmos, gráficos y persistencia en MySQL del proyecto **Mascota Virtual (Firulais)** desarrollado en **C# con MonoGame**.

---

## 1. Arquitectura general (7 archivos)

1. **`Game1.cs` (Núcleo y bucle principal del juego):**
   * Hereda de `Game` (`Initialize`, `LoadContent`, `Update`, `Draw`).
   * Administra el estado de pantalla (`"juego"` o `"fin"`), temporizadores (`tiempo` cada 5 segundos y `tiempoAccesorio` de 2 segundos), el salto (`salto`), los 4 botones (`botonAlimentar`, `botonJugar`, `botonAsear`, `botonDormir`) y las teclas `1`–`4` + `R` (reiniciar) + `Esc` (salir).
   * Centraliza cada acción en `HacerAccion(int id)`: aplica la fila correspondiente de `datos.efectos`, registra en `logs` y `backup.txt`, y sincroniza con MySQL (`GuardarAccion`, `ActualizarMascota`, `LlamarAlimentar`).

2. **`Mascota.cs` (Modelo de datos y estados de Firulais):**
   * Definido como `struct Mascota` con `nombre` y 5 estadísticas enteras (`hambre`, `diversion`, `higiene`, `energia`, `salud`), inicializadas en `50` (y `salud = 80`).
   * `Limitar()`: usa `Math.Clamp(..., 0, 100)` para que ninguna estadística supere `100` ni baje de `0`.
   * `Estado()`: evalúa prioridades y devuelve `"muerto"`, `"enfermo"`, `"triste"`, `"hambriento"`, `"sucio"`, `"cansado"` o `"feliz"` para que `Visual.cs` cambie expresiones y colores.

3. **`Movimiento.cs` (Control de sprites, desplazamiento y límites):**
   * Administra las 4 texturas direccionales (`perritodefrente`, `perritoAtras`, `perritodecostadoizquierdo`, `perritodecostadopderecho`) y `perritoActual`.
   * Soporta movimiento con flechas o `WASD`, correr con `LeftShift`/`RightShift` (`velocidadNormal = 2`, `velocidadSprint = 5`) y restricción dentro de los bordes (`limiteIzquierda`, `limiteDerecha`, `limiteArriba`, `limiteAbajo`).
   * Incluye sobrecargas en constructores, `Cargar(...)`, `Update(...)` y `Dibujar(...)`, además de métodos auxiliares (`Reiniciar`, `ObtenerRectangulo`, `ObtenerPosicion`, etc.).

4. **`Estructuras.cs` (Estructuras de datos):**
   * **Array 1D (`string[] acciones`):** `{"alimentar", "jugar", "asear", "dormir"}` (índices `0` a `3`).
   * **Array 2D (`int[,] efectos`):** matriz `4x5` donde cada fila es una acción y cada columna modifica `[hambre, diversion, higiene, energia, salud]`.
   * **Lista enlazada (`LinkedList<string> logs`):** historial dinámico al que se agregan acciones con `AddLast(...)`.

5. **`Algoritmos.cs` (Búsquedas, ordenamientos y recursividad):**
   * **Búsqueda secuencial (`BuscarSecuencial`):** recorre un `string[]` elemento por elemento ($O(n)$).
   * **Búsqueda binaria (`BuscarBinaria`):** divide un `int[]` ordenado por mitades ($O(\log n)$).
   * **Ordenamientos ($O(n^2)$):** `Burbuja`, `Insercion` y `Seleccion` sobre arreglos enteros.
   * **Recursividad (`SumarFelicidad`):** suma recursivamente los primeros `n` valores de un arreglo (`f[n - 1] + SumarFelicidad(f, n - 1)`).

6. **`Guardado.cs` (Persistencia en archivo TXT y MySQL):**
   * `GuardarTxt(string texto)`: guarda cada acción con fecha y hora en `backup.txt` usando `StreamWriter` en modo *append* (`true`).
   * **Conexión MySQL (`MySqlConnector`):**
     * `CrearJugador` / `CrearMascota`: insertan en `players` y `pets` y recuperan el ID generado con `SELECT LAST_INSERT_ID()` mediante `ExecuteScalar()`.
     * `GuardarAccion`: inserta el evento en `actions_log` con `NOW()`.
     * `ActualizarMascota`: ejecuta `UPDATE pets` con las 5 estadísticas actuales.
     * `LeerMascotas` / `BorrarSesion`: consulta con `INNER JOIN` (`ExecuteReader`) y elimina sesiones (`DELETE`).
     * `LlamarAlimentar`: invoca el procedimiento almacenado `CALL sp_alimentar(@id, @msg)` y lee el parámetro de salida (`ParameterDirection.Output`).

7. **`Visual.cs` (Renderizado procedural sin fotos):**
   * Dibuja a Firulais combinando rectángulos (`cuadrado` de 1x1 píxel) y caracteres (`SpriteFont letra`) para cuerpo, cabeza, orejas, patas, cola, collar y expresiones faciales (`:)`, `:(`, `:S`, `:O`, `zZz`, `X_X`).
   * Cambia el color del cuerpo y del fondo (`ColorFondo`) según `mascota.Estado()` y dibuja los accesorios temporales (`0`: plato con comida, `1`: pelota, `2`: burbujas/limpieza, `3`: letras `Z` de sueño) y las barras de estadísticas (`DibujarBarra`).

---

## 2. Tabla de efectos por acción (`Estructuras.cs`)

| ID | Acción | Hambre `[0]` | Diversión `[1]` | Higiene `[2]` | Energía `[3]` | Salud `[4]` |
| :-: | :--- | :---: | :---: | :---: | :---: | :---: |
| `0` | `alimentar` | `-30` | `0` | `0` | `0` | `+10` |
| `1` | `jugar` | `+10` | `+40` | `-10` | `-20` | `+5` |
| `2` | `asear` | `0` | `0` | `+50` | `-10` | `+5` |
| `3` | `dormir` | `-10` | `0` | `0` | `+50` | `+10` |

*(Nota: en este diseño, valores más altos de `hambre` indican más hambre —por eso `alimentar` resta `-30` y cuando `hambre >= 90` baja la salud—).*

---

## 3. Flujo de ejecución en `Game1.cs`

1. **`Initialize()`**: ajusta la ventana a `700x450` y crea jugador y mascota en MySQL (`idJugador`, `idMascota`).
2. **`LoadContent()`**: carga `SpriteFont` `"letra"`, crea la textura blanca `1x1` (`cuadrado`) e instancia `Visual`.
3. **`Update(GameTime)`**:
   * Cada `5` segundos incrementa `hambre` (`+5`), reduce `diversion` (`-5`), `higiene` (`-3`) y `energia` (`-4`), penaliza `salud` (`-10`) si `hambre >= 90` o `higiene <= 10`, y actualiza MySQL.
   * Detecta teclas `1`–`4` (por flanco de subida con `teclaAnterior`) o clic izquierdo sobre los 4 rectángulos inferiores (`botonAlimentar`, `botonJugar`, `botonAsear`, `botonDormir`).
   * Si `salud <= 0`, cambia `pantalla = "fin"` y permite reiniciar con la tecla `R`.
4. **`Draw(GameTime)`**: limpia el fondo con `visual.ColorFondo(...)`, muestra el mensaje de estado, dibuja las 5 barras de progreso, llama a `visual.DibujarTodo(mascota, accesorio, salto)` y renderiza los 4 botones.
