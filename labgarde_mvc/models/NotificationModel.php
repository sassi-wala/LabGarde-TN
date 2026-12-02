<?php
class NotificationModel extends Model {
    public function getNonLues($cin) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as nb FROM notifications WHERE utilisateur_cin = ? AND est_lu = 0");
        $stmt->execute([$cin]);
        return $stmt->fetch()['nb'];
    }
    public function getAllByUser($cin) {
        $stmt = $this->db->prepare("SELECT id, titre, message, est_lu, date_notification FROM notifications WHERE utilisateur_cin = ? ORDER BY date_notification DESC LIMIT 30");
        $stmt->execute([$cin]);
        return $stmt->fetchAll();
    }
    public function marquerLue($id) {
        $stmt = $this->db->prepare("UPDATE notifications SET est_lu = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
    public function marquerToutesLues($cin) {
        $stmt = $this->db->prepare("UPDATE notifications SET est_lu = 1 WHERE utilisateur_cin = ?");
        return $stmt->execute([$cin]);
    }
    public function ajouterNotification($cin, $titre, $message) {
        $stmt = $this->db->prepare("INSERT INTO notifications (utilisateur_cin, titre, message) VALUES (?, ?, ?)");
        return $stmt->execute([$cin, $titre, $message]);
    }
}
?>