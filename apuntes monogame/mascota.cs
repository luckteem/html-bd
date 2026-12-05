// Mascota.cs - registro + estado
// el Estado() es lo que usa Visual.cs para cambiar la cara
using System; // importa funciones básicas de .NET (como Math.Clamp)

namespace MascotaVirtual // agrupa las clases del proyecto bajo este nombre
{
    public struct Mascota // define un "struct" (tipo de dato liviano) para representar la mascota
    {
        public string nombre; // guarda el nombre de la mascota
        public int hambre, diversion, higiene, energia, salud; // declara las 5 estadísticas numéricas en una sola línea

        public Mascota(string n) // constructor: se ejecuta al crear una nueva Mascota pasando su nombre "n"
        {
            nombre = n; // asigna el nombre recibido
            hambre = 50; diversion = 50; // inicia hambre y diversión en 50
            higiene = 50; energia = 50; salud = 80; // inicia higiene y energía en 50, y salud en 80
        }

        public void Limitar() // método que evita que los valores se vayan fuera del rango 0 a 100
        {
            hambre = Math.Clamp(hambre, 0, 100); // si hambre < 0 queda en 0; si > 100 queda en 100
            diversion = Math.Clamp(diversion, 0, 100); // acota diversión entre 0 y 100
            higiene = Math.Clamp(higiene, 0, 100); // acota higiene entre 0 y 100
            energia = Math.Clamp(energia, 0, 100); // acota energía entre 0 y 100
            salud = Math.Clamp(salud, 0, 100); // acota salud entre 0 y 100
        }

        public string Estado() // devuelve un texto con el estado actual según prioridades (de más grave a más normal)
        {
            if (salud <= 0) return "muerto"; // prioridad máxima: si no tiene salud, está muerto
            if (salud < 30) return "enfermo"; // si la salud es baja (menor a 30), está enfermo
            if (diversion < 30) return "triste"; // si está poco divertido, está triste
            if (hambre > 80) return "hambriento"; // si el hambre supera 80, está hambriento
            if (higiene < 30) return "sucio"; // si tiene poca higiene, está sucio
            if (energia < 30) return "cansado"; // si tiene poca energía, está cansado
            return "feliz"; // si no se cumple nada de lo anterior, está feliz
        }
    } // cierra el struct Mascota
} // cierra el namespace MascotaVirtual
