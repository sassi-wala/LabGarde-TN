using MySql.Data.MySqlClient;
using System;
using System.Collections.Generic;
using System.Windows;
using System.Windows.Controls;
using LabGardeAdmin.Models;

namespace LabGardeAdmin.Views
{
    public partial class GestionRemplacementsWindow : Window
    {
        private List<Remplacement> tousRemplacements;

        public GestionRemplacementsWindow()
        {
            InitializeComponent();
            ChargerRemplacements();
        }

        private void ChargerRemplacements()
        {
            tousRemplacements = new List<Remplacement>();
            using (var conn = DatabaseHelper.GetConnection())
            {
                conn.Open();
                string sql = @"
                    SELECT r.id, r.garde_id, r.demandeur_cin, r.remplacant_cin, r.statut, r.message, r.date_demande,
                           CONCAT(u_dem.prenom, ' ', u_dem.nom) as demandeur_nom,
                           CONCAT(u_rem.prenom, ' ', u_rem.nom) as remplacant_nom,
                           g.date_garde, g.type_garde
                    FROM remplacements r
                    JOIN utilisateur u_dem ON r.demandeur_cin = u_dem.cin
                    LEFT JOIN utilisateur u_rem ON r.remplacant_cin = u_rem.cin
                    JOIN gardes g ON r.garde_id = g.id
                    ORDER BY r.date_demande DESC
                ";
                var cmd = new MySqlCommand(sql, conn);
                using (var reader = cmd.ExecuteReader())
                {
                    while (reader.Read())
                    {
                        tousRemplacements.Add(new Remplacement
                        {
                            Id = reader.GetInt32("id"),
                            GardeId = reader.GetInt32("garde_id"),
                            DemandeurCin = reader.GetInt32("demandeur_cin"),
                            DemandeurNom = reader.GetString("demandeur_nom"),
                            RemplacantCin = reader.IsDBNull(reader.GetOrdinal("remplacant_cin")) ? (int?)null : reader.GetInt32("remplacant_cin"),
                            RemplacantNom = reader.IsDBNull(reader.GetOrdinal("remplacant_nom")) ? null : reader.GetString("remplacant_nom"),
                            Statut = reader.GetString("statut"),
                            Message = reader.IsDBNull(reader.GetOrdinal("message")) ? null : reader.GetString("message"),
                            DateDemande = reader.GetDateTime("date_demande"),
                            GardeInfo = $"{reader.GetDateTime("date_garde"):dd/MM/yyyy} - {reader.GetString("type_garde")}"
                        });
                    }
                }
            }
            dgRemplacements.ItemsSource = tousRemplacements;
        }

        private void DgRemplacements_SelectionChanged(object sender, SelectionChangedEventArgs e)
        {
            btnValider.IsEnabled = dgRemplacements.SelectedItem != null;
        }

        private void BtnValider_Click(object sender, RoutedEventArgs e)
        {
            var remplacement = dgRemplacements.SelectedItem as Remplacement;
            if (remplacement == null) return;

            var choix = new ChoixRemplacantWindow(remplacement.GardeId);
            if (choix.ShowDialog() == true)
            {
                // Mettre à jour le statut de la demande de remplacement
                using (var conn = DatabaseHelper.GetConnection())
                {
                    conn.Open();
                    var cmd = new MySqlCommand("UPDATE remplacements SET statut = 'Validé' WHERE id = @id", conn);
                    cmd.Parameters.AddWithValue("@id", remplacement.Id);
                    cmd.ExecuteNonQuery();
                }
                ChargerRemplacements();
                MessageBox.Show("Remplacement validé avec succès.", "Succès", MessageBoxButton.OK, MessageBoxImage.Information);
            }
        }

        private void BtnAnnuler_Click(object sender, RoutedEventArgs e)
        {
            var remplacement = dgRemplacements.SelectedItem as Remplacement;
            if (remplacement == null) return;

            if (MessageBox.Show("Annuler cette demande de remplacement ?", "Confirmation", MessageBoxButton.YesNo) == MessageBoxResult.Yes)
            {
                using (var conn = DatabaseHelper.GetConnection())
                {
                    conn.Open();
                    var cmd = new MySqlCommand("UPDATE remplacements SET statut = 'Annulé' WHERE id = @id", conn);
                    cmd.Parameters.AddWithValue("@id", remplacement.Id);
                    cmd.ExecuteNonQuery();
                }
                ChargerRemplacements();
                MessageBox.Show("Demande annulée.", "Info", MessageBoxButton.OK, MessageBoxImage.Information);
            }
        }
    }
}