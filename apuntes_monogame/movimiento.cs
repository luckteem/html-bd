using Microsoft.Xna.Framework;          // Tipos básicos de juegos: Rectangle, Vector2, GameTime, Color
using Microsoft.Xna.Framework.Content;  // Permite cargar imágenes/recursos con ContentManager
using Microsoft.Xna.Framework.Graphics; // Permite usar Texture2D y SpriteBatch para dibujar en pantalla
using Microsoft.Xna.Framework.Input;    // Permite leer el teclado con Keyboard y KeyboardState

namespace MascotaVirtual
{
    // Clase encargada de guardar la posición, sprites, velocidades, límites y movimiento del perrito
    public class Movimiento
    {
        // Sprites (imágenes) del perrito según hacia dónde mire o camine
        public Texture2D perritodefrente;
        public Texture2D perritoAtras;
        public Texture2D perritodecostadoizquierdo;
        public Texture2D perritodecostadopderecho;
        public Texture2D perritoActual; // Imagen activa que se va a dibujar en este momento

        // Posición y tamaño inicial del perrito en píxeles
        public int x = 450;
        public int y = 150;
        public int ancho = 150;
        public int alto = 150;

        // Velocidades de movimiento (píxeles por frame) y estados actuales
        public int velocidadNormal = 2;
        public int velocidadSprint = 5;
        public int velocidad = 2;
        public bool estaCorriendo = false;
        public bool seEstaMoviendo = false;
        public string direccion = "frente";

        // Bordes del área donde el perrito puede moverse
        public int limiteIzquierda = 0;
        public int limiteDerecha = 550;
        public int limiteArriba = 0;
        public int limiteAbajo = 300;

        // Constructor vacío: crea el objeto con los valores por defecto (x=450, y=150)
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

        // Constructor sobrecargado: permite elegir posición inicial (xInicial, yInicial) al crear el objeto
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

        // Carga las 4 texturas desde la carpeta Content del proyecto y deja "frente" como sprite inicial
        public void Cargar(ContentManager Content)
        {
            perritodefrente = Content.Load<Texture2D>("perritodefrente");
            perritoAtras = Content.Load<Texture2D>("perritoAtras");
            perritodecostadoizquierdo = Content.Load<Texture2D>("perritodecostadoizquierdo");
            perritodecostadopderecho = Content.Load<Texture2D>("perritodecostadopderecho");
            perritoActual = perritodefrente;
        }

        // Sobrecarga de Cargar: asigna texturas que ya fueron cargadas afuera
        public void Cargar(Texture2D perritodefrente, Texture2D perritoAtras, Texture2D perritodecostadoizquierdo, Texture2D perritodecostadopderecho)
        {
            // "this." diferencia el atributo de la clase del parámetro que tiene el mismo nombre
            this.perritodefrente = perritodefrente;
            this.perritoAtras = perritoAtras;
            this.perritodecostadoizquierdo = perritodecostadoizquierdo;
            this.perritodecostadopderecho = perritodecostadopderecho;
            perritoActual = perritodefrente;
        }

        // Sobrecarga de Cargar: asigna texturas y además define x e y iniciales
        public void Cargar(Texture2D perritodefrente, Texture2D perritoAtras, Texture2D perritodecostadoizquierdo, Texture2D perritodecostadopderecho, int xInicial, int yInicial)
        {
            this.perritodefrente = perritodefrente;
            this.perritoAtras = perritoAtras;
            this.perritodecostadoizquierdo = perritodecostadoizquierdo;
            this.perritodecostadopderecho = perritodecostadopderecho;
            perritoActual = perritodefrente;
            x = xInicial;
            y = yInicial;
        }

