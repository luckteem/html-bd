// Game1.cs - logica + conexion a MySQL + llama a Visual
using Microsoft.Xna.Framework; // tipos base del juego (Game, GameTime, Rectangle, Point, Color)
using Microsoft.Xna.Framework.Graphics; // dibujo en pantalla (GraphicsDeviceManager, SpriteBatch, SpriteFont, Texture2D)
using Microsoft.Xna.Framework.Input; // entradas de teclado y mouse (Keyboard, Mouse, Keys, ButtonState)

namespace MascotaVirtual // espacio de nombres del proyecto
{
    public class Game1 : Game // clase principal del juego que hereda de Game
    {
        GraphicsDeviceManager graphics; // administra la configuración de video y tamaño de ventana
        SpriteBatch spriteBatch; // lote de dibujo para sprites y textos
        SpriteFont letra; // fuente para dibujar textos
        Texture2D cuadrado; // textura de 1x1 píxel para figuras y barras
        Visual visual; // instancia de la clase Visual para dibujar la escena

        Mascota mascota = new Mascota("firulais"); // crea la mascota inicial llamada "firulais"
        Estructuras datos = new Estructuras(); // crea el objeto con arreglos, pila, cola y lista
        Guardado guardado = new Guardado(); // crea el objeto para guardar en TXT y MySQL
        Algoritmos algoritmos = new Algoritmos(); // instancia de algoritmos (declarada, aunque acá no se invoca)

        float tiempo = 0, tiempoAccesorio = 0; // contadores de tiempo en segundos para el paso del tiempo y la duración del accesorio
        int accesorio = -1, salto = 0; // "accesorio" (-1 sin accesorio) y altura actual del "salto"
        int idJugador = 0, idMascota = 0; // guardan los IDs generados en MySQL al iniciar
        string mensaje = "cuida a firulais!"; // mensaje mostrado en el cartel superior
        string pantalla = "juego"; // controla qué pantalla se muestra ("juego" o "fin")

        Rectangle botonAlimentar = new Rectangle(20, 350, 150, 40); // área clicable del botón Comer
        Rectangle botonJugar = new Rectangle(190, 350, 150, 40); // área clicable del botón Jugar
        Rectangle botonAsear = new Rectangle(360, 350, 150, 40); // área clicable del botón Asear
        Rectangle botonDormir = new Rectangle(530, 350, 150, 40); // área clicable del botón Dormir
        KeyboardState teclaAnterior; // guarda el estado del teclado del fotograma anterior (para detectar una sola pulsación)
        MouseState mouseAnterior; // guarda el estado del mouse del fotograma anterior (para detectar un clic nuevo)

        public Game1() // constructor del juego
        {
            graphics = new GraphicsDeviceManager(this); // inicializa el gestor gráfico
            Content.RootDirectory = "Content"; // carpeta donde se buscan los recursos compilados (como "letra")
            IsMouseVisible = true; // hace visible el cursor del mouse dentro de la ventana
        }

        protected override void Initialize() // se ejecuta una vez al iniciar el juego, antes de cargar contenido
        {
            graphics.PreferredBackBufferWidth = 700; // ancho de la ventana en píxeles
            graphics.PreferredBackBufferHeight = 450; // alto de la ventana en píxeles
            graphics.ApplyChanges(); // aplica los cambios de resolución/ventana
            // CONEXION MYSQL: crea jugador + mascota al arrancar
            idJugador = guardado.CrearJugador("jugador1"); // registra "jugador1" en MySQL y obtiene su ID
            idMascota = guardado.CrearMascota(idJugador, "firulais"); // crea "firulais" en MySQL asociado a ese jugador y obtiene su ID
            base.Initialize(); // llama a la implementación base de Initialize
        }

        protected override void LoadContent() // se ejecuta una vez para cargar texturas, fuentes y recursos
        {
            spriteBatch = new SpriteBatch(GraphicsDevice); // crea el SpriteBatch usando el dispositivo gráfico actual
            letra = Content.Load<SpriteFont>("letra"); // carga la fuente "letra" desde Content
            cuadrado = new Texture2D(GraphicsDevice, 1, 1); // crea una textura de 1x1 píxel
            cuadrado.SetData(new Color[] { Color.White }); // le asigna color blanco puro para poder teñirla luego con cualquier Color
            visual = new Visual(spriteBatch, letra, cuadrado); // crea la instancia de Visual con los recursos listos
        }

