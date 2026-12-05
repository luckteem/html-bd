// Estructuras.cs - array 1d, array 2d, pila, cola, lista enlazada
using System.Collections.Generic; // importa colecciones como Stack, Queue y LinkedList

namespace MascotaVirtual // mismo espacio de nombres que el resto del proyecto
{
    public class Estructuras // clase que reúne distintas estructuras de datos
    {
        // array 1d
        public string[] acciones = { "alimentar", "jugar", "asear", "dormir" }; // arreglo unidimensional con los nombres de las acciones (índices 0 a 3)

        // array 2d: fila = accion, columna = hambre, diversion, higiene, energia, salud
        public int[,] efectos = { // matriz (arreglo bidimensional) de 4 filas por 5 columnas
            { -30, 0, 0, 0, 10 },    // fila 0 ("alimentar"): baja hambre en 30 y sube salud en 10
            { 10, 40, -10, -20, 5 }, // fila 1 ("jugar"): sube hambre 10 y diversión 40; baja higiene 10 y energía 20; sube salud 5
            { 0, 0, 50, -10, 5 },    // fila 2 ("asear"): sube higiene 50 y salud 5; baja energía 10
            { -10, 0, 0, 50, 10 } }; // fila 3 ("dormir"): baja hambre 10; sube energía 50 y salud 10 (cierra la matriz)

        // pila: ultimo que entra, primero que sale
        public Stack<string> historial = new Stack<string>(); // crea una pila (LIFO) para guardar el historial de acciones
        // cola: primero que entra, primero que sale
        public Queue<string> eventos = new Queue<string>(); // crea una cola (FIFO) para manejar eventos en orden de llegada
        // lista enlazada
        public LinkedList<string> logs = new LinkedList<string>(); // crea una lista doblemente enlazada para registros (logs)
    } // cierra la clase Estructuras
} // cierra el namespace MascotaVirtual
