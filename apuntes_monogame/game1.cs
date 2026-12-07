using Microsoft.Xna.Framework;
using Microsoft.Xna.Framework.Graphics;
using Microsoft.Xna.Framework.Input;

namespace MascotaVirtual
{
    public class Game1 : Game
    {
        // Administra la ventana gráfica del juego.
        GraphicsDeviceManager graphics;

        // Permite dibujar sprites, textos y figuras en pantalla.
        SpriteBatch spriteBatch;

        // Fuente utilizada para mostrar texto.
        SpriteFont letra;

        // Textura básica utilizada para dibujar rectángulos y barras.
        Texture2D cuadrado;

        // Clase encargada de los elementos visuales.
        Visual visual;

        // Objeto principal de la mascota.
        Mascota mascota = new Mascota("firulais");

        // Contiene acciones, efectos y registros.
        Estructuras datos = new Estructuras();

        // Maneja guardados en archivos y base de datos.
        Guardado guardado = new Guardado();

        // Variables de tiempo para eventos del juego.
        float tiempo = 0, tiempoAccesorio = 0;

        // Accesorio actualmente visible y efecto de salto.
        int accesorio = -1, salto = 0;

        // IDs almacenados en la base de datos.
        int idJugador = 0, idMascota = 0;

        // Mensaje mostrado al jugador.
        string mensaje = "cuida a firulais!";

        // Controla la pantalla actual.
        string pantalla = "juego";

        // Botones de acciones.
        Rectangle botonAlimentar = new Rectangle(20, 350, 150, 40);
        Rectangle botonJugar = new Rectangle(190, 350, 150, 40);
        Rectangle botonAsear = new Rectangle(360, 350, 150, 40);
        Rectangle botonDormir = new Rectangle(530, 350, 150, 40);

        // Permiten detectar pulsaciones nuevas de teclado y mouse.
        KeyboardState teclaAnterior;
        MouseState mouseAnterior;

        // Constructor principal.
        public Game1()
        {
            graphics = new GraphicsDeviceManager(this);

            // Carpeta donde se encuentran los recursos del juego.
            Content.RootDirectory = "Content";

            // Hace visible el cursor.
            IsMouseVisible = true;
        }

        // Se ejecuta una sola vez al iniciar el juego.
        protected override void Initialize()
        {
            // Tamaño de la ventana.
            graphics.PreferredBackBufferWidth = 700;
            graphics.PreferredBackBufferHeight = 450;
            graphics.ApplyChanges();

            // Se crean jugador y mascota en la base de datos.
            idJugador = guardado.CrearJugador("jugador1");
            idMascota = guardado.CrearMascota(idJugador, "firulais");

            base.Initialize();
        }

        // Carga fuentes, imágenes y recursos.
        protected override void LoadContent()
        {
            spriteBatch = new SpriteBatch(GraphicsDevice);

            // Carga la fuente desde Content.
            letra = Content.Load<SpriteFont>("letra");

            // Crea una textura blanca de 1x1 píxel.
            cuadrado = new Texture2D(GraphicsDevice, 1, 1);
            cuadrado.SetData(new Color[] { Color.White });

            // Inicializa la clase visual.
            visual = new Visual(spriteBatch, letra, cuadrado);
        }

        // Ejecuta una acción sobre la mascota.
        void HacerAccion(int id)
        {
            // Modifica estadísticas según los efectos definidos.
            mascota.hambre += datos.efectos[id, 0];
            mascota.diversion += datos.efectos[id, 1];
            mascota.higiene += datos.efectos[id, 2];
            mascota.energia += datos.efectos[id, 3];
            mascota.salud += datos.efectos[id, 4];

            // Evita que los valores se salgan de rango.
            mascota.Limitar();

            // Guarda la acción en la lista enlazada.
            datos.logs.AddLast(datos.acciones[id]);

            // Guarda en archivo de texto.
            guardado.GuardarTxt(datos.acciones[id]);

            // Guarda en la base de datos.
            guardado.GuardarAccion(idMascota, datos.acciones[id]);
            guardado.ActualizarMascota(mascota, idMascota);

            // Si la acción es alimentar, utiliza un procedimiento almacenado.
            if (id == 0)
                mensaje = guardado.LlamarAlimentar(idMascota);
            else
                mensaje = "hiciste: " + datos.acciones[id];

            // Activa accesorio temporal.
            accesorio = id;
            tiempoAccesorio = 2;

            // Si juega, realiza animación de salto.
            if (id == 1)
                salto = 15;

            // Fin del juego si la salud llega a cero.
            if (mascota.salud <= 0)
            {
                pantalla = "fin";
                mensaje = "firulais murio...";
            }
        }

