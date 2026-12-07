// Estructuras.cs - array 1d, array 2d, lista enlazada
// Importa las colecciones genéricas de C#, donde se encuentra LinkedList<T>
using System.Collections.Generic;

namespace MascotaVirtual
{
    // Clase que agrupa distintas estructuras de datos para manejar acciones, efectos e historial
    public class Estructuras
    {
        // ARRAY 1D (unidimensional): lista fija de nombres de acciones posibles
        // Índices: [0] = "alimentar", [1] = "jugar", [2] = "asear", [3] = "dormir"
        public string[] acciones = { "alimentar", "jugar", "asear", "dormir" };

        // ARRAY 2D (bidimensional / matriz): filas y columnas de números enteros
        // fila = índice de acción (0 a 3)
        // columna = estadística (0: hambre, 1: diversión, 2: higiene, 3: energía, 4: salud)
        public int[,] efectos = {
            { -30, 0,  0,   0,   10 }, // fila 0 -> alimentar: baja hambre en 30, sube salud en 10
            {  10, 40, -10, -20,  5 }, // fila 1 -> jugar: sube hambre 10 y diversión 40; baja higiene 10 y energía 20; sube salud 5
            {   0, 0,  50, -10,   5 }, // fila 2 -> asear: sube higiene 50, baja energía 10, sube salud 5
            { -10, 0,  0,   50,  10 }  // fila 3 -> dormir: baja hambre 10, sube energía 50 y salud 10
        };

        // LISTA ENLAZADA: colección dinámica donde cada elemento apunta al siguiente/anterior
        // Ideal para ir agregando registros (logs) de acciones sin tener un tamaño fijo previo
        public LinkedList<string> logs = new LinkedList<string>();
    }
}
