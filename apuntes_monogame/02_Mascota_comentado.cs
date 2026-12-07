using System;

namespace MascotaVirtual
{
    // Clase que representa a la mascota virtual y controla sus estadísticas
    public class Mascota
    {
        public string Nombre { get; set; }
        public int Hambre { get; private set; }    // 0 = mucha hambre, 100 = satisfecho
        public int Energia { get; private set; }   // 0 = agotado, 100 = descansado
        public int Felicidad { get; private set; } // 0 = triste, 100 = muy feliz
        public int Higiene { get; private set; }   // 0 = sucio, 100 = limpio
        public int Salud { get; private set; }     // Promedio general de bienestar

        // Constructor: inicializa a Firulais con valores saludables
        public Mascota(string nombre)
        {
            Nombre = nombre;
            Hambre = 80;
            Energia = 80;
            Felicidad = 80;
            Higiene = 80;
            RecalcularSalud();
        }

        // Acción 1: Alimentar sube hambre y un poco de felicidad
        public void Alimentar()
        {
            Hambre = Math.Clamp(Hambre + 20, 0, 100);
            Felicidad = Math.Clamp(Felicidad + 5, 0, 100);
            Higiene = Math.Clamp(Higiene - 5, 0, 100);
            RecalcularSalud();
        }

        // Acción 2: Jugar sube mucho la felicidad, pero gasta energía e higiene
        public void Jugar()
        {
            if (Energia >= 15) // Solo juega si tiene energía suficiente
            {
                Felicidad = Math.Clamp(Felicidad + 20, 0, 100);
                Energia = Math.Clamp(Energia - 15, 0, 100);
                Hambre = Math.Clamp(Hambre - 10, 0, 100);
                Higiene = Math.Clamp(Higiene - 10, 0, 100);
                RecalcularSalud();
            }
        }

        // Acción 3: Limpiar restaura la higiene al máximo
        public void Limpiar()
        {
            Higiene = Math.Clamp(Higiene + 30, 0, 100);
            Felicidad = Math.Clamp(Felicidad + 5, 0, 100);
            RecalcularSalud();
        }

        // Acción 4: Dormir recupera energía
        public void Dormir()
        {
            Energia = Math.Clamp(Energia + 30, 0, 100);
            Hambre = Math.Clamp(Hambre - 10, 0, 100);
            RecalcularSalud();
        }

        // Desgaste natural con el paso del tiempo
        public void PasarTiempo()
        {
            Hambre = Math.Clamp(Hambre - 3, 0, 100);
            Energia = Math.Clamp(Energia - 2, 0, 100);
            Felicidad = Math.Clamp(Felicidad - 2, 0, 100);
            Higiene = Math.Clamp(Higiene - 2, 0, 100);
            RecalcularSalud();
        }

        private void RecalcularSalud()
        {
            Salud = (Hambre + Energia + Felicidad + Higiene) / 4;
        }
    }
}
