using Microsoft.Xna.Framework;
using Microsoft.Xna.Framework.Graphics;
using Microsoft.Xna.Framework.Input;
using System;

namespace MascotaVirtual
{
    // Game1 hereda de la clase base Game de MonoGame (maneja ventana, bucle y gráficos)
    public class Game1 : Game
    {
        private GraphicsDeviceManager _graphics; // Administra la resolución y pantalla
        private SpriteBatch _spriteBatch;        // Objeto encargado de dibujar sprites y rectángulos

        // Textura blanca de 1x1 píxel que se estira para dibujar rectángulos y barras de estado
        private Texture2D _pixel;
        private SpriteFont _fuente;

        // Objeto principal de la mascota virtual ("Firulais")
        private Mascota _firulais;
        private ConexionBD _bd;
        private int _idPlayer = 1;
        private int _idPet = 1;
        private int _idSession = 1;

        // Rectángulos en pantalla (posición X, posición Y, Ancho, Alto)
        private Rectangle _rectMascota;
        private Rectangle _btnAlimentar;
        private Rectangle _btnJugar;
        private Rectangle _btnLimpiar;
        private Rectangle _btnDormir;

        // Temporizador para que las necesidades bajen cada ciertos segundos
        private double _tiempoAcumulado = 0;

        // Guarda el estado anterior del mouse para detectar un solo clic (evita clics repetidos)
        private MouseState _mouseAnterior;

        public Game1()
        {
            _graphics = new GraphicsDeviceManager(this);
            Content.RootDirectory = "Content";
            IsMouseVisible = true; // Hace visible el puntero del mouse dentro de la ventana
        }

        // 1. INITIALIZE: Se ejecuta una sola vez al arrancar el juego
        protected override void Initialize()
        {
            _graphics.PreferredBackBufferWidth = 800;  // Ancho de ventana
            _graphics.PreferredBackBufferHeight = 600; // Alto de ventana
            _graphics.ApplyChanges();

            // Creamos la mascota y la conexión a MySQL
            _firulais = new Mascota("Firulais");
            _bd = new ConexionBD();

            // Ubicamos el rectángulo del personaje en el centro y los botones abajo
            _rectMascota = new Rectangle(350, 240, 100, 100);
            _btnAlimentar = new Rectangle(80, 480, 140, 45);
            _btnJugar     = new Rectangle(245, 480, 140, 45);
            _btnLimpiar   = new Rectangle(410, 480, 140, 45);
            _btnDormir    = new Rectangle(575, 480, 140, 45);

            base.Initialize();
        }

        // 2. LOADCONTENT: Carga imágenes, sonidos y fuentes
        protected override void LoadContent()
        {
            _spriteBatch = new SpriteBatch(GraphicsDevice);

            // Creamos una textura de 1x1 píxel de color blanco para dibujar rectángulos de cualquier color
            _pixel = new Texture2D(GraphicsDevice, 1, 1);
            _pixel.SetData(new[] { Color.White });

            // Si tenés una SpriteFont en Content, se carga así:
            // _fuente = Content.Load<SpriteFont>("FuenteDefault");
        }

