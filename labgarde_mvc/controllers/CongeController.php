<?php
class CongeController extends Controller {
    private $congeModel;
    public function __construct() {
        if (!$this->isLoggedIn() || $this->isChef()) {
            $this->redirect('index.php?url=/');
        }
        $this->congeModel = new CongeModel();
    }

    public function index() {
        $cin = $_SESSION['user_cin'];
        $demandes = $this->congeModel->getDemandesByUser($cin);
        $this->render('conge/index', compact('demandes'));
    }

    public function ajouter() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cin = $_SESSION['user_cin'];
            $type = $_POST['type_conge'] ?? '';
            $debut = $_POST['date_debut'] ?? '';
            $fin = $_POST['date_fin'] ?? '';
            $motif = $_POST['motif'] ?? '';
            $auj = date('Y-m-d');
            if ($debut < $auj) {
                $this->redirect('index.php?url=conge&error=date_passee');
            } elseif ($fin < $debut) {
                $this->redirect('index.php?url=conge&error=dates_incoherentes');
            } else {
                $this->congeModel->insererDemande($cin, $type, $debut, $fin, $motif);
                $this->redirect('index.php?url=conge&success=1');
            }
        } else {
            $this->redirect('index.php?url=conge');
        }
    }
}
?>