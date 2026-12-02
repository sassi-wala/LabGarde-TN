<?php
class GardeModel extends Model {
    public function getGardesEmploye($cin) {
        $stmt = $this->db->prepare("SELECT id, type_garde, date_garde, heure_debut, heure_fin, points FROM gardes WHERE utilisateur_cin = ? AND date_garde >= CURDATE() AND statut='planifié' ORDER BY date_garde LIMIT 10");
        $stmt->execute([$cin]);
        return $stmt->fetchAll();
    }
    public function getGardesEquipe() {
        $stmt = $this->db->prepare("SELECT g.id, g.date_garde, g.type_garde, g.heure_debut, g.heure_fin, g.statut, u.nom, u.prenom, u.role FROM gardes g JOIN utilisateur u ON g.utilisateur_cin = u.cin WHERE g.date_garde >= CURDATE() ORDER BY g.date_garde ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function getAllGardes() {
        $stmt = $this->db->prepare("SELECT g.*, u.nom, u.prenom FROM gardes g JOIN utilisateur u ON g.utilisateur_cin = u.cin ORDER BY g.date_garde DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function creerGarde($cin, $type, $date, $debut, $fin, $points) {
        $stmt = $this->db->prepare("INSERT INTO gardes (utilisateur_cin, type_garde, date_garde, heure_debut, heure_fin, points, statut) VALUES (?, ?, ?, ?, ?, ?, 'planifié')");
        return $stmt->execute([$cin, $type, $date, $debut, $fin, $points]);
    }
    public function supprimerGarde($id) {
        $stmt = $this->db->prepare("DELETE FROM gardes WHERE id = ?");
        return $stmt->execute([$id]);
    }
    public function marquerEffectue($id) {
        $stmt = $this->db->prepare("UPDATE gardes SET statut = 'effectué' WHERE id = ? AND statut = 'planifié'");
        return $stmt->execute([$id]);
    }
    public function updateStatutAutomatique() {
        $stmt = $this->db->prepare("UPDATE gardes SET statut = 'effectué' WHERE date_garde < CURDATE() AND statut = 'planifié'");
        return $stmt->execute();
    }

}

?>
