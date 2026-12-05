// Guardado.cs - TXT + MySQL con MySqlConnector
using System; // para usar DateTime y Convert
using System.IO; // para escribir archivos de texto (StreamWriter)
using MySqlConnector; // librería para conectarse y ejecutar consultas en MySQL

namespace MascotaVirtual // espacio de nombres del proyecto
{
    public class Guardado // clase encargada de persistir datos en archivo TXT y en base de datos MySQL
    {
        string conexion = "server=localhost;database=MascotaVirtual;user=root;password=1234;"; // cadena de conexión a la base de datos local

        public void GuardarTxt(string texto) // guarda una línea con fecha y hora en un archivo de respaldo
        {
            using (StreamWriter w = new StreamWriter("backup.txt", true)) // abre o crea "backup.txt" en modo agregar ("true") y lo cierra al salir del bloque
                w.WriteLine(DateTime.Now + " - " + texto); // escribe la fecha/hora actual junto con el texto recibido
        }

        // CREATE: jugador
        public int CrearJugador(string nombre) // inserta un jugador en la BD y devuelve su ID generado
        {
            using (MySqlConnection con = new MySqlConnection(conexion)) // crea y abre la conexión con MySQL
            {
                con.Open(); // establece la conexión efectiva con el servidor
                string sql = "insert into players (nombre) values (@n); select last_insert_id();"; // inserta el nombre y pide el último ID auto-incremental
                using (MySqlCommand cmd = new MySqlCommand(sql, con)) // prepara el comando SQL asociado a la conexión
                {
                    cmd.Parameters.AddWithValue("@n", nombre); // reemplaza el parámetro @n de forma segura (evita inyección SQL)
                    return Convert.ToInt32(cmd.ExecuteScalar()); // ejecuta la consulta, toma el primer valor devuelto (el ID) y lo convierte a int
                }
            }
        }

        // CREATE: mascota
        public int CrearMascota(int idJugador, string nombreMascota) // crea una mascota vinculada a un jugador y devuelve su ID
        {
            using (MySqlConnection con = new MySqlConnection(conexion)) // crea la conexión a MySQL
            {
                con.Open(); // abre la conexión
                string sql = "insert into pets (idplayer, nombre, hambre, diversion, higiene, energia, salud) values (@id, @n, 50, 50, 50, 50, 80); select last_insert_id();"; // inserta la mascota con valores iniciales y devuelve su ID
                using (MySqlCommand cmd = new MySqlCommand(sql, con)) // crea el comando SQL
                {
                    cmd.Parameters.AddWithValue("@id", idJugador); // asigna el ID del jugador dueño
                    cmd.Parameters.AddWithValue("@n", nombreMascota); // asigna el nombre de la mascota
                    return Convert.ToInt32(cmd.ExecuteScalar()); // ejecuta y devuelve el ID de la nueva mascota
                }
            }
        }

        // CREATE: guardar cada accion
        public void GuardarAccion(int idMascota, string accion) // registra en la BD cada acción realizada sobre la mascota
        {
            using (MySqlConnection con = new MySqlConnection(conexion)) // crea la conexión
            {
                con.Open(); // abre la conexión
                string sql = "insert into actions_log (idpet, accion, fecha) values (@id, @a, now())"; // inserta el ID de mascota, la acción y la fecha/hora actual del servidor SQL (now())
                using (MySqlCommand cmd = new MySqlCommand(sql, con)) // crea el comando
                {
                    cmd.Parameters.AddWithValue("@id", idMascota); // asigna @id
                    cmd.Parameters.AddWithValue("@a", accion); // asigna @a
                    cmd.ExecuteNonQuery(); // ejecuta una consulta de escritura (INSERT/UPDATE/DELETE) que no devuelve filas
                }
            }
        }

        // READ: con JOIN
        public void LeerMascotas() // consulta y muestra en consola cada jugador junto con su mascota
        {
            using (MySqlConnection con = new MySqlConnection(conexion)) // crea la conexión
            {
                con.Open(); // abre la conexión
                string sql = "select players.nombre as jugador, pets.nombre as mascota from players inner join pets on pets.idplayer = players.idplayer"; // une "players" y "pets" por el ID del jugador
                using (MySqlCommand cmd = new MySqlCommand(sql, con)) // crea el comando SELECT
                {
                    using (MySqlDataReader lector = cmd.ExecuteReader()) // ejecuta la consulta y obtiene un lector de filas
                    {
                        while (lector.Read()) // lee fila por fila mientras haya resultados
                            Console.WriteLine(lector["jugador"] + " - " + lector["mascota"]); // imprime en consola el nombre del jugador y el de su mascota
                    }
                }
            }
        }

        // UPDATE: actualizar numeros
        public void ActualizarMascota(Mascota m, int idMascota) // actualiza las estadísticas actuales de una mascota en la BD
        {
            using (MySqlConnection con = new MySqlConnection(conexion)) // crea la conexión
            {
                con.Open(); // abre la conexión
                string sql = "update pets set hambre=@h, diversion=@d, higiene=@hi, energia=@e, salud=@s where idpet=@id"; // modifica las columnas de estadísticas solo para la mascota con idpet = @id
                using (MySqlCommand cmd = new MySqlCommand(sql, con)) // crea el comando UPDATE
                {
                    cmd.Parameters.AddWithValue("@h", m.hambre); // pasa el valor actual de hambre
                    cmd.Parameters.AddWithValue("@d", m.diversion); // pasa el valor actual de diversión
                    cmd.Parameters.AddWithValue("@hi", m.higiene); // pasa el valor actual de higiene
                    cmd.Parameters.AddWithValue("@e", m.energia); // pasa el valor actual de energía
                    cmd.Parameters.AddWithValue("@s", m.salud); // pasa el valor actual de salud
                    cmd.Parameters.AddWithValue("@id", idMascota); // filtra qué registro actualizar
                    cmd.ExecuteNonQuery(); // ejecuta el UPDATE en la base de datos
                }
            }
        }

        // DELETE
        public void BorrarSesion(int id) // elimina un registro de sesión según su ID
        {
            using (MySqlConnection con = new MySqlConnection(conexion)) // crea la conexión
            {
                con.Open(); // abre la conexión
                using (MySqlCommand cmd = new MySqlCommand("delete from sessions where idsession=@id", con)) // prepara el DELETE filtrado por idsession
                {
                    cmd.Parameters.AddWithValue("@id", id); // asigna el ID de la sesión a borrar
                    cmd.ExecuteNonQuery(); // ejecuta el borrado en la base de datos
                }
            }
        }

        // STORE PROCEDURE
        public string LlamarAlimentar(int idMascota) // ejecuta el procedimiento almacenado "sp_alimentar" y recupera el mensaje de salida
        {
            using (MySqlConnection con = new MySqlConnection(conexion)) // crea la conexión
            {
                con.Open(); // abre la conexión
                using (MySqlCommand cmd = new MySqlCommand("call sp_alimentar(@id, @msg)", con)) // llama al stored procedure pasando @id de entrada y @msg de salida
                {
                    cmd.Parameters.AddWithValue("@id", idMascota); // asigna el ID de la mascota
                    cmd.Parameters.Add("@msg", MySqlDbType.VarChar, 100).Direction = System.Data.ParameterDirection.Output; // define @msg como parámetro de salida (OUTPUT) tipo VARCHAR(100)
                    cmd.ExecuteNonQuery(); // ejecuta el procedimiento almacenado
                    return cmd.Parameters["@msg"].Value.ToString(); // devuelve el mensaje generado por el procedimiento como string
                }
            }
        }
    } // cierra la clase Guardado
} // cierra el namespace MascotaVirtual
