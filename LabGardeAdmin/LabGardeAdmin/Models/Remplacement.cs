using System;

namespace LabGardeAdmin.Models
{
    public class Remplacement
    {
        public int Id { get; set; }
        public int GardeId { get; set; }
        public string GardeInfo { get; set; }
        public int DemandeurCin { get; set; }
        public string DemandeurNom { get; set; }
        public int? RemplacantCin { get; set; }
        public string RemplacantNom { get; set; }
        public string Statut { get; set; }
        public string Message { get; set; }
        public DateTime DateDemande { get; set; }
    }
}