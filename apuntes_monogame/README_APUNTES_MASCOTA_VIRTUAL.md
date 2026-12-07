# Apuntes del Proyecto: Mascota Virtual (MonoGame + C# + MySQL)

Guía de estudio línea por línea sobre cómo funciona el juego de **Mascota Virtual (Firulais)** hecho en **C# con MonoGame** y conectado a una **base de datos MySQL** mediante procedimientos almacenados (*Stored Procedures*).

---

## 1. Estructura general del proyecto

1. **`Game1.cs` (Ciclo principal de MonoGame):**
   * `Initialize()`: Configura la ventana, los rectángulos de la pantalla (mascota, barras de estado, botones/accesorios) y la posición inicial.
   * `LoadContent()`: Carga las texturas (`Texture2D`), fuentes (`SpriteFont`) y crea el `SpriteBatch` para dibujar.
   * `Update(GameTime gameTime)`: Se ejecuta ~60 veces por segundo; lee el teclado/mouse (`Keyboard.GetState()`, `Mouse.GetState()`), mueve al personaje, baja gradualmente los estados con el tiempo y detecta clics en las acciones (*Alimentar*, *Jugar*, *Limpiar*, *Dormir*).
   * `Draw(GameTime gameTime)`: Dibuja el fondo, a Firulais, las barras de estadísticas (Hambre, Energía, Felicidad, Higiene/Salud) y los botones en pantalla.

2. **`Mascota.cs` (Modelo y estados):**
   * Guarda el nombre (`Firulais`), nivel/estado y los indicadores numéricos (`Hambre`, `Energia`, `Felicidad`, `Higiene`, `Salud`), asegurando que siempre se mantengan entre `0` y `100` (`Math.Clamp`).

3. **`ConexionBD.cs` / Persistencia MySQL:**
   * Conecta C# con MySQL (`MySqlConnection`), llama a los Stored Procedures (`sp_alimentar`, `sp_jugar`, `sp_limpiar`, `sp_dormir`) mediante `MySqlCommand` con `CommandType.StoredProcedure`, y registra el historial en `actions_log`.

4. **`mascota_virtual.sql` (Base de datos):**
   * Tablas normalizadas: `players`, `pets`, `sessions`, `actions_log` y los Stored Procedures con validaciones de rango (`0` a `100`).
