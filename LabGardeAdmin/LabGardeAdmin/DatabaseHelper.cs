using System.Configuration;
using MySql.Data.MySqlClient;

namespace LabGardeAdmin
{
    public static class DatabaseHelper
    {
        private static readonly string connectionString = ConfigurationManager.ConnectionStrings["LabGardeDB"].ConnectionString;
        public static MySqlConnection GetConnection() => new MySqlConnection(connectionString);
    }
}