using MySql.Data.MySqlClient;
using System;
using System.Collections.Generic;
using System.Windows;
using LabGardeAdmin.Models;

namespace LabGardeAdmin.Views
{
    public partial class ChoixRemplacantWindow : Window
    {
        private List<Utilisateur> employesDisponibles;
        private Utilisateur employeSelectionne;
        private int gardeId;

        // Constructeur : reçoit l'ID de la garde pour laquelle on cherche un remplaçant
        public ChoixRemplacantWindow(int gardeId)
        {
            InitializeComponent();
            this.gardeId = gardeId;
            ChargerEmployesDisponibles();
        }

        private void ChargerEmployesDisponibles()
        {
            employesDisponibles = new List<Utilisateur>();
            using (var conn = DatabaseHelper.GetConnection())
            {
                conn.Open();
                // Récupère les techniciens et biologistes qui ne sont pas déjà en garde à cette date
                string sql = @"SELECT u.cin, u.nom, u.prenom, u.role, u.specialite
                               FROM utilisateur u
                               WHERE u.role IN ('technicien', 'biologiste')
                                 AND u.cin NOT IN (
                                     SELECT utilisateur_cin FROM gardes 
                                     WHERE date_garde = (SELECT date_garde FROM gardes WHERE id = @gardeId)
                                 )
                                 AND u.actif = 1
                               ORDER BY u.nom";
                var cmd = new MySqlCommand(sql, conn);
                cmd.Parameters.AddWithValue("@gardeId", gardeId);
                using (var reader = cmd.ExecuteReader())
                {
                    while (reader.Read())
                    {
                        employesDisponibles.Add(new Utilisateur
                        {
                            Cin = reader.GetInt32("cin"),
                            Nom = reader.GetString("nom"),
                            Prenom = reader.GetString("prenom"),
                            Role = reader.GetString("role"),
                            Specialite = reader.IsDBNull(reader.GetOrdinal("specialite")) ? null : reader.GetString("specialite")
                        });
                    }
                }
            }
            dgEmployes.ItemsSource = employesDisponibles;
        }

        private void DgEmployes_SelectionChanged(object sender, System.Windows.Controls.SelectionChangedEventArgs e)
        {
            employeSelectionne = dgEmployes.SelectedItem as Utilisateur;
            btnValider.IsEnabled = employeSelectionne != null;
        }

        private void BtnValider_Click(object sender, RoutedEventArgs e)
        {
            if (employeSelectionne == null) return;

            using (var conn = DatabaseHelper.GetConnection())
            {
                conn.Open();
                // Mettre à jour la garde avec le nouveau remplaçant
                var cmd = new MySqlCommand("UPDATE gardes SET utilisateur_cin = @remplacant WHERE id = @gardeId", conn);
                cmd.Parameters.AddWithValue("@remplacant", employeSelectionne.Cin);
                cmd.Parameters.AddWithValue("@gardeId", gardeId);
                cmd.ExecuteNonQuery();

                // Optionnel : marquer la demande de remplacement comme traitée
                // (si vous avez une table remplacements)
            }
            DialogResult = true;
            Close();
        }

        private void BtnAnnuler_Click(object sender, RoutedEventArgs e)
        {
            DialogResult = false;
            Close();
        }
    }
}
