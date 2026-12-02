using MySql.Data.MySqlClient;
using System;
using System.Collections.Generic;
using System.Windows;
using System.Windows.Controls;
using LabGardeAdmin.Models;

namespace LabGardeAdmin.Views
{
    public partial class GestionUtilisateursWindow : Window
    {
        private List<Utilisateur> tousLesUtilisateurs;
        private Utilisateur utilisateurSelectionne;

        public GestionUtilisateursWindow()
        {
            InitializeComponent();
            ChargerUtilisateurs();
        }

        private void ChargerUtilisateurs()
        {
            tousLesUtilisateurs = new List<Utilisateur>();
            using (var conn = DatabaseHelper.GetConnection())
            {
                conn.Open();
                var cmd = new MySqlCommand("SELECT cin, nom, prenom, email, role, telephone, specialite, points_total, actif FROM utilisateur ORDER BY nom", conn);
                using (var reader = cmd.ExecuteReader())
                {
                    while (reader.Read())
                    {
                        tousLesUtilisateurs.Add(new Utilisateur
                        {
                            Cin = reader.GetInt32("cin"),
                            Nom = reader.GetString("nom"),
                            Prenom = reader.GetString("prenom"),
                            Email = reader.GetString("email"),
                            Role = reader.GetString("role"),
                            Telephone = reader.IsDBNull(reader.GetOrdinal("telephone")) ? null : reader.GetString("telephone"),
                            Specialite = reader.IsDBNull(reader.GetOrdinal("specialite")) ? null : reader.GetString("specialite"),
                            PointsTotal = reader.GetInt32("points_total"),
                            Actif = reader.GetBoolean("actif")
                        });
                    }
                }
            }
            dgUtilisateurs.ItemsSource = tousLesUtilisateurs;
        }

        private void TxtSearch_TextChanged(object sender, TextChangedEventArgs e) => Filtrer();
        private void BtnSearch_Click(object sender, RoutedEventArgs e) => Filtrer();

        private void Filtrer()
        {
            string critere = txtSearch.Text.ToLower();
            if (string.IsNullOrWhiteSpace(critere))
                dgUtilisateurs.ItemsSource = tousLesUtilisateurs;
            else
                dgUtilisateurs.ItemsSource = tousLesUtilisateurs.FindAll(u => u.Nom.ToLower().Contains(critere) || u.Email.ToLower().Contains(critere) || u.Role.ToLower().Contains(critere));
        }

        private void DgUtilisateurs_SelectionChanged(object sender, SelectionChangedEventArgs e)
        {
            utilisateurSelectionne = dgUtilisateurs.SelectedItem as Utilisateur;
            btnModifier.IsEnabled = utilisateurSelectionne != null;
            btnSupprimer.IsEnabled = utilisateurSelectionne != null;
        }

        private void BtnAjouter_Click(object sender, RoutedEventArgs e)
        {
            var win = new AjoutModifUtilisateurWindow();
            win.Owner = this;
            if (win.ShowDialog() == true)
                ChargerUtilisateurs();
        }

        private void BtnModifier_Click(object sender, RoutedEventArgs e)
        {
            if (utilisateurSelectionne == null) return;
            var win = new AjoutModifUtilisateurWindow(utilisateurSelectionne);
            win.Owner = this;
            if (win.ShowDialog() == true)
                ChargerUtilisateurs();
        }

        private void BtnSupprimer_Click(object sender, RoutedEventArgs e)
        {
            if (utilisateurSelectionne == null) return;
            if (MessageBox.Show($"Supprimer {utilisateurSelectionne.Prenom} {utilisateurSelectionne.Nom} ?", "Confirmation", MessageBoxButton.YesNo) == MessageBoxResult.Yes)
            {
                using (var conn = DatabaseHelper.GetConnection())
                {
                    conn.Open();
                    var cmd = new MySqlCommand("DELETE FROM utilisateur WHERE cin = @cin", conn);
                    cmd.Parameters.AddWithValue("@cin", utilisateurSelectionne.Cin);
                    cmd.ExecuteNonQuery();
                }
                txtMessage.Text = "Utilisateur supprimé.";
                ChargerUtilisateurs();
            }
        }
    }
}