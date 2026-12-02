using System.Windows;

namespace LabGardeAdmin.Views
{
    public partial class MainWindow : Window
    {
        private int _adminCin;
        private string _adminNom;

        public MainWindow(int adminCin, string nom, string prenom)
        {
            InitializeComponent();
            _adminCin = adminCin;
            _adminNom = $"{prenom} {nom}";
            Title = $"LabGarde TN - Administrateur : {_adminNom}";
        }

        private void MenuUtilisateurs_Click(object sender, RoutedEventArgs e)
            => new GestionUtilisateursWindow().ShowDialog();

        private void MenuGardes_Click(object sender, RoutedEventArgs e)
            => new GestionGardesWindow().ShowDialog();

        private void MenuConges_Click(object sender, RoutedEventArgs e)
            => new GestionCongesWindow().ShowDialog();

        private void MenuRemplacements_Click(object sender, RoutedEventArgs e)
            => new GestionRemplacementsWindow().ShowDialog();

        private void MenuDeconnexion_Click(object sender, RoutedEventArgs e)
        {
            new LoginWindow().Show();
            Close();
        }
    }
}