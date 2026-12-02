namespace LabGardeAdmin.Models
{
    public class Utilisateur
    {
        public int Cin { get; set; }
        public string Nom { get; set; }
        public string Prenom { get; set; }
        public string Email { get; set; }
        public string Mdp { get; set; }
        public string Role { get; set; }
        public string Telephone { get; set; }
        public string Specialite { get; set; }
        public int PointsTotal { get; set; }
        public bool Actif { get; set; }
    }
}