        // Se ejecuta continuamente mientras el juego está abierto.
        protected override void Update(GameTime gameTime)
        {
            // Salir con ESC.
            if (Keyboard.GetState().IsKeyDown(Keys.Escape))
                Exit();

            // Pantalla de fin de juego.
            if (pantalla == "fin")
            {
                // Reiniciar con R.
                if (Keyboard.GetState().IsKeyDown(Keys.R))
                {
                    mascota = new Mascota("firulais");
                    pantalla = "juego";
                    mensaje = "de nuevo!";
                }

                base.Update(gameTime);
                return;
            }

            // Acumula tiempo transcurrido.
            tiempo += (float)gameTime.ElapsedGameTime.TotalSeconds;

            // Cada 5 segundos la mascota pierde necesidades.
            if (tiempo > 5)
            {
                tiempo = 0;

                mascota.hambre += 5;
                mascota.diversion -= 5;
                mascota.higiene -= 3;
                mascota.energia -= 4;

                // Si está muy hambrienta o muy sucia pierde salud.
                if (mascota.hambre >= 90 || mascota.higiene <= 10)
                    mascota.salud -= 10;

                mascota.Limitar();

                guardado.ActualizarMascota(mascota, idMascota);

                if (mascota.salud <= 0)
                {
                    pantalla = "fin";
                    mensaje = "firulais murio...";
                }
            }

            // Control del tiempo del accesorio temporal.
            if (tiempoAccesorio > 0)
            {
                tiempoAccesorio -= (float)gameTime.ElapsedGameTime.TotalSeconds;

                if (tiempoAccesorio <= 0)
                    accesorio = -1;
            }

            // Reduce el efecto de salto gradualmente.
            if (salto > 0)
                salto--;

            // Lectura de teclado.
            KeyboardState tecla = Keyboard.GetState();

            if (tecla.IsKeyDown(Keys.D1) && teclaAnterior.IsKeyUp(Keys.D1))
                HacerAccion(0);

            if (tecla.IsKeyDown(Keys.D2) && teclaAnterior.IsKeyUp(Keys.D2))
                HacerAccion(1);

            if (tecla.IsKeyDown(Keys.D3) && teclaAnterior.IsKeyUp(Keys.D3))
                HacerAccion(2);

            if (tecla.IsKeyDown(Keys.D4) && teclaAnterior.IsKeyUp(Keys.D4))
                HacerAccion(3);

            teclaAnterior = tecla;

            // Lectura del mouse.
            MouseState mouse = Mouse.GetState();

            // Detecta clic izquierdo.
            if (mouse.LeftButton == ButtonState.Pressed &&
                mouseAnterior.LeftButton == ButtonState.Released)
            {
                Point p = new Point(mouse.X, mouse.Y);

                if (botonAlimentar.Contains(p))
                    HacerAccion(0);

                if (botonJugar.Contains(p))
                    HacerAccion(1);

                if (botonAsear.Contains(p))
                    HacerAccion(2);

                if (botonDormir.Contains(p))
                    HacerAccion(3);
            }

            mouseAnterior = mouse;

            base.Update(gameTime);
        }

        // Dibuja todos los elementos visuales.
        protected override void Draw(GameTime gameTime)
        {
            // Cambia el fondo según el estado de la mascota.
            GraphicsDevice.Clear(visual.ColorFondo(mascota.Estado(), accesorio));

            spriteBatch.Begin();

            // Pantalla de Game Over.
            if (pantalla == "fin")
            {
                spriteBatch.DrawString(letra, "fin del juego", new Vector2(200, 150), Color.White);
                spriteBatch.DrawString(letra, mensaje, new Vector2(200, 200), Color.White);
                spriteBatch.DrawString(letra, "apreta R para jugar de nuevo", new Vector2(200, 250), Color.Yellow);

                spriteBatch.End();
                base.Draw(gameTime);
                return;
            }

            // Información general.
            spriteBatch.DrawString(letra, "mascota: " + mascota.nombre, new Vector2(20, 20), Color.White);
            spriteBatch.DrawString(letra, "estado: " + mascota.Estado(), new Vector2(20, 50), Color.White);

            // Cuadro de mensajes.
            spriteBatch.Draw(cuadrado, new Rectangle(20, 75, 400, 30), Color.Yellow);
            spriteBatch.DrawString(letra, mensaje, new Vector2(30, 80), Color.Black);

            // Barras de estadísticas.
            spriteBatch.DrawString(letra, "hambre: " + mascota.hambre, new Vector2(20, 120), Color.White);
            visual.DibujarBarra(150, 120, mascota.hambre, Color.Red);

            spriteBatch.DrawString(letra, "diversion: " + mascota.diversion, new Vector2(20, 150), Color.White);
            visual.DibujarBarra(150, 150, mascota.diversion, Color.Green);

            spriteBatch.DrawString(letra, "higiene: " + mascota.higiene, new Vector2(20, 180), Color.White);
            visual.DibujarBarra(150, 180, mascota.higiene, Color.Cyan);

            spriteBatch.DrawString(letra, "energia: " + mascota.energia, new Vector2(20, 210), Color.White);
            visual.DibujarBarra(150, 210, mascota.energia, Color.Orange);

            spriteBatch.DrawString(letra, "salud: " + mascota.salud, new Vector2(20, 240), Color.White);
            visual.DibujarBarra(150, 240, mascota.salud, Color.Pink);

            // Dibuja la mascota y los accesorios.
            visual.DibujarTodo(mascota, accesorio, salto);

            // Botones de acciones.
            spriteBatch.Draw(cuadrado, botonAlimentar, Color.Red);
            spriteBatch.Draw(cuadrado, botonJugar, Color.Green);
            spriteBatch.Draw(cuadrado, botonAsear, Color.Blue);
            spriteBatch.Draw(cuadrado, botonDormir, Color.Purple);

            // Texto de los botones.
            spriteBatch.DrawString(letra, "1-Comer", new Vector2(30, 360), Color.White);
            spriteBatch.DrawString(letra, "2-Jugar", new Vector2(200, 360), Color.White);
            spriteBatch.DrawString(letra, "3-Asear", new Vector2(370, 360), Color.White);
            spriteBatch.DrawString(letra, "4-Dormir", new Vector2(540, 360), Color.White);

            spriteBatch.End();

            base.Draw(gameTime);
        }
    }
}
