using System.Collections.Generic;

namespace MascotaVirtual
{
    public class Estructuras
    {
        // Arreglo que almacena las acciones que puede realizar la mascota.
        // Cada posición corresponde a una fila de la matriz "efectos".
        public string[] acciones = { "alimentar", "jugar", "asear", "dormir" };

        // Matriz de efectos de cada acción sobre los atributos de la mascota.
        // Cada fila representa una acción y cada columna un estado.
        //
        // Columnas:
        // [0] Hambre
        // [1] Diversión
        // [2] Higiene
        // [3] Energía
        // [4] Felicidad
        //
        // Ejemplo:
        // Alimentar -> reduce hambre (-30) y aumenta felicidad (+10).
        public int[,] efectos = {
            { -30, 0,  0,   0,   10 },  // alimentar
            {  10, 40, -10, -20,  5 },  // jugar
            {   0, 0,  50, -10,   5 },  // asear
            { -10, 0,  0,   50,  10 }   // dormir
        };

        // Lista enlazada que guarda el historial de acciones realizadas.
        // Permite agregar registros dinámicamente sin definir un tamaño fijo.
        public LinkedList<string> logs = new LinkedList<string>();
    }
}
