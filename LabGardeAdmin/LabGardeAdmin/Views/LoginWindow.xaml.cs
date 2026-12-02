using MySql.Data.MySqlClient;
using System.Windows;

namespace LabGardeAdmin.Views
{
    public partial class LoginWindow : Window
    {
        public LoginWindow() => InitializeComponent();

        private void BtnLogin_Click(object sender, RoutedEventArgs e)
        {
            string email = txtEmail.Text.Trim();
            string mdp = txtMdp.Password;

            using (var conn = DatabaseHelper.GetConnection())
            {
                conn.Open();
                var cmd = new MySqlCommand("SELECT cin, nom, prenom FROM utilisateur WHERE email = @email AND mdp = @mdp AND role = 'admin' AND actif = 1", conn);
                cmd.Parameters.AddWithValue("@email", email);
                cmd.Parameters.AddWithValue("@mdp", mdp);

                using (var reader = cmd.ExecuteReader())
                {
                    if (reader.Read())
                    {
                        int cin = reader.GetInt32("cin");
                        string nom = reader.GetString("nom");
                        string prenom = reader.GetString("prenom");
                        new MainWindow(cin, nom, prenom).Show();
                        Close();
                    }
                    else
                    {
                        txtError.Text = "Identifiants administrateur incorrects.";
                        txtError.Visibility = Visibility.Visible;
                    }
                }
            }
        }
    }
}
