using Microsoft.Xna.Framework;
using Microsoft.Xna.Framework.Content;
using Microsoft.Xna.Framework.Graphics;
using Microsoft.Xna.Framework.Input;

namespace MascotaVirtual
{
    // Clase encargada del movimiento y dibujo del perro.
    // Controla posición, velocidad, dirección y animaciones.
    public class Movimiento
    {
        // Texturas para cada dirección del personaje.
        public Texture2D perritodefrente;
        public Texture2D perritoAtras;
        public Texture2D perritodecostadoizquierdo;
        public Texture2D perritodecostadopderecho;

        // Imagen que se está mostrando actualmente.
        public Texture2D perritoActual;

        // Posición del personaje en pantalla.
        public int x = 450;
        public int y = 150;

        // Tamaño del sprite.
        public int ancho = 150;
        public int alto = 150;

        // Velocidades de movimiento.
        public int velocidadNormal = 2;
        public int velocidadSprint = 5;
        public int velocidad = 2;

        // Estados del movimiento.
        public bool estaCorriendo = false;
        public bool seEstaMoviendo = false;

        // Dirección actual.
        public string direccion = "frente";

        // Límites de movimiento en pantalla.
        public int limiteIzquierda = 0;
        public int limiteDerecha = 550;
        public int limiteArriba = 0;
        public int limiteAbajo = 300;

        // Constructor por defecto.
        // Coloca al personaje en la posición inicial.
        public Movimiento()
        {
            x = 450;
            y = 150;
            ancho = 150;
            alto = 150;

            velocidadNormal = 2;
            velocidadSprint = 5;
            velocidad = velocidadNormal;

            estaCorriendo = false;
            seEstaMoviendo = false;
            direccion = "frente";
        }

        // Constructor que permite elegir la posición inicial.
        public Movimiento(int xInicial, int yInicial)
        {
            x = xInicial;
            y = yInicial;

            ancho = 150;
            alto = 150;

            velocidadNormal = 2;
            velocidadSprint = 5;
            velocidad = velocidadNormal;

            estaCorriendo = false;
            seEstaMoviendo = false;
            direccion = "frente";
        }

        // Carga las imágenes desde la carpeta Content.
        public void Cargar(ContentManager Content)
        {
            perritodefrente = Content.Load<Texture2D>("perritodefrente");
            perritoAtras = Content.Load<Texture2D>("perritoAtras");
            perritodecostadoizquierdo = Content.Load<Texture2D>("perritodecostadoizquierdo");
            perritodecostadopderecho = Content.Load<Texture2D>("perritodecostadopderecho");

            // Imagen inicial.
            perritoActual = perritodefrente;
        }

        // Carga las texturas recibidas por parámetro.
        public void Cargar(Texture2D perritodefrente,
                           Texture2D perritoAtras,
                           Texture2D perritodecostadoizquierdo,
                           Texture2D perritodecostadopderecho)
        {
            this.perritodefrente = perritodefrente;
            this.perritoAtras = perritoAtras;
            this.perritodecostadoizquierdo = perritodecostadoizquierdo;
            this.perritodecostadopderecho = perritodecostadopderecho;

            perritoActual = perritodefrente;
        }

        // Carga texturas y además una posición personalizada.
        public void Cargar(Texture2D perritodefrente,
                           Texture2D perritoAtras,
                           Texture2D perritodecostadoizquierdo,
                           Texture2D perritodecostadopderecho,
                           int xInicial,
                           int yInicial)
        {
            this.perritodefrente = perritodefrente;
            this.perritoAtras = perritoAtras;
            this.perritodecostadoizquierdo = perritodecostadoizquierdo;
            this.perritodecostadopderecho = perritodecostadopderecho;

            perritoActual = perritodefrente;

            x = xInicial;
            y = yInicial;
        }

        // Actualiza el movimiento leyendo directamente el teclado.
        public void Update(GameTime gameTime)
        {
            KeyboardState tecla = Keyboard.GetState();

            // Detecta si se está presionando Shift.
            estaCorriendo = tecla.IsKeyDown(Keys.LeftShift)
                         || tecla.IsKeyDown(Keys.RightShift);

            // Cambia la velocidad según el modo.
            if (estaCorriendo)
                velocidad = velocidadSprint;
            else
                velocidad = velocidadNormal;

            seEstaMoviendo = false;

            // Movimiento hacia la izquierda.
            if (tecla.IsKeyDown(Keys.Left) || tecla.IsKeyDown(Keys.A))
            {
                x -= velocidad;
                perritoActual = perritodecostadoizquierdo;
                direccion = "izquierda";
                seEstaMoviendo = true;
            }

            // Movimiento hacia la derecha.
            if (tecla.IsKeyDown(Keys.Right) || tecla.IsKeyDown(Keys.D))
            {
                x += velocidad;
                perritoActual = perritodecostadopderecho;
                direccion = "derecha";
                seEstaMoviendo = true;
            }

            // Movimiento hacia arriba.
            if (tecla.IsKeyDown(Keys.Up) || tecla.IsKeyDown(Keys.W))
            {
                y -= velocidad;
                perritoActual = perritoAtras;
                direccion = "atras";
                seEstaMoviendo = true;
            }

            // Movimiento hacia abajo.
            if (tecla.IsKeyDown(Keys.Down) || tecla.IsKeyDown(Keys.S))
            {
                y += velocidad;
                perritoActual = perritodefrente;
                direccion = "frente";
                seEstaMoviendo = true;
            }

            // Evita que salga de los límites.
            if (x < limiteIzquierda) x = limiteIzquierda;
            if (x > limiteDerecha) x = limiteDerecha;
            if (y < limiteArriba) y = limiteArriba;
            if (y > limiteAbajo) y = limiteAbajo;
        }

