namespace MascotaVirtual
{
    // Clase que contiene algoritmos clásicos de búsqueda,
    // ordenamiento y recursividad.
    public class Algoritmos
    {
        // BÚSQUEDA SECUENCIAL
        // Recorre el arreglo elemento por elemento
        // hasta encontrar el valor buscado.
        // Devuelve la posición encontrada o -1 si no existe.
        public int BuscarSecuencial(string[] n, string buscar)
        {
            for (int i = 0; i < n.Length; i++)
                if (n[i] == buscar)
                    return i;

            return -1;
        }

        // BÚSQUEDA BINARIA
        // Funciona solamente sobre arreglos ordenados.
        // Divide el arreglo en mitades hasta encontrar el valor.
        // Devuelve la posición o -1 si no lo encuentra.
        public int BuscarBinaria(int[] n, int buscar)
        {
            int ini = 0;
            int fin = n.Length - 1;

            while (ini <= fin)
            {
                int medio = (ini + fin) / 2;

                if (n[medio] == buscar)
                    return medio;

                if (n[medio] < buscar)
                    ini = medio + 1;
                else
                    fin = medio - 1;
            }

            return -1;
        }

        // MÉTODO BURBUJA
        // Ordena el arreglo de menor a mayor.
        // Compara elementos vecinos e intercambia posiciones.
        public void Burbuja(int[] n)
        {
            for (int i = 0; i < n.Length - 1; i++)
            {
                for (int j = 0; j < n.Length - 1 - i; j++)
                {
                    if (n[j] > n[j + 1])
                    {
                        int a = n[j];
                        n[j] = n[j + 1];
                        n[j + 1] = a;
                    }
                }
            }
        }

        // MÉTODO DE INSERCIÓN
        // Va tomando elementos y los inserta
        // en la posición correcta dentro de la parte ordenada.
        public void Insercion(int[] n)
        {
            for (int i = 1; i < n.Length; i++)
            {
                int aux = n[i];
                int j = i - 1;

                while (j >= 0 && n[j] > aux)
                {
                    n[j + 1] = n[j];
                    j--;
                }

                n[j + 1] = aux;
            }
        }

        // MÉTODO DE SELECCIÓN
        // Busca el menor elemento y lo coloca
        // en la primera posición disponible.
        public void Seleccion(int[] n)
        {
            for (int i = 0; i < n.Length - 1; i++)
            {
                int menor = i;

                for (int j = i + 1; j < n.Length; j++)
                {
                    if (n[j] < n[menor])
                        menor = j;
                }

                int aux = n[i];
                n[i] = n[menor];
                n[menor] = aux;
            }
        }

        // MÉTODO RECURSIVO
        // Suma los elementos de un arreglo utilizando recursividad.
        // n indica cuántos elementos se deben sumar.
        public int SumarFelicidad(int[] f, int n)
        {
            // Caso base:
            // cuando no quedan elementos por sumar.
            if (n <= 0)
                return 0;

            // Caso recursivo:
            // suma el último elemento y se llama nuevamente.
            return f[n - 1] + SumarFelicidad(f, n - 1);
        }
    }
}
