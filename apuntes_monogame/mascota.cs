using System;

namespace MascotaVirtual
{
    // Struct que representa una mascota virtual.
    // Guarda todos los atributos principales de la mascota.
    public struct Mascota
    {
        // Nombre de la mascota.
        public string nombre;

        // Estadísticas de la mascota.
        public int hambre, diversion, higiene, energia, salud;

        // Constructor.
        // Se ejecuta al crear una nueva mascota.
        // Inicializa los atributos con valores por defecto.
        public Mascota(string n)
        {
            nombre = n;

            hambre = 50;
            diversion = 50;
            higiene = 50;
            energia = 50;
            salud = 80;
        }

        // Evita que las estadísticas superen los límites permitidos.
        // Todos los valores quedan entre 0 y 100.
        public void Limitar()
        {
            hambre = Math.Clamp(hambre, 0, 100);
            diversion = Math.Clamp(diversion, 0, 100);
            higiene = Math.Clamp(higiene, 0, 100);
            energia = Math.Clamp(energia, 0, 100);
            salud = Math.Clamp(salud, 0, 100);
        }

        // Determina el estado actual de la mascota
        // según sus estadísticas.
        public string Estado()
        {
            // Si no tiene salud está muerta.
            if (salud <= 0)
                return "muerto";

            // Salud baja.
            if (salud < 30)
                return "enfermo";

            // Poca diversión.
            if (diversion < 30)
                return "triste";

            // Mucha hambre.
            if (hambre > 80)
                return "hambriento";

            // Mala higiene.
            if (higiene < 30)
                return "sucio";

            // Poca energía.
            if (energia < 30)
                return "cansado";

            // Si ninguna condición anterior se cumple.
            return "feliz";
        }
    }
}