        // Actualiza el movimiento leyendo directamente el estado actual del teclado
        public void Update(GameTime gameTime)
        {
            KeyboardState tecla = Keyboard.GetState(); // Captura qué teclas están presionadas en este frame

            // Revisa si se mantiene apretado Shift izquierdo o derecho para correr
            estaCorriendo = tecla.IsKeyDown(Keys.LeftShift) || tecla.IsKeyDown(Keys.RightShift);

            // Elige la velocidad según si está corriendo o caminando
            if (estaCorriendo)
            {
                velocidad = velocidadSprint;
            }
            else
            {
                velocidad = velocidadNormal;
            }

            seEstaMoviendo = false; // arranca en false; pasa a true si se aprieta alguna dirección

            // Mover a la izquierda (flecha izquierda o A)
            if (tecla.IsKeyDown(Keys.Left) || tecla.IsKeyDown(Keys.A))
            {
                x -= velocidad;
                perritoActual = perritodecostadoizquierdo;
                direccion = "izquierda";
                seEstaMoviendo = true;
            }
            // Mover a la derecha (flecha derecha o D)
            if (tecla.IsKeyDown(Keys.Right) || tecla.IsKeyDown(Keys.D))
            {
                x += velocidad;
                perritoActual = perritodecostadopderecho;
                direccion = "derecha";
                seEstaMoviendo = true;
            }
            // Mover arriba (flecha arriba o W)
            if (tecla.IsKeyDown(Keys.Up) || tecla.IsKeyDown(Keys.W))
            {
                y -= velocidad;
                perritoActual = perritoAtras;
                direccion = "atras";
                seEstaMoviendo = true;
            }
            // Mover abajo (flecha abajo o S)
            if (tecla.IsKeyDown(Keys.Down) || tecla.IsKeyDown(Keys.S))
            {
                y += velocidad;
                perritoActual = perritodefrente;
                direccion = "frente";
                seEstaMoviendo = true;
            }

            // Impide que el perrito se salga de los límites establecidos
            if (x < limiteIzquierda) x = limiteIzquierda;
            if (x > limiteDerecha) x = limiteDerecha;
            if (y < limiteArriba) y = limiteArriba;
            if (y > limiteAbajo) y = limiteAbajo;
        }

        // Sobrecarga de Update: hace lo mismo, pero recibe un KeyboardState ya leído desde afuera
        public void Update(KeyboardState tecla)
        {
            estaCorriendo = tecla.IsKeyDown(Keys.LeftShift) || tecla.IsKeyDown(Keys.RightShift);

            if (estaCorriendo)
            {
                velocidad = velocidadSprint;
            }
            else
            {
                velocidad = velocidadNormal;
            }

            seEstaMoviendo = false;

            if (tecla.IsKeyDown(Keys.Left) || tecla.IsKeyDown(Keys.A))
            {
                x -= velocidad;
                perritoActual = perritodecostadoizquierdo;
                direccion = "izquierda";
                seEstaMoviendo = true;
            }
            if (tecla.IsKeyDown(Keys.Right) || tecla.IsKeyDown(Keys.D))
            {
                x += velocidad;
                perritoActual = perritodecostadopderecho;
                direccion = "derecha";
                seEstaMoviendo = true;
            }
            if (tecla.IsKeyDown(Keys.Up) || tecla.IsKeyDown(Keys.W))
            {
                y -= velocidad;
                perritoActual = perritoAtras;
                direccion = "atras";
                seEstaMoviendo = true;
            }
            if (tecla.IsKeyDown(Keys.Down) || tecla.IsKeyDown(Keys.S))
            {
                y += velocidad;
                perritoActual = perritodefrente;
                direccion = "frente";
                seEstaMoviendo = true;
            }

            if (x < limiteIzquierda) x = limiteIzquierda;
            if (x > limiteDerecha) x = limiteDerecha;
            if (y < limiteArriba) y = limiteArriba;
            if (y > limiteAbajo) y = limiteAbajo;
        }

        // Métodos individuales para mover en una dirección (útiles si querés moverlo por código o botones)
        public void MoverIzquierda()
        {
            x -= velocidad;
            perritoActual = perritodecostadoizquierdo;
            direccion = "izquierda";
            seEstaMoviendo = true;
        }

