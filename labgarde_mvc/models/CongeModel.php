<?php
class CongeModel extends Model {
    public function getDemandesByUser($cin) {
        $stmt = $this->db->prepare("SELECT type_conge, date_debut, date_fin, statut, date_demande FROM demandes_conges WHERE utilisateur_cin = ? ORDER BY date_demande DESC LIMIT 5");
        $stmt->execute([$cin]);
        return $stmt->fetchAll();
    }
    public function countCongesPris($cin) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM demandes_conges WHERE utilisateur_cin = ? AND statut='Approuvé' AND YEAR(date_debut)=YEAR(CURDATE())");
        $stmt->execute([$cin]);
        return $stmt->fetchColumn();
    }
    public function insererDemande($cin, $type, $debut, $fin, $motif) {
        $stmt = $this->db->prepare("INSERT INTO demandes_conges (utilisateur_cin, type_conge, date_debut, date_fin, motif, statut) VALUES (?, ?, ?, ?, ?, 'En attente')");
        return $stmt->execute([$cin, $type, $debut, $fin, $motif]);
    }
    public function getDemandesEnAttente() {
        $stmt = $this->db->prepare("SELECT dc.*, u.nom, u.prenom FROM demandes_conges dc JOIN utilisateur u ON dc.utilisateur_cin = u.cin WHERE dc.statut = 'En attente' ORDER BY dc.date_demande ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function updateStatut($id, $statut) {
        $stmt = $this->db->prepare("UPDATE demandes_conges SET statut = ? WHERE id = ?");
        return $stmt->execute([$statut, $id]);
    }
}
?>