        void HacerAccion(int id) // ejecuta la acción correspondiente al índice "id" (0: comer, 1: jugar, 2: asear, 3: dormir)
        {
            mascota.hambre += datos.efectos[id, 0]; // suma/resta el efecto en hambre según la matriz
            mascota.diversion += datos.efectos[id, 1]; // aplica efecto en diversión
            mascota.higiene += datos.efectos[id, 2]; // aplica efecto en higiene
            mascota.energia += datos.efectos[id, 3]; // aplica efecto en energía
            mascota.salud += datos.efectos[id, 4]; // aplica efecto en salud
            mascota.Limitar(); // asegura que ningún valor baje de 0 ni supere 100

            datos.historial.Push(datos.acciones[id]); // apila el nombre de la acción en el historial (Stack)
            datos.logs.AddLast(datos.acciones[id]); // agrega la acción al final de la lista enlazada (LinkedList)
            guardado.GuardarTxt(datos.acciones[id]); // escribe la acción en backup.txt

            // GUARDA EN MYSQL
            guardado.GuardarAccion(idMascota, datos.acciones[id]); // guarda el registro de la acción en actions_log
            guardado.ActualizarMascota(mascota, idMascota); // actualiza los números de la mascota en la tabla pets
            if (id == 0) mensaje = guardado.LlamarAlimentar(idMascota); // si alimentó (id 0), llama al stored procedure y usa su mensaje
            else mensaje = "hiciste: " + datos.acciones[id]; // para otras acciones, arma un mensaje simple

            accesorio = id; tiempoAccesorio = 2; // activa el accesorio visual de la acción y le da 2 segundos de duración
            if (id == 1) salto = 15; // si jugó (id 1), inicia un salto de 15 píxeles
            if (mascota.salud <= 0) { pantalla = "fin"; mensaje = "firulais murio..."; } // si la salud llegó a 0, pasa a pantalla de fin
        }

        protected override void Update(GameTime gameTime) // bucle lógico del juego: se ejecuta en cada fotograma
        {
            if (Keyboard.GetState().IsKeyDown(Keys.Escape)) Exit(); // si se presiona ESC, cierra el juego
            if (pantalla == "fin") // si el juego terminó
            {
                if (Keyboard.GetState().IsKeyDown(Keys.R)) // si presiona R, reinicia los valores de la mascota y vuelve al juego
                { mascota = new Mascota("firulais"); pantalla = "juego"; mensaje = "de nuevo!"; }
                base.Update(gameTime); return; // ejecuta Update base y sale temprano para no actualizar lógica normal
            }

            tiempo += (float)gameTime.ElapsedGameTime.TotalSeconds; // acumula los segundos transcurridos desde el último fotograma
            if (tiempo > 5) // cada más de 5 segundos, la mascota sufre desgaste natural
            {
                tiempo = 0; // reinicia el cronómetro
                mascota.hambre += 5; mascota.diversion -= 5; // sube el hambre y baja la diversión
                mascota.higiene -= 3; mascota.energia -= 4; // baja la higiene y la energía
                if (mascota.hambre >= 90 || mascota.higiene <= 10) mascota.salud -= 10; // si tiene hambre extrema o está muy sucio, pierde salud
                mascota.Limitar(); // mantiene las estadísticas entre 0 y 100
                guardado.ActualizarMascota(mascota, idMascota); // sincroniza los nuevos valores con MySQL
                if (mascota.salud <= 0) { pantalla = "fin"; mensaje = "firulais murio..."; } // verifica si murió por el desgaste
            }

            if (tiempoAccesorio > 0) // si hay un accesorio activo
            {
                tiempoAccesorio -= (float)gameTime.ElapsedGameTime.TotalSeconds; // descuenta el tiempo transcurrido
                if (tiempoAccesorio <= 0) accesorio = -1; // cuando se acaba el tiempo, oculta el accesorio
            }
            if (salto > 0) salto--; // reduce gradualmente el salto hasta volver a 0

            KeyboardState tecla = Keyboard.GetState(); // lee el estado actual del teclado
            if (tecla.IsKeyDown(Keys.D1) && teclaAnterior.IsKeyUp(Keys.D1)) HacerAccion(0); // tecla 1 (arriba): alimentar
            if (tecla.IsKeyDown(Keys.D2) && teclaAnterior.IsKeyUp(Keys.D2)) HacerAccion(1); // tecla 2 (arriba): jugar
            if (tecla.IsKeyDown(Keys.D3) && teclaAnterior.IsKeyUp(Keys.D3)) HacerAccion(2); // tecla 3 (arriba): asear
            if (tecla.IsKeyDown(Keys.D4) && teclaAnterior.IsKeyUp(Keys.D4)) HacerAccion(3); // tecla 4 (arriba): dormir
            teclaAnterior = tecla; // guarda el estado actual del teclado para el próximo fotograma

            MouseState mouse = Mouse.GetState(); // lee el estado actual del mouse
            if (mouse.LeftButton == ButtonState.Pressed && mouseAnterior.LeftButton == ButtonState.Released) // detecta un clic nuevo con el botón izquierdo
            {
                Point p = new Point(mouse.X, mouse.Y); // crea un punto con la posición X, Y del cursor
                if (botonAlimentar.Contains(p)) HacerAccion(0); // si el clic cayó dentro del botón Alimentar, ejecuta acción 0
                if (botonJugar.Contains(p)) HacerAccion(1); // si el clic cayó dentro del botón Jugar, ejecuta acción 1
                if (botonAsear.Contains(p)) HacerAccion(2); // si el clic cayó dentro del botón Asear, ejecuta acción 2
                if (botonDormir.Contains(p)) HacerAccion(3); // si el clic cayó dentro del botón Dormir, ejecuta acción 3
            }
            mouseAnterior = mouse; // guarda el estado actual del mouse para el próximo fotograma
            base.Update(gameTime); // llama al Update base de Game
        }

