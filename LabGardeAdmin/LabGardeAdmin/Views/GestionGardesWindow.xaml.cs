
using MySql.Data.MySqlClient;
using System;
using System.Collections.Generic;
using System.Windows;
using System.Windows.Controls;
using LabGardeAdmin.Models;

namespace LabGardeAdmin.Views
{
    public partial class GestionGardesWindow : Window
    {
        private List<Garde> toutesLesGardes;
        private Garde gardeSelectionnee;

        public GestionGardesWindow()
        {
            InitializeComponent();
            ChargerGardes();
        }

        private void ChargerGardes()
        {
            toutesLesGardes = new List<Garde>();
            using (var conn = DatabaseHelper.GetConnection())
            {
                conn.Open();
                var cmd = new MySqlCommand(@"
                    SELECT g.id, g.type_garde, g.date_garde, g.heure_debut, g.heure_fin, g.points, g.statut,
                           CONCAT(u.prenom, ' ', u.nom) as employe, u.cin as utilisateur_cin
                    FROM gardes g
                    JOIN utilisateur u ON g.utilisateur_cin = u.cin
                    ORDER BY g.date_garde DESC", conn);
                using (var reader = cmd.ExecuteReader())
                {
                    while (reader.Read())
                    {
                        toutesLesGardes.Add(new Garde
                        {
                            Id = reader.GetInt32("id"),
                            UtilisateurCin = reader.GetInt32("utilisateur_cin"),
                            UtilisateurNom = reader.GetString("employe"),
                            TypeGarde = reader.GetString("type_garde"),
                            DateGarde = reader.GetDateTime("date_garde"),
                            HeureDebut = reader.GetTimeSpan("heure_debut"),
                            HeureFin = reader.GetTimeSpan("heure_fin"),
                            Points = reader.GetInt32("points"),
                            Statut = reader.GetString("statut")
                        });
                    }
                }
            }
            dgGardes.ItemsSource = toutesLesGardes;
        }

        private void TxtSearch_TextChanged(object sender, TextChangedEventArgs e) => Filtrer();
        private void BtnSearch_Click(object sender, RoutedEventArgs e) => Filtrer();

        private void Filtrer()
        {
            string critere = txtSearch.Text.ToLower();
            if (string.IsNullOrWhiteSpace(critere))
                dgGardes.ItemsSource = toutesLesGardes;
            else
                dgGardes.ItemsSource = toutesLesGardes.FindAll(g => g.UtilisateurNom.ToLower().Contains(critere) || g.TypeGarde.ToLower().Contains(critere));
        }

        private void DgGardes_SelectionChanged(object sender, SelectionChangedEventArgs e)
        {
            gardeSelectionnee = dgGardes.SelectedItem as Garde;
            btnModifier.IsEnabled = gardeSelectionnee != null;
            btnSupprimer.IsEnabled = gardeSelectionnee != null;
        }

        private void BtnAjouter_Click(object sender, RoutedEventArgs e)
        {
            var win = new AjoutModifGardeWindow();
            win.Owner = this;
            if (win.ShowDialog() == true)
                ChargerGardes();
        }

        private void BtnModifier_Click(object sender, RoutedEventArgs e)
        {
            if (gardeSelectionnee == null) return;
            var win = new AjoutModifGardeWindow(gardeSelectionnee);
            win.Owner = this;
            if (win.ShowDialog() == true)
                ChargerGardes();
        }

        private void BtnSupprimer_Click(object sender, RoutedEventArgs e)
        {
            if (gardeSelectionnee == null) return;
            if (MessageBox.Show($"Supprimer la garde du {gardeSelectionnee.DateGarde:dd/MM/yyyy} ?", "Confirmation", MessageBoxButton.YesNo) == MessageBoxResult.Yes)
            {
                using (var conn = DatabaseHelper.GetConnection())
                {
                    conn.Open();
                    var cmd = new MySqlCommand("DELETE FROM gardes WHERE id = @id", conn);
                    cmd.Parameters.AddWithValue("@id", gardeSelectionnee.Id);
                    cmd.ExecuteNonQuery();
                }
                txtMessage.Text = "Garde supprimée.";
                ChargerGardes();
            }
        }
    }
}