        // 3. UPDATE: Lógica del juego (se ejecuta ~60 veces por segundo)
        protected override void Update(GameTime gameTime)
        {
            KeyboardState teclado = Keyboard.GetState();
            MouseState mouseActual = Mouse.GetState();

            // Salir del juego con la tecla Escape
            if (teclado.IsKeyDown(Keys.Escape))
                Exit();

            // Movimiento básico de Firulais con las flechas del teclado
            int velocidad = 4;
            if (teclado.IsKeyDown(Keys.Left))  _rectMascota.X -= velocidad;
            if (teclado.IsKeyDown(Keys.Right)) _rectMascota.X += velocidad;
            if (teclado.IsKeyDown(Keys.Up))    _rectMascota.Y -= velocidad;
            if (teclado.IsKeyDown(Keys.Down))  _rectMascota.Y += velocidad;

            // Clamp evita que Firulais se salga de los bordes de la ventana (0 a 700 en X, 120 a 360 en Y)
            _rectMascota.X = Math.Clamp(_rectMascota.X, 0, _graphics.PreferredBackBufferWidth - _rectMascota.Width);
            _rectMascota.Y = Math.Clamp(_rectMascota.Y, 120, 460 - _rectMascota.Height);

            // Paso del tiempo: cada 5 segundos la mascota pierde un poco de hambre, energía e higiene
            _tiempoAcumulado += gameTime.ElapsedGameTime.TotalSeconds;
            if (_tiempoAcumulado >= 5.0)
            {
                _firulais.PasarTiempo();
                _tiempoAcumulado = 0;
            }

            // Detecta clic izquierdo recién presionado (antes estaba suelto y ahora presionado)
            bool clicNuevo = (mouseActual.LeftButton == ButtonState.Pressed &&
                              _mouseAnterior.LeftButton == ButtonState.Released);

            if (clicNuevo)
            {
                Point puntero = new Point(mouseActual.X, mouseActual.Y);

                // Contains() verifica si el clic cayó adentro del rectángulo de cada botón
                if (_btnAlimentar.Contains(puntero))
                {
                    _firulais.Alimentar();
                    _bd.EjecutarAccion("sp_alimentar", _idPlayer, _idPet, _idSession, "ALIMENTAR");
                }
                else if (_btnJugar.Contains(puntero))
                {
                    _firulais.Jugar();
                    _bd.EjecutarAccion("sp_jugar", _idPlayer, _idPet, _idSession, "JUGAR");
                }
                else if (_btnLimpiar.Contains(puntero))
                {
                    _firulais.Limpiar();
                    _bd.EjecutarAccion("sp_limpiar", _idPlayer, _idPet, _idSession, "LIMPIAR");
                }
                else if (_btnDormir.Contains(puntero))
                {
                    _firulais.Dormir();
                    _bd.EjecutarAccion("sp_dormir", _idPlayer, _idPet, _idSession, "DORMIR");
                }
            }

            // Guardamos el estado actual del mouse para compararlo en el siguiente frame
            _mouseAnterior = mouseActual;

            base.Update(gameTime);
        }

        // 4. DRAW: Dibuja todo en pantalla en cada frame
        protected override void Draw(GameTime gameTime)
        {
            // Pinta el fondo de la ventana
            GraphicsDevice.Clear(Color.CornflowerBlue);

            // Siempre se abre con Begin() y se cierra con End()
            _spriteBatch.Begin();

            // Dibujamos las barras de estadísticas arriba (valor de 0 a 100)
            DibujarBarra(30, 20, _firulais.Hambre, Color.Orange);
            DibujarBarra(30, 50, _firulais.Energia, Color.Yellow);
            DibujarBarra(430, 20, _firulais.Felicidad, Color.LimeGreen);
            DibujarBarra(430, 50, _firulais.Higiene, Color.Cyan);

            // Dibujamos a Firulais (o su textura si cargaste un sprite de perrito)
            _spriteBatch.Draw(_pixel, _rectMascota, Color.SaddleBrown);

            // Dibujamos los 4 botones de acción
            _spriteBatch.Draw(_pixel, _btnAlimentar, Color.OrangeRed);
            _spriteBatch.Draw(_pixel, _btnJugar, Color.ForestGreen);
            _spriteBatch.Draw(_pixel, _btnLimpiar, Color.DeepSkyBlue);
            _spriteBatch.Draw(_pixel, _btnDormir, Color.MediumPurple);

            _spriteBatch.End();

            base.Draw(gameTime);
        }

        // Método auxiliar para dibujar una barra con fondo gris y relleno proporcional (0..100)
        private void DibujarBarra(int x, int y, int valor, Color colorRelleno)
        {
            Rectangle fondo = new Rectangle(x, y, 200, 20);
            Rectangle relleno = new Rectangle(x, y, valor * 2, 20); // 100 * 2 = 200px de ancho máximo
            _spriteBatch.Draw(_pixel, fondo, Color.DarkSlateGray);
            _spriteBatch.Draw(_pixel, relleno, colorRelleno);
        }
    }
}
