<?php
class RemplacementController extends Controller {
    private $remplacementModel;

    public function __construct() {
        if (!$this->isLoggedIn() || $this->isChef()) {
            $this->redirect('index.php?url=/');
        }
        $this->remplacementModel = new RemplacementModel();
    }

    public function demander() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $gardeId = $_POST['garde_id'] ?? 0;
            $message = trim($_POST['message'] ?? '');

            if (!$gardeId) {
                $this->redirect('index.php?url=planning&error=missing_garde');
            }

            // Vérifier que la garde appartient à l'utilisateur et est planifiée
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("SELECT id FROM gardes WHERE id = ? AND utilisateur_cin = ? AND statut = 'planifié'");
            $stmt->execute([$gardeId, $_SESSION['user_cin']]);
            if (!$stmt->fetch()) {
                $this->redirect('index.php?url=planning&error=invalid_garde');
            }

            // Vérifier qu'il n'y a pas déjà une demande en attente
            $stmt = $db->prepare("SELECT id FROM remplacements WHERE garde_id = ? AND statut = 'En attente'");
            $stmt->execute([$gardeId]);
            if ($stmt->fetch()) {
                $this->redirect('index.php?url=planning&error=already_requested');
            }

            $success = $this->remplacementModel->insererDemande($gardeId, $_SESSION['user_cin'], $message);
            if ($success) {
                $this->redirect('index.php?url=planning&success=remplacement_sent');
            } else {
                $this->redirect('index.php?url=planning&error=insert_failed');
            }
        } else {
            $this->redirect('index.php?url=planning');
        }
    }
}
?>