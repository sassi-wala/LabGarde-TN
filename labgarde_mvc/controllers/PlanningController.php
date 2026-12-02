<?php
class PlanningController extends Controller {
    private $gardeModel;
    private $congeModel;
    public function __construct() {
        if (!$this->isLoggedIn() || $this->isChef()) $this->redirect('/');
        $this->gardeModel = new GardeModel();
        $this->congeModel = new CongeModel();
    }

    public function index() {
        $cin = $_SESSION['user_cin'];
        $gardes = $this->gardeModel->getGardesEmploye($cin);
        $demandes = $this->congeModel->getDemandesByUser($cin);
        $points = $_SESSION['points_total'];
        $conges_restants = 30 - $this->congeModel->countCongesPris($cin);
        $this->render('planning/index', compact('gardes', 'demandes', 'points', 'conges_restants'));
    }
}
?>