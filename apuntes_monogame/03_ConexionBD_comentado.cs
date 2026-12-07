using System;
using System.Data;
using MySql.Data.MySqlClient; // Librería oficial MySql.Data (NuGet)

namespace MascotaVirtual
{
    // Clase encargada de comunicar C# / MonoGame con MySQL
    public class ConexionBD
    {
        // Cadena de conexión con servidor, puerto, base de datos, usuario y clave
        private readonly string _cadenaConexion =
            "Server=localhost;Port=3306;Database=mascota_virtual;Uid=root;Pwd=;";

        // Llama a un Stored Procedure (ej: sp_alimentar) y guarda la acción en MySQL
        public void EjecutarAccion(string nombreSP, int idPlayer, int idPet, int idSession, string detalleAccion)
        {
            try
            {
                // 'using' asegura que la conexión se cierre sola al terminar el bloque
                using (MySqlConnection con = new MySqlConnection(_cadenaConexion))
                {
                    con.Open(); // Abre la conexión con MySQL

                    // Configura el comando para llamar a un Procedimiento Almacenado
                    using (MySqlCommand cmd = new MySqlCommand(nombreSP, con))
                    {
                        cmd.CommandType = CommandType.StoredProcedure;

                        // Pasamos los parámetros de entrada (IN) definidos en el SP
                        cmd.Parameters.AddWithValue("@p_id_player", idPlayer);
                        cmd.Parameters.AddWithValue("@p_id_pet", idPet);
                        cmd.Parameters.AddWithValue("@p_id_session", idSession);

                        // Ejecuta el procedimiento en la base de datos
                        cmd.ExecuteNonQuery();
                    }
                }
            }
            catch (Exception ex)
            {
                // Si MySQL está apagado, muestra el error en la consola de salida sin cerrar el juego
                Console.WriteLine("Error al guardar acción (" + detalleAccion + "): " + ex.Message);
            }
        }
    }
}
