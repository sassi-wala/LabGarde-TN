using System;

namespace LabGardeAdmin.Models
{
    public class DemandeConge
    {
        public int Id { get; set; }
        public int UtilisateurCin { get; set; }
        public string UtilisateurNom { get; set; }
        public string TypeConge { get; set; }
        public DateTime DateDebut { get; set; }
        public DateTime DateFin { get; set; }
        public string Motif { get; set; }
        public string Statut { get; set; }
        public DateTime DateDemande { get; set; }
    }
}