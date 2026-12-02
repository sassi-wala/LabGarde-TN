<?php
class RemplacementModel extends Model {
    public function getDemandesEnAttente() {
        $stmt = $this->db->prepare("SELECT r.*, u.nom, u.prenom, g.date_garde, g.type_garde FROM remplacements r JOIN utilisateur u ON r.demandeur_cin = u.cin JOIN gardes g ON r.garde_id = g.id WHERE r.statut = 'En attente' ORDER BY r.date_demande ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function insererDemande($gardeId, $demandeurCin, $message) {
        $stmt = $this->db->prepare("INSERT INTO remplacements (garde_id, demandeur_cin, message, statut, date_demande) VALUES (?, ?, ?, 'En attente', NOW())");
        return $stmt->execute([$gardeId, $demandeurCin, $message]);
    }
    public function approuverRemplacement($demandeId, $remplacantCin) {
        $stmt = $this->db->prepare("UPDATE remplacements SET statut = 'Approuvé', remplacant_cin = ?, date_reponse = CURDATE() WHERE id = ?");
        return $stmt->execute([$remplacantCin, $demandeId]);
    }
    public function getSuggestionsIA($gardeId, $demandeurCin) {
        $stmt = $this->db->prepare("SELECT date_garde, type_garde FROM gardes WHERE id = ?");
        $stmt->execute([$gardeId]);
        $garde = $stmt->fetch();
        if (!$garde) return [];
        $date_garde = $garde['date_garde'];
        $type_garde = $garde['type_garde'];
        $sql = "SELECT u.cin, u.nom, u.prenom, u.specialite,
                       COUNT(g.id) as nb_gardes_mois,
                       CASE WHEN u.specialite LIKE CONCAT('%',?,'%') THEN 10 ELSE 5 END as score_specialite,
                       (SELECT COUNT(*) FROM gardes WHERE utilisateur_cin = u.cin AND date_garde = ? AND statut = 'planifié') as deja_en_garde
                FROM utilisateur u
                LEFT JOIN gardes g ON g.utilisateur_cin = u.cin AND MONTH(g.date_garde) = MONTH(CURDATE())
                LEFT JOIN demandes_conges dc ON dc.utilisateur_cin = u.cin AND ? BETWEEN dc.date_debut AND dc.date_fin AND dc.statut='Approuvé'
                WHERE u.role IN ('technicien','biologiste') AND u.cin != ? AND dc.id IS NULL
                HAVING deja_en_garde = 0
                ORDER BY score_specialite DESC, nb_gardes_mois DESC LIMIT 5";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$type_garde, $date_garde, $date_garde, $demandeurCin]);
        return $stmt->fetchAll();
    }
}
?>