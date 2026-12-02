<?php
class UserModel extends Model {
    public function getUserByEmailAndMdp($email, $mdp, $role) {
        $stmt = $this->db->prepare("SELECT cin, nom, prenom, email, role, points_total FROM utilisateur WHERE email = ? AND mdp = ? AND role = ? AND actif = 1");
        $stmt->execute([$email, $mdp, $role]);
        return $stmt->fetch();
    }
    public function getUserProfile($cin) {
        $stmt = $this->db->prepare("SELECT cin, nom, prenom, email, telephone, specialite, points_total FROM utilisateur WHERE cin = ?");
        $stmt->execute([$cin]);
        return $stmt->fetch();
    }
    public function updateProfile($cin, $email, $telephone, $specialite, $photo = null) {
        if ($photo) {
            $stmt = $this->db->prepare("UPDATE utilisateur SET email=?, telephone=?, specialite=?, photo=? WHERE cin=?");
            return $stmt->execute([$email, $telephone, $specialite, $photo, $cin]);
        } else {
            $stmt = $this->db->prepare("UPDATE utilisateur SET email=?, telephone=?, specialite=? WHERE cin=?");
            return $stmt->execute([$email, $telephone, $specialite, $cin]);
        }
    }
    public function changePassword($cin, $oldMdp, $newMdp) {
        $stmt = $this->db->prepare("SELECT mdp FROM utilisateur WHERE cin = ?");
        $stmt->execute([$cin]);
        $current = $stmt->fetchColumn();
        if ($current !== $oldMdp) return false;
        $stmt = $this->db->prepare("UPDATE utilisateur SET mdp = ? WHERE cin = ?");
        return $stmt->execute([$newMdp, $cin]);
    }
    public function getPreferences($cin) {
        $stmt = $this->db->prepare("SELECT notification_email FROM preferences WHERE utilisateur_cin = ?");
        $stmt->execute([$cin]);
        $row = $stmt->fetch();
        return $row ? $row['notification_email'] : 1;
    }
    public function updatePreferences($cin, $notifEmail) {
        $stmt = $this->db->prepare("UPDATE preferences SET notification_email = ? WHERE utilisateur_cin = ?");
        return $stmt->execute([$notifEmail, $cin]);
    }
    public function getHistoriqueGardes($cin, $annee = null) {
        $sql = "SELECT type_garde, date_garde, heure_debut, heure_fin, points FROM gardes WHERE utilisateur_cin = ? AND statut='effectué'";
        if ($annee) $sql .= " AND YEAR(date_garde) = ? ORDER BY date_garde DESC";
        else $sql .= " ORDER BY date_garde DESC";
        $stmt = $this->db->prepare($sql);
        if ($annee) $stmt->execute([$cin, $annee]);
        else $stmt->execute([$cin]);
        return $stmt->fetchAll();
    }
    
    public function getAnneesDisponibles($cin) {
        $stmt = $this->db->prepare("SELECT DISTINCT YEAR(date_garde) as annee FROM gardes WHERE utilisateur_cin = ? ORDER BY annee DESC");
        $stmt->execute([$cin]);
        return $stmt->fetchAll();
    }
}
?>