using LabGardeAdmin.Models;
using MySql.Data.MySqlClient;
using System;
using System.Collections.Generic;
using System.Windows;
using System.Windows.Controls;

namespace LabGardeAdmin.Views
{
    public partial class AjoutModifGardeWindow : Window
    {
        private Garde _garde;
        private bool _isModification = false;

        public AjoutModifGardeWindow(Garde garde = null)
        {
            InitializeComponent();
            ChargerEmployes();
            if (garde != null)
            {
                _isModification = true;
                _garde = garde;
                ChargerDonnees();
            }
        }

        private void ChargerEmployes()
        {
            var employes = new List<dynamic>();
            using (var conn = DatabaseHelper.GetConnection())
            {
                conn.Open();
                var cmd = new MySqlCommand("SELECT cin, nom, prenom, role FROM utilisateur WHERE role IN ('technicien','biologiste') ORDER BY nom", conn);
                using (var reader = cmd.ExecuteReader())
                {
                    while (reader.Read())
                    {
                        employes.Add(new
                        {
                            Cin = reader.GetInt32("cin"),
                            Nom = reader.GetString("nom"),
                            Prenom = reader.GetString("prenom"),
                            Role = reader.GetString("role"),
                            NomComplet = $"{reader.GetString("prenom")} {reader.GetString("nom")} ({reader.GetString("role")})"
                        });
                    }
                }
            }
            cboEmploye.ItemsSource = employes;
            cboEmploye.DisplayMemberPath = "NomComplet";
            cboEmploye.SelectedValuePath = "Cin";
        }

        private void ChargerDonnees()
        {
            // Sélectionner l'employé dans la combobox
            foreach (var item in cboEmploye.ItemsSource)
            {
                var prop = item.GetType().GetProperty("Cin");
                if (prop != null && (int)prop.GetValue(item) == _garde.UtilisateurCin)
                {
                    cboEmploye.SelectedItem = item;
                    break;
                }
            }
            cboType.SelectedItem = cboType.Items.OfType<ComboBoxItem>().FirstOrDefault(i => i.Content.ToString() == _garde.TypeGarde);
            dpDate.SelectedDate = _garde.DateGarde;
            tpDebut.SelectedTime = _garde.HeureDebut;
            tpFin.SelectedTime = _garde.HeureFin;
            txtPoints.Text = _garde.Points.ToString();
        }

        private void BtnOk_Click(object sender, RoutedEventArgs e)
        {
            if (cboEmploye.SelectedItem == null || dpDate.SelectedDate == null || tpDebut.SelectedTime == null || tpFin.SelectedTime == null)
            {
                MessageBox.Show("Tous les champs sont obligatoires.", "Erreur", MessageBoxButton.OK, MessageBoxImage.Warning);
                return;
            }

            int cin = (int)cboEmploye.SelectedValue;
            string type = ((ComboBoxItem)cboType.SelectedItem).Content.ToString();
            DateTime date = dpDate.SelectedDate.Value;
            TimeSpan debut = tpDebut.SelectedTime.Value;
            TimeSpan fin = tpFin.SelectedTime.Value;
            int points = int.TryParse(txtPoints.Text, out int p) ? p : 0;

            using (var conn = DatabaseHelper.GetConnection())
            {
                conn.Open();
                if (_isModification)
                {
                    var cmd = new MySqlCommand("UPDATE gardes SET utilisateur_cin=@cin, type_garde=@type, date_garde=@date, heure_debut=@debut, heure_fin=@fin, points=@points WHERE id=@id", conn);
                    cmd.Parameters.AddWithValue("@cin", cin);
                    cmd.Parameters.AddWithValue("@type", type);
                    cmd.Parameters.AddWithValue("@date", date);
                    cmd.Parameters.AddWithValue("@debut", debut);
                    cmd.Parameters.AddWithValue("@fin", fin);
                    cmd.Parameters.AddWithValue("@points", points);
                    cmd.Parameters.AddWithValue("@id", _garde.Id);
                    cmd.ExecuteNonQuery();
                }
                else
                {
                    var cmd = new MySqlCommand("INSERT INTO gardes (utilisateur_cin, type_garde, date_garde, heure_debut, heure_fin, points, statut) VALUES (@cin, @type, @date, @debut, @fin, @points, 'planifié')", conn);
                    cmd.Parameters.AddWithValue("@cin", cin);
                    cmd.Parameters.AddWithValue("@type", type);
                    cmd.Parameters.AddWithValue("@date", date);
                    cmd.Parameters.AddWithValue("@debut", debut);
                    cmd.Parameters.AddWithValue("@fin", fin);
                    cmd.Parameters.AddWithValue("@points", points);
                    cmd.ExecuteNonQuery();
                }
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