        public void MoverDerecha()
        {
            x += velocidad;
            perritoActual = perritodecostadopderecho;
            direccion = "derecha";
            seEstaMoviendo = true;
        }

        public void MoverArriba()
        {
            y -= velocidad;
            perritoActual = perritoAtras;
            direccion = "atras";
            seEstaMoviendo = true;
        }

        public void MoverAbajo()
        {
            y += velocidad;
            perritoActual = perritodefrente;
            direccion = "frente";
            seEstaMoviendo = true;
        }

        // Activa manualmente el sprint (velocidad rápida)
        public void ActivarSprint()
        {
            estaCorriendo = true;
            velocidad = velocidadSprint;
        }

        // Vuelve manualmente a la velocidad normal
        public void DesactivarSprint()
        {
            estaCorriendo = false;
            velocidad = velocidadNormal;
        }

        // Cambia los valores de velocidad normal y sprint, y aplica el que corresponda según estaCorriendo
        public void CambiarVelocidad(int nuevaNormal, int nuevaSprint)
        {
            velocidadNormal = nuevaNormal;
            velocidadSprint = nuevaSprint;
            if (estaCorriendo)
            {
                velocidad = velocidadSprint;
            }
            else
            {
                velocidad = velocidadNormal;
            }
        }

        // Cambia la posición (x, y) directamente
        public void CambiarPosicion(int nuevoX, int nuevoY)
        {
            x = nuevoX;
            y = nuevoY;
        }

        // Cambia el ancho y alto con que se dibuja el perrito
        public void CambiarTamano(int nuevoAncho, int nuevoAlto)
        {
            ancho = nuevoAncho;
            alto = nuevoAlto;
        }

        // Cambia los 4 límites de movimiento
        public void CambiarLimites(int izquierda, int derecha, int arriba, int abajo)
        {
            limiteIzquierda = izquierda;
            limiteDerecha = derecha;
            limiteArriba = arriba;
            limiteAbajo = abajo;
        }

        // Restaura la posición, velocidad, dirección y sprite por defecto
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

        // Devuelve un Rectangle con la posición y tamaño actuales (útil para colisiones)
        public Rectangle ObtenerRectangulo()
        {
            return new Rectangle(x, y, ancho, alto);
        }

        // Devuelve la posición (x, y) como un Vector2
        public Vector2 ObtenerPosicion()
        {
            return new Vector2(x, y);
        }

        // Devuelve la dirección actual ("frente", "atras", "izquierda", "derecha")
        public string ObtenerDireccion()
        {
            return direccion;
        }

        // Devuelve true si está corriendo o false si no
        public bool EstaCorriendo()
        {
            return estaCorriendo;
        }

        // Devuelve true si se está moviendo en este momento o false si está quieto
        public bool SeEstaMoviendo()
        {
            return seEstaMoviendo;
        }

        // Dibuja perritoActual en su posición (x, y) con su ancho y alto sin tinte (Color.White)
        public void Dibujar(SpriteBatch spriteBatch)
        {
            spriteBatch.Draw(perritoActual, new Rectangle(x, y, ancho, alto), Color.White);
        }

        // Sobrecarga de Dibujar: dibuja el sprite en coordenadas personalizadas (dibujarX, dibujarY)
        public void Dibujar(SpriteBatch spriteBatch, int dibujarX, int dibujarY)
        {
            spriteBatch.Draw(perritoActual, new Rectangle(dibujarX, dibujarY, ancho, alto), Color.White);
        }

        // Sobrecarga de Dibujar: dibuja el sprite aplicándole un color/tinte (ej: Color.Gray para efecto)
        public void Dibujar(SpriteBatch spriteBatch, Color color)
        {
            spriteBatch.Draw(perritoActual, new Rectangle(x, y, ancho, alto), color);
        }
    }
}