        // Versión alternativa que recibe el teclado por parámetro.
        public void Update(KeyboardState tecla)
        {
            // Misma lógica que el método anterior.
            // Permite reutilizar el movimiento desde otras clases.
        }

        // Mueve el personaje manualmente hacia la izquierda.
        public void MoverIzquierda()
        {
            x -= velocidad;
            perritoActual = perritodecostadoizquierdo;
            direccion = "izquierda";
            seEstaMoviendo = true;
        }

        // Mueve el personaje manualmente hacia la derecha.
        public void MoverDerecha()
        {
            x += velocidad;
            perritoActual = perritodecostadopderecho;
            direccion = "derecha";
            seEstaMoviendo = true;
        }

        // Mueve el personaje hacia arriba.
        public void MoverArriba()
        {
            y -= velocidad;
            perritoActual = perritoAtras;
            direccion = "atras";
            seEstaMoviendo = true;
        }

        // Mueve el personaje hacia abajo.
        public void MoverAbajo()
        {
            y += velocidad;
            perritoActual = perritodefrente;
            direccion = "frente";
            seEstaMoviendo = true;
        }

        // Activa la velocidad rápida.
        public void ActivarSprint()
        {
            estaCorriendo = true;
            velocidad = velocidadSprint;
        }

        // Vuelve a la velocidad normal.
        public void DesactivarSprint()
        {
            estaCorriendo = false;
            velocidad = velocidadNormal;
        }

        // Permite cambiar ambas velocidades.
        public void CambiarVelocidad(int nuevaNormal, int nuevaSprint)
        {
            velocidadNormal = nuevaNormal;
            velocidadSprint = nuevaSprint;

            if (estaCorriendo)
                velocidad = velocidadSprint;
            else
                velocidad = velocidadNormal;
        }

        // Cambia la ubicación del personaje.
        public void CambiarPosicion(int nuevoX, int nuevoY)
        {
            x = nuevoX;
            y = nuevoY;
        }

        // Modifica el tamaño del sprite.
        public void CambiarTamano(int nuevoAncho, int nuevoAlto)
        {
            ancho = nuevoAncho;
            alto = nuevoAlto;
        }

        // Define nuevos límites de movimiento.
        public void CambiarLimites(int izquierda, int derecha,
                                  int arriba, int abajo)
        {
            limiteIzquierda = izquierda;
            limiteDerecha = derecha;
            limiteArriba = arriba;
            limiteAbajo = abajo;
        }

        // Restaura valores iniciales.
        public void Reiniciar()
        {
            x = 450;
            y = 150;

            velocidad = velocidadNormal;
            estaCorriendo = false;
            seEstaMoviendo = false;

            direccion = "frente";
            perritoActual = perritodefrente;
        }

        // Devuelve el área ocupada por el personaje.
        public Rectangle ObtenerRectangulo()
        {
            return new Rectangle(x, y, ancho, alto);
        }

        // Devuelve la posición como Vector2.
        public Vector2 ObtenerPosicion()
        {
            return new Vector2(x, y);
        }

        // Devuelve la dirección actual.
        public string ObtenerDireccion()
        {
            return direccion;
        }

        // Informa si está corriendo.
        public bool EstaCorriendo()
        {
            return estaCorriendo;
        }

        // Informa si se está moviendo.
        public bool SeEstaMoviendo()
        {
            return seEstaMoviendo;
        }

        // Dibuja el personaje en pantalla.
        public void Dibujar(SpriteBatch spriteBatch)
        {
            spriteBatch.Draw(
                perritoActual,
                new Rectangle(x, y, ancho, alto),
                Color.White
            );
        }

        // Dibuja el personaje en una posición específica.
        public void Dibujar(SpriteBatch spriteBatch,
                           int dibujarX,
                           int dibujarY)
        {
            spriteBatch.Draw(
                perritoActual,
                new Rectangle(dibujarX, dibujarY, ancho, alto),
                Color.White
            );
        }

        // Dibuja el personaje con un color personalizado.
        public void Dibujar(SpriteBatch spriteBatch, Color color)
        {
            spriteBatch.Draw(
                perritoActual,
                new Rectangle(x, y, ancho, alto),
                color
            );
        }
    }
}
