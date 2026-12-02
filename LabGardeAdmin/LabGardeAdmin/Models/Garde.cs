using System;

namespace LabGardeAdmin.Models
{
    public class Garde
    {
        public int Id { get; set; }
        public int UtilisateurCin { get; set; }
        public string UtilisateurNom { get; set; }
        public string TypeGarde { get; set; }
        public DateTime DateGarde { get; set; }
        public TimeSpan HeureDebut { get; set; }
        public TimeSpan HeureFin { get; set; }
        public int Points { get; set; }
        public string Statut { get; set; }
    }
}