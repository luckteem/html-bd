using System;
using System.IO;
using MySqlConnector;

namespace MascotaVirtual
{
    public class Guardado
    {
        // Cadena de conexión a la base de datos MySQL.
        // Contiene el servidor, base de datos, usuario y contraseña.
        string conexion = "server=localhost;database=MascotaVirtual;user=root;password=1234;";

        // Guarda un texto en un archivo de respaldo (backup.txt).
        // El parámetro 'true' permite agregar información sin borrar lo anterior.
        // También registra la fecha y hora actual.
        public void GuardarTxt(string texto)
        {
            using (StreamWriter w = new StreamWriter("backup.txt", true))
                w.WriteLine(DateTime.Now + " - " + texto);
        }

        // Inserta un nuevo jugador en la base de datos.
        // Devuelve el ID generado automáticamente.
        public int CrearJugador(string nombre)
        {
            using (MySqlConnection con = new MySqlConnection(conexion))
            {
                con.Open();

                // Inserta el nombre y obtiene el último ID creado.
                string sql = "insert into players (nombre) values (@n); select last_insert_id();";

                using (MySqlCommand cmd = new MySqlCommand(sql, con))
                {
                    // Parámetro para evitar inyección SQL.
                    cmd.Parameters.AddWithValue("@n", nombre);

                    return Convert.ToInt32(cmd.ExecuteScalar());
                }
            }
        }

        // Crea una mascota asociada a un jugador.
        // Inicializa los atributos con valores predeterminados.
        public int CrearMascota(int idJugador, string nombreMascota)
        {
            using (MySqlConnection con = new MySqlConnection(conexion))
            {
                con.Open();

                string sql = "insert into pets (idplayer, nombre, hambre, diversion, higiene, energia, salud) values (@id, @n, 50, 50, 50, 50, 80); select last_insert_id();";

                using (MySqlCommand cmd = new MySqlCommand(sql, con))
                {
                    cmd.Parameters.AddWithValue("@id", idJugador);
                    cmd.Parameters.AddWithValue("@n", nombreMascota);

                    return Convert.ToInt32(cmd.ExecuteScalar());
                }
            }
        }

        // Guarda en la tabla de historial una acción realizada por la mascota.
        // La fecha se registra automáticamente con NOW().
        public void GuardarAccion(int idMascota, string accion)
        {
            using (MySqlConnection con = new MySqlConnection(conexion))
            {
                con.Open();

                string sql = "insert into actions_log (idpet, accion, fecha) values (@id, @a, now())";

                using (MySqlCommand cmd = new MySqlCommand(sql, con))
                {
                    cmd.Parameters.AddWithValue("@id", idMascota);
                    cmd.Parameters.AddWithValue("@a", accion);

                    cmd.ExecuteNonQuery();
                }
            }
        }

        // Muestra por consola todas las mascotas junto al nombre de su dueño.
        // Utiliza un INNER JOIN para unir las tablas players y pets.
        public void LeerMascotas()
        {
            using (MySqlConnection con = new MySqlConnection(conexion))
            {
                con.Open();

                string sql = "select players.nombre as jugador, pets.nombre as mascota from players inner join pets on pets.idplayer = players.idplayer";

                using (MySqlCommand cmd = new MySqlCommand(sql, con))
                {
                    using (MySqlDataReader lector = cmd.ExecuteReader())
                    {
                        while (lector.Read())
                            Console.WriteLine(lector["jugador"] + " - " + lector["mascota"]);
                    }
                }
            }
        }

        // Actualiza los atributos actuales de una mascota en la base de datos.
        // Toma los valores del objeto Mascota recibido por parámetro.
        public void ActualizarMascota(Mascota m, int idMascota)
        {
            using (MySqlConnection con = new MySqlConnection(conexion))
            {
                con.Open();

                string sql = "update pets set hambre=@h, diversion=@d, higiene=@hi, energia=@e, salud=@s where idpet=@id";

                using (MySqlCommand cmd = new MySqlCommand(sql, con))
                {
                    cmd.Parameters.AddWithValue("@h", m.hambre);
                    cmd.Parameters.AddWithValue("@d", m.diversion);
                    cmd.Parameters.AddWithValue("@hi", m.higiene);
                    cmd.Parameters.AddWithValue("@e", m.energia);
                    cmd.Parameters.AddWithValue("@s", m.salud);
                    cmd.Parameters.AddWithValue("@id", idMascota);

                    cmd.ExecuteNonQuery();
                }
            }
        }

        // Elimina una sesión de la tabla sessions usando su ID.
        public void BorrarSesion(int id)
        {
            using (MySqlConnection con = new MySqlConnection(conexion))
            {
                con.Open();

                using (MySqlCommand cmd = new MySqlCommand("delete from sessions where idsession=@id", con))
                {
                    cmd.Parameters.AddWithValue("@id", id);

                    cmd.ExecuteNonQuery();
                }
            }
        }

        // Llama a un procedimiento almacenado (stored procedure).
        // El procedimiento alimenta a la mascota y devuelve un mensaje.
        public string LlamarAlimentar(int idMascota)
        {
            using (MySqlConnection con = new MySqlConnection(conexion))
            {
                con.Open();

                using (MySqlCommand cmd = new MySqlCommand("call sp_alimentar(@id, @msg)", con))
                {
                    // ID de la mascota a alimentar.
                    cmd.Parameters.AddWithValue("@id", idMascota);

                    // Parámetro de salida que devolverá un mensaje.
                    cmd.Parameters.Add("@msg", MySqlDbType.VarChar, 100).Direction = System.Data.ParameterDirection.Output;

                    cmd.ExecuteNonQuery();

                    return cmd.Parameters["@msg"].Value.ToString();
                }
            }
        }
    }
}
