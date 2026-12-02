using MySql.Data.MySqlClient;
using System;
using System.Collections.Generic;
using System.Windows;
using System.Windows.Controls;
using LabGardeAdmin.Models;

namespace LabGardeAdmin.Views
{
    public partial class GestionCongesWindow : Window
    {
        private List<DemandeConge> toutesDemandes;

        public GestionCongesWindow()
        {
            InitializeComponent();
            ChargerDemandes();
        }

        private void ChargerDemandes(string statut = null)
        {
            toutesDemandes = new List<DemandeConge>();
            using (var conn = DatabaseHelper.GetConnection())
            {
                conn.Open();
                string sql = @"SELECT dc.id, dc.type_conge, dc.date_debut, dc.date_fin, dc.motif, dc.statut, dc.date_demande,
                                      CONCAT(u.prenom, ' ', u.nom) as employe, u.cin as utilisateur_cin
                               FROM demandes_conges dc
                               JOIN utilisateur u ON dc.utilisateur_cin = u.cin";
                if (!string.IsNullOrEmpty(statut) && statut != "Tous")
                    sql += " WHERE dc.statut = @statut";
                sql += " ORDER BY dc.date_demande DESC";
                var cmd = new MySqlCommand(sql, conn);
                if (!string.IsNullOrEmpty(statut) && statut != "Tous")
                    cmd.Parameters.AddWithValue("@statut", statut);
                using (var reader = cmd.ExecuteReader())
                {
                    while (reader.Read())
                    {
                        toutesDemandes.Add(new DemandeConge
                        {
                            Id = reader.GetInt32("id"),
                            UtilisateurCin = reader.GetInt32("utilisateur_cin"),
                            UtilisateurNom = reader.GetString("employe"),
                            TypeConge = reader.GetString("type_conge"),
                            DateDebut = reader.GetDateTime("date_debut"),
                            DateFin = reader.GetDateTime("date_fin"),
                            Motif = reader.IsDBNull(reader.GetOrdinal("motif")) ? null : reader.GetString("motif"),
                            Statut = reader.GetString("statut"),
                            DateDemande = reader.GetDateTime("date_demande")
                        });
                    }
                }
            }
            dgConges.ItemsSource = toutesDemandes;
        }

        private void CboStatut_SelectionChanged(object sender, SelectionChangedEventArgs e)
        {
            string statut = (cboStatut.SelectedItem as ComboBoxItem)?.Content.ToString();
            ChargerDemandes(statut);
        }

        private void BtnApprouver_Click(object sender, RoutedEventArgs e)
        {
            var selected = dgConges.SelectedItem as DemandeConge;
            if (selected == null) return;
            UpdateStatut(selected.Id, "Approuvé");
        }

        private void BtnRefuser_Click(object sender, RoutedEventArgs e)
        {
            var selected = dgConges.SelectedItem as DemandeConge;
            if (selected == null) return;
            UpdateStatut(selected.Id, "Refusé");
        }

        private void UpdateStatut(int id, string statut)
        {
            using (var conn = DatabaseHelper.GetConnection())
            {
                conn.Open();
                var cmd = new MySqlCommand("UPDATE demandes_conges SET statut = @statut, date_reponse = CURDATE() WHERE id = @id", conn);
                cmd.Parameters.AddWithValue("@statut", statut);
                cmd.Parameters.AddWithValue("@id", id);
                cmd.ExecuteNonQuery();
            }
            ChargerDemandes((cboStatut.SelectedItem as ComboBoxItem)?.Content.ToString());
        }
    }
}
