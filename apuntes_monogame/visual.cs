// Visual.cs - Firulais + reacciones + accesorios
// solo usa cuadrado + letra, sin fotos
using Microsoft.Xna.Framework; // tipos básicos de MonoGame/XNA (Color, Rectangle, Vector2)
using Microsoft.Xna.Framework.Graphics; // herramientas gráficas (SpriteBatch, SpriteFont, Texture2D)

namespace MascotaVirtual // espacio de nombres del proyecto
{
    public class Visual // clase encargada de dibujar a la mascota, barras y fondos
    {
        SpriteBatch spriteBatch; // objeto para dibujar sprites y textos en pantalla
        SpriteFont letra; // fuente tipográfica cargada para escribir texto
        Texture2D cuadrado; // textura base (de 1x1) estirada y coloreada para formar rectángulos

        public Visual(SpriteBatch sb, SpriteFont f, Texture2D c) // constructor que recibe los recursos gráficos ya creados
        { spriteBatch = sb; letra = f; cuadrado = c; } // guarda las referencias en los campos de la clase

        // accesorio: -1 ninguno, 0 comer, 1 jugar, 2 asear, 3 dormir
        public void DibujarTodo(Mascota m, int accesorio, int salto) // dibuja el cuerpo, cara, reacciones y accesorios de la mascota
        {
            string estado = m.Estado(); // obtiene el estado actual ("feliz", "triste", "muerto", etc.)
            int x = 450, y = 150 - salto; // posición base en X e Y; restar "salto" hace que suba en pantalla

            Color cuerpo = Color.Brown; // color por defecto del cuerpo: marrón
            if (estado == "sucio") cuerpo = Color.Olive; // si está sucio, cambia el color a oliva
            if (estado == "enfermo") cuerpo = Color.PaleVioletRed; // si está enfermo, cambia a rosa violáceo pálido
            if (estado == "muerto") cuerpo = Color.Gray; // si está muerto, cambia a gris

            // --- FIRULAIS ---
            spriteBatch.Draw(cuadrado, new Rectangle(x, y, 150, 100), cuerpo); // dibuja el torso (150x100)
            spriteBatch.Draw(cuadrado, new Rectangle(x + 25, y - 50, 100, 60), cuerpo); // dibuja la cabeza arriba del torso
            spriteBatch.Draw(cuadrado, new Rectangle(x + 10, y - 50, 20, 40), Color.Black); // dibuja la oreja izquierda negra
            spriteBatch.Draw(cuadrado, new Rectangle(x + 120, y - 50, 20, 40), Color.Black); // dibuja la oreja derecha negra
            spriteBatch.Draw(cuadrado, new Rectangle(x + 10, y + 100, 30, 20), Color.Black); // dibuja pata delantera izquierda
            spriteBatch.Draw(cuadrado, new Rectangle(x + 110, y + 100, 30, 20), Color.Black); // dibuja pata delantera derecha
            spriteBatch.Draw(cuadrado, new Rectangle(x + 150, y + 20, 30, 10), Color.Black); // dibuja la cola a la derecha
            spriteBatch.Draw(cuadrado, new Rectangle(x + 25, y + 10, 100, 10), Color.Red); // collar // dibuja un collar rojo en el cuello

            // --- CARA SEGUN ESTADO ---
            if (estado == "muerto") // si está muerto
            {
                spriteBatch.DrawString(letra, "X       X", new Vector2(x + 45, y - 35), Color.Black); // dibuja ojos en "X"
                spriteBatch.DrawString(letra, "X_X", new Vector2(x + 65, y - 5), Color.Black); // dibuja boca/expresión "X_X"
            }
            else if (estado == "cansado" || accesorio == 3) // si está cansado o durmiendo (accesorio 3)
            {
                spriteBatch.DrawString(letra, "-       -", new Vector2(x + 45, y - 35), Color.Black); // dibuja ojos cerrados "-"
                spriteBatch.DrawString(letra, "zZz", new Vector2(x + 65, y - 5), Color.Black); // dibuja "zZz"
            }
            else // en cualquier otro estado vivo y despierto
            {
                spriteBatch.Draw(cuadrado, new Rectangle(x + 50, y - 30, 10, 10), Color.Black); // ojo izquierdo (cuadrado negro de 10x10)
                spriteBatch.Draw(cuadrado, new Rectangle(x + 100, y - 30, 10, 10), Color.Black); // ojo derecho (cuadrado negro de 10x10)
                string boca = ":)"; // boca por defecto (feliz)
                if (estado == "triste") boca = ":("; // boca triste si el estado es "triste"
                if (estado == "enfermo") boca = ":S"; // boca dudosa/malestar si está "enfermo"
                if (estado == "hambriento") boca = ":O"; // boca abierta si tiene hambre
                spriteBatch.DrawString(letra, boca, new Vector2(x + 65, y - 5), Color.Black); // dibuja la boca elegida
            }

            // --- REACCIONES SOLAS ---
            if (estado == "hambriento") spriteBatch.DrawString(letra, "tengo hambre!", new Vector2(x - 10, y - 80), Color.Red); // cartel de hambre en rojo
            if (estado == "sucio") spriteBatch.DrawString(letra, "zzz", new Vector2(x + 160, y - 40), Color.Green); // texto de olor/ambiente en verde
            if (estado == "triste") spriteBatch.DrawString(letra, "lagrima", new Vector2(x + 140, y - 20), Color.Cyan); // texto de lágrima en cian
            if (estado == "enfermo") // si está enfermo, dibuja una cruz médica
            {
                spriteBatch.Draw(cuadrado, new Rectangle(x + 45, y - 55, 20, 20), Color.White); // fondo blanco de la cruz
                spriteBatch.Draw(cuadrado, new Rectangle(x + 52, y - 55, 6, 20), Color.Red); // barra vertical roja de la cruz
            }

            // --- ACCESORIOS ---
            if (accesorio == 0) // COMER // cuando se está alimentando
            {
                spriteBatch.Draw(cuadrado, new Rectangle(x - 20, y + 120, 120, 20), Color.White); // plato blanco
                spriteBatch.Draw(cuadrado, new Rectangle(x, y + 105, 15, 15), Color.Brown); // trozo de comida 1
                spriteBatch.Draw(cuadrado, new Rectangle(x + 30, y + 105, 15, 15), Color.Brown); // trozo de comida 2
                spriteBatch.Draw(cuadrado, new Rectangle(x + 60, y + 105, 15, 15), Color.Brown); // trozo de comida 3
                spriteBatch.DrawString(letra, "nom nom!", new Vector2(x + 10, y + 80), Color.Yellow); // texto al comer
            }
            if (accesorio == 1) // JUGAR // cuando está jugando
            {
                spriteBatch.Draw(cuadrado, new Rectangle(x + 170, y + 80, 35, 35), Color.Red); // pelota roja
                spriteBatch.Draw(cuadrado, new Rectangle(x + 182, y + 80, 10, 35), Color.White); // franja blanca en la pelota
                spriteBatch.DrawString(letra, "a jugar!", new Vector2(x + 140, y + 50), Color.Green); // texto al jugar
            }
            if (accesorio == 2) // ASEAR // cuando se está bañando/aseando
            {
                spriteBatch.Draw(cuadrado, new Rectangle(x - 20, y - 20, 15, 15), Color.Cyan); // burbuja/gota celeste 1
                spriteBatch.Draw(cuadrado, new Rectangle(x + 140, y - 30, 20, 20), Color.Cyan); // burbuja/gota celeste 2
                spriteBatch.DrawString(letra, "limpio!", new Vector2(x + 40, y - 80), Color.Cyan); // texto al asear
            }
            if (accesorio == 3) // DORMIR // cuando está durmiendo
            {
                spriteBatch.DrawString(letra, "Z", new Vector2(x + 140, y - 70), Color.White); // "Z" 1
                spriteBatch.DrawString(letra, "Z", new Vector2(x + 160, y - 95), Color.White); // "Z" 2 más arriba
                spriteBatch.DrawString(letra, "Z", new Vector2(x + 180, y - 120), Color.White); // "Z" 3 más arriba
            }
        }

        public void DibujarBarra(int x, int y, int valor, Color color) // dibuja una barra de progreso de 0 a 100 (ancho máximo 200 px)
        {
            spriteBatch.Draw(cuadrado, new Rectangle(x, y, 200, 20), Color.Gray); // fondo gris de la barra (representa el 100% = 200 px)
            spriteBatch.Draw(cuadrado, new Rectangle(x, y, valor * 2, 20), color); // relleno proporcional según "valor" (cada punto = 2 píxeles)
        }

        public Color ColorFondo(string estado, int accesorio) // elige el color de fondo de la pantalla según estado o si duerme
        {
            if (estado == "enfermo") return Color.DarkRed; // rojo oscuro si está enfermo
            if (estado == "triste") return Color.Gray; // gris si está triste
            if (estado == "cansado" || accesorio == 3) return Color.DarkBlue; // azul oscuro si está cansado o durmiendo
            return Color.CornflowerBlue; // azul celeste por defecto
        }
    } // cierra la clase Visual
} // cierra el namespace MascotaVirtual