        protected override void Draw(GameTime gameTime) // bucle de dibujado: renderiza todo lo que se ve en pantalla
        {
            GraphicsDevice.Clear(visual.ColorFondo(mascota.Estado(), accesorio)); // limpia la pantalla con el color de fondo correspondiente
            spriteBatch.Begin(); // inicia un lote de dibujo
            if (pantalla == "fin") // si está en pantalla de fin de juego
            {
                spriteBatch.DrawString(letra, "fin del juego", new Vector2(200, 150), Color.White); // dibuja título de fin
                spriteBatch.DrawString(letra, mensaje, new Vector2(200, 200), Color.White); // dibuja el mensaje final
                spriteBatch.DrawString(letra, "apreta R para jugar de nuevo", new Vector2(200, 250), Color.Yellow); // instrucción para reiniciar
                spriteBatch.End(); base.Draw(gameTime); return; // cierra el lote, llama a Draw base y sale
            }

            spriteBatch.DrawString(letra, "mascota: " + mascota.nombre, new Vector2(20, 20), Color.White); // muestra el nombre de la mascota
            spriteBatch.DrawString(letra, "estado: " + mascota.Estado(), new Vector2(20, 50), Color.White); // muestra su estado actual
            spriteBatch.Draw(cuadrado, new Rectangle(20, 75, 400, 30), Color.Yellow); // dibuja un recuadro amarillo para el mensaje
            spriteBatch.DrawString(letra, mensaje, new Vector2(30, 80), Color.Black); // escribe el mensaje en negro dentro del recuadro

            spriteBatch.DrawString(letra, "hambre: " + mascota.hambre, new Vector2(20, 120), Color.White); // etiqueta y valor de hambre
            visual.DibujarBarra(150, 120, mascota.hambre, Color.Red); // barra roja de hambre
            spriteBatch.DrawString(letra, "diversion: " + mascota.diversion, new Vector2(20, 150), Color.White); // etiqueta y valor de diversión
            visual.DibujarBarra(150, 150, mascota.diversion, Color.Green); // barra verde de diversión
            spriteBatch.DrawString(letra, "higiene: " + mascota.higiene, new Vector2(20, 180), Color.White); // etiqueta y valor de higiene
            visual.DibujarBarra(150, 180, mascota.higiene, Color.Cyan); // barra celeste de higiene
            spriteBatch.DrawString(letra, "energia: " + mascota.energia, new Vector2(20, 210), Color.White); // etiqueta y valor de energía
            visual.DibujarBarra(150, 210, mascota.energia, Color.Orange); // barra naranja de energía
            spriteBatch.DrawString(letra, "salud: " + mascota.salud, new Vector2(20, 240), Color.White); // etiqueta y valor de salud
            visual.DibujarBarra(150, 240, mascota.salud, Color.Pink); // barra rosa de salud

            visual.DibujarTodo(mascota, accesorio, salto); // dibuja al personaje, su estado y sus accesorios

            spriteBatch.Draw(cuadrado, botonAlimentar, Color.Red); // dibuja el rectángulo del botón Comer
            spriteBatch.Draw(cuadrado, botonJugar, Color.Green); // dibuja el rectángulo del botón Jugar
            spriteBatch.Draw(cuadrado, botonAsear, Color.Blue); // dibuja el rectángulo del botón Asear
            spriteBatch.Draw(cuadrado, botonDormir, Color.Purple); // dibuja el rectángulo del botón Dormir
            spriteBatch.DrawString(letra, "1-Comer", new Vector2(30, 360), Color.White); // texto del botón 1
            spriteBatch.DrawString(letra, "2-Jugar", new Vector2(200, 360), Color.White); // texto del botón 2
            spriteBatch.DrawString(letra, "3-Asear", new Vector2(370, 360), Color.White); // texto del botón 3
            spriteBatch.DrawString(letra, "4-Dormir", new Vector2(540, 360), Color.White); // texto del botón 4
            spriteBatch.End(); // finaliza el lote de dibujo y envía todo a la GPU
            base.Draw(gameTime); // llama a la implementación base de Draw
        }
    } // cierra la clase Game1
} // cierra el namespace MascotaVirtual
