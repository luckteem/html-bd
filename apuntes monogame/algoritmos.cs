// Algoritmos.cs - busquedas, ordenamiento y recursion
namespace MascotaVirtual // espacio de nombres del proyecto
{
    public class Algoritmos // clase que contiene métodos de búsqueda, ordenamiento y recursividad
    {
        // busqueda secuencial O(n)
        public int BuscarSecuencial(string[] n, string buscar) // recorre un arreglo de texto uno por uno hasta encontrar "buscar"
        {
            for (int i = 0; i < n.Length; i++) // empieza en índice 0 y avanza hasta el final del arreglo
                if (n[i] == buscar) return i; // si coincide el elemento actual con lo buscado, devuelve su posición (índice)
            return -1; // si terminó el bucle y no lo encontró, devuelve -1
        }

        // busqueda binaria O(log n), solo si esta ordenado
        public int BuscarBinaria(int[] n, int buscar) // divide el arreglo ordenado a la mitad en cada paso para buscar más rápido
        {
            int ini = 0, fin = n.Length - 1; // define el límite inicial (0) y final (último índice)
            while (ini <= fin) // repite mientras el rango de búsqueda sea válido
            {
                int medio = (ini + fin) / 2; // calcula el índice del medio del rango actual
                if (n[medio] == buscar) return medio; // si el valor del medio es el buscado, devuelve su índice
                if (n[medio] < buscar) ini = medio + 1; // si es menor, descarta la mitad izquierda y busca a la derecha
                else fin = medio - 1; // si es mayor, descarta la mitad derecha y busca a la izquierda
            }
            return -1; // si no lo encontró en el arreglo, devuelve -1
        }

        // burbuja O(n2)
        public void Burbuja(int[] n) // ordena de menor a mayor comparando pares vecinos e intercambiándolos
        {
            for (int i = 0; i < n.Length - 1; i++) // controla la cantidad de pasadas sobre el arreglo
                for (int j = 0; j < n.Length - 1 - i; j++) // compara elementos adyacentes (los mayores van "subiendo" al final)
                    if (n[j] > n[j + 1]) { int a = n[j]; n[j] = n[j + 1]; n[j + 1] = a; } // intercambia n[j] y n[j+1] usando una variable temporal "a"
        }

        // ordenamiento por insercion O(n2)
        public void Insercion(int[] n) // ordena tomando cada elemento y ubicándolo en su lugar correcto dentro de la parte ya ordenada
        {
            for (int i = 1; i < n.Length; i++) // empieza desde el segundo elemento (índice 1)
            {
                int aux = n[i]; // guarda el valor actual a insertar
                int j = i - 1; // apunta al elemento inmediatamente anterior
                while (j >= 0 && n[j] > aux) { n[j + 1] = n[j]; j--; } // desplaza hacia la derecha los números mayores que "aux"
                n[j + 1] = aux; // inserta "aux" en el hueco que quedó libre
            }
        }

        // ordenamiento por seleccion O(n2)
        public void Seleccion(int[] n) // en cada vuelta busca el valor más chico restante y lo pone en su posición
        {
            for (int i = 0; i < n.Length - 1; i++) // recorre cada posición donde irá el siguiente mínimo
            {
                int menor = i; // asume inicialmente que el menor está en la posición "i"
                for (int j = i + 1; j < n.Length; j++) // revisa el resto del arreglo buscando un número más chico
                    if (n[j] < n[menor]) menor = j; // actualiza "menor" si encuentra un valor más bajo
                int aux = n[i]; n[i] = n[menor]; n[menor] = aux; // intercambia el elemento actual con el menor encontrado
            }
        }

        // recursion: se llama a si misma
        public int SumarFelicidad(int[] f, int n) // suma los primeros "n" elementos del arreglo "f" de forma recursiva
        {
            if (n <= 0) return 0; // caso base: si no quedan elementos por sumar, corta la recursión devolviendo 0
            return f[n - 1] + SumarFelicidad(f, n - 1); // suma el elemento actual y vuelve a llamarse con "n - 1"
        }
    } // cierra la clase Algoritmos
} // cierra el namespace MascotaVirtual
