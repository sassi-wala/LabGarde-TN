using LabGardeAdmin.Models;
using MySql.Data.MySqlClient;
using System;
using System.Windows;
using System.Windows.Controls;

namespace LabGardeAdmin.Views
{
    public partial class AjoutModifUtilisateurWindow : Window
    {
        private Utilisateur _utilisateur;
        private bool _isModification = false;

        public AjoutModifUtilisateurWindow(Utilisateur utilisateur = null)
        {
            InitializeComponent();
            if (utilisateur != null)
            {
                _isModification = true;
                _utilisateur = utilisateur;
                ChargerDonnees();
            }
        }

        private void ChargerDonnees()
        {
            txtCin.Text = _utilisateur.Cin.ToString();
            txtCin.IsEnabled = false;
            txtNom.Text = _utilisateur.Nom;
            txtPrenom.Text = _utilisateur.Prenom;
            txtEmail.Text = _utilisateur.Email;
            // Sélection du rôle
            for (int i = 0; i < cboRole.Items.Count; i++)
            {
                if (((ComboBoxItem)cboRole.Items[i]).Content.ToString() == _utilisateur.Role)
                {
                    cboRole.SelectedIndex = i;
                    break;
                }
            }
            txtTelephone.Text = _utilisateur.Telephone;
            txtSpecialite.Text = _utilisateur.Specialite;
            chkActif.IsChecked = _utilisateur.Actif;
        }

        private void BtnOk_Click(object sender, RoutedEventArgs e)
        {
            if (string.IsNullOrWhiteSpace(txtCin.Text) || string.IsNullOrWhiteSpace(txtNom.Text) || string.IsNullOrWhiteSpace(txtPrenom.Text) || string.IsNullOrWhiteSpace(txtEmail.Text))
            {
                MessageBox.Show("Veuillez remplir tous les champs obligatoires.", "Erreur");
                return;
            }
            if (!_isModification && string.IsNullOrWhiteSpace(txtMdp.Password))
            {
                MessageBox.Show("Le mot de passe est obligatoire pour un nouvel utilisateur.", "Erreur");
                return;
            }

            int cin = int.Parse(txtCin.Text);
            string nom = txtNom.Text.Trim();
            string prenom = txtPrenom.Text.Trim();
            string email = txtEmail.Text.Trim();
            string mdp = _isModification ? null : txtMdp.Password.Trim();
            string role = ((ComboBoxItem)cboRole.SelectedItem).Content.ToString();
            string telephone = txtTelephone.Text.Trim();
            string specialite = txtSpecialite.Text.Trim();
            bool actif = chkActif.IsChecked == true;

            using (var conn = DatabaseHelper.GetConnection())
            {
                conn.Open();
                if (_isModification)
                {
                    string sql = "UPDATE utilisateur SET nom=@nom, prenom=@prenom, email=@email, role=@role, telephone=@telephone, specialite=@specialite, actif=@actif WHERE cin=@cin";
                    if (!string.IsNullOrWhiteSpace(txtMdp.Password))
                        sql = "UPDATE utilisateur SET nom=@nom, prenom=@prenom, email=@email, mdp=@mdp, role=@role, telephone=@telephone, specialite=@specialite, actif=@actif WHERE cin=@cin";
                    var cmd = new MySqlCommand(sql, conn);
                    cmd.Parameters.AddWithValue("@cin", cin);
                    cmd.Parameters.AddWithValue("@nom", nom);
                    cmd.Parameters.AddWithValue("@prenom", prenom);
                    cmd.Parameters.AddWithValue("@email", email);
                    if (!string.IsNullOrWhiteSpace(txtMdp.Password))
                        cmd.Parameters.AddWithValue("@mdp", txtMdp.Password.Trim());
                    cmd.Parameters.AddWithValue("@role", role);
                    cmd.Parameters.AddWithValue("@telephone", string.IsNullOrEmpty(telephone) ? (object)DBNull.Value : telephone);
                    cmd.Parameters.AddWithValue("@specialite", string.IsNullOrEmpty(specialite) ? (object)DBNull.Value : specialite);
                    cmd.Parameters.AddWithValue("@actif", actif);
                    cmd.ExecuteNonQuery();
                }
                else
                {
                    var checkCmd = new MySqlCommand("SELECT COUNT(*) FROM utilisateur WHERE cin=@cin", conn);
                    checkCmd.Parameters.AddWithValue("@cin", cin);
                    if ((long)checkCmd.ExecuteScalar() > 0)
                    {
                        MessageBox.Show("Ce CIN existe déjà.", "Erreur");
                        return;
                    }
                    var cmd = new MySqlCommand("INSERT INTO utilisateur (cin, nom, prenom, email, mdp, role, telephone, specialite, points_total, actif) VALUES (@cin, @nom, @prenom, @email, @mdp, @role, @telephone, @specialite, 0, @actif)", conn);
                    cmd.Parameters.AddWithValue("@cin", cin);
                    cmd.Parameters.AddWithValue("@nom", nom);
                    cmd.Parameters.AddWithValue("@prenom", prenom);
                    cmd.Parameters.AddWithValue("@email", email);
                    cmd.Parameters.AddWithValue("@mdp", mdp);
                    cmd.Parameters.AddWithValue("@role", role);
                    cmd.Parameters.AddWithValue("@telephone", string.IsNullOrEmpty(telephone) ? (object)DBNull.Value : telephone);
                    cmd.Parameters.AddWithValue("@specialite", string.IsNullOrEmpty(specialite) ? (object)DBNull.Value : specialite);
                    cmd.Parameters.AddWithValue("@actif", actif);
                    cmd.ExecuteNonQuery();

                    // Initialiser les préférences
                    var prefCmd = new MySqlCommand("INSERT INTO preferences (utilisateur_cin, notification_email) VALUES (@cin, 1)", conn);
                    prefCmd.Parameters.AddWithValue("@cin", cin);
                    prefCmd.ExecuteNonQuery();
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
}
