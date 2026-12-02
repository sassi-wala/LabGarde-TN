<?php
class ChefController extends Controller {
    private $gardeModel;
    private $congeModel;
    private $remplacementModel;
    private $notifModel;

    public function __construct() {
        if (!$this->isLoggedIn() || !$this->isChef()) {
            $this->redirect('index.php?url=/');
        }
        $this->gardeModel = new GardeModel();
        $this->congeModel = new CongeModel();
        $this->remplacementModel = new RemplacementModel();
        $this->notifModel = new NotificationModel();
    }

    // ========== PLANNING ÉQUIPE ==========
    public function planning() {
        $gardes = $this->gardeModel->getGardesEquipe();
        $this->render('chef/planning_equipe', compact('gardes'));
    }

    // ========== STATISTIQUES ==========
    public function statistiques() {
        $db = Database::getInstance()->getConnection();
        $annee = date('Y');
        $mois = date('m');

        $stmt = $db->prepare("SELECT COUNT(*) FROM gardes WHERE YEAR(date_garde)=? AND MONTH(date_garde)=? AND statut='planifié'");
        $stmt->execute([$annee, $mois]);
        $gardesMois = $stmt->fetchColumn() ?: 0;

        $stmt = $db->prepare("SELECT COUNT(*) FROM gardes WHERE YEAR(date_garde)=? AND statut IN ('planifié','effectué')");
        $stmt->execute([$annee]);
        $total = $stmt->fetchColumn() ?: 0;
        $stmt = $db->prepare("SELECT COUNT(*) FROM gardes WHERE YEAR(date_garde)=? AND statut='effectué'");
        $stmt->execute([$annee]);
        $effectue = $stmt->fetchColumn() ?: 0;
        $taux = $total > 0 ? round(($effectue / $total) * 100) : 0;

        $stmt = $db->prepare("SELECT COUNT(*) FROM demandes_conges WHERE statut='En attente'");
        $stmt->execute();
        $congesAttente = $stmt->fetchColumn() ?: 0;

        $stmt = $db->prepare("SELECT COUNT(DISTINCT utilisateur_cin) FROM gardes WHERE YEAR(date_garde)=?");
        $stmt->execute([$annee]);
        $employesActifs = $stmt->fetchColumn() ?: 0;

        $stmt = $db->prepare("SELECT type_garde, COUNT(*) as nb FROM gardes WHERE YEAR(date_garde)=? GROUP BY type_garde");
        $stmt->execute([$annee]);
        $repartition = $stmt->fetchAll();
        if (empty($repartition)) $repartition = [['type_garde' => 'Aucune donnée', 'nb' => 1]];

        $evolution = ['labels' => [], 'values' => []];
        for ($i = 1; $i <= 12; $i++) {
            $stmt = $db->prepare("SELECT COUNT(*) FROM gardes WHERE YEAR(date_garde)=? AND MONTH(date_garde)=?");
            $stmt->execute([$annee, $i]);
            $evolution['labels'][] = date('F', mktime(0,0,0,$i,1));
            $evolution['values'][] = (int)$stmt->fetchColumn();
        }

        $stmt = $db->prepare("
            SELECT u.nom, u.prenom, u.role,
                   COUNT(g.id) as nb_gardes,
                   COALESCE(SUM(g.points), 0) as points
            FROM utilisateur u
            LEFT JOIN gardes g ON u.cin = g.utilisateur_cin
                                 AND YEAR(g.date_garde)=? AND g.statut='effectué'
            WHERE u.role IN ('technicien','biologiste')
            GROUP BY u.cin
            ORDER BY nb_gardes DESC
            LIMIT 5
        ");
        $stmt->execute([$annee]);
        $topEmployes = $stmt->fetchAll();

        $this->render('chef/statistiques', compact(
            'gardesMois', 'taux', 'congesAttente', 'employesActifs',
            'repartition', 'evolution', 'topEmployes'
        ));
    }

    // ========== DEMANDES EN ATTENTE ==========
    public function demandes() {
        $demandesConges = $this->congeModel->getDemandesEnAttente();
        $demandesRemplacements = $this->remplacementModel->getDemandesEnAttente();
        $this->render('chef/demandes', compact('demandesConges', 'demandesRemplacements'));
    }

    public function traiterDemandeConge() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            $action = $_POST['action'] ?? '';
            $nouveauStatut = $action === 'approuver' ? 'Approuvé' : 'Refusé';
            if ($this->congeModel->updateStatut($id, $nouveauStatut)) {
                $db = Database::getInstance()->getConnection();
                $stmt = $db->prepare("SELECT utilisateur_cin FROM demandes_conges WHERE id = ?");
                $stmt->execute([$id]);
                $cin = $stmt->fetchColumn();
                $titre = $nouveauStatut === 'Approuvé' ? 'Congé approuvé' : 'Congé refusé';
                $message = $nouveauStatut === 'Approuvé' ? 'Votre demande a été approuvée.' : 'Votre demande a été refusée.';
                $this->notifModel->ajouterNotification($cin, $titre, $message);
            }
            $this->redirect('index.php?url=chef/demandes');
        }
    }

    public function suggererRemplacant() {
        $gardeId = $_GET['garde_id'] ?? 0;
        $demandeurCin = $_GET['demandeur_cin'] ?? 0;
        header('Content-Type: application/json');
        $suggestions = $this->remplacementModel->getSuggestionsIA($gardeId, $demandeurCin);
        echo json_encode(['success' => true, 'suggestions' => $suggestions]);
    }

    public function validerRemplacement() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $demandeId = $_POST['demande_id'] ?? 0;
            $gardeId = $_POST['garde_id'] ?? 0;
            $remplacantCin = $_POST['remplacant_cin'] ?? 0;
            $ok = $this->remplacementModel->approuverRemplacement($demandeId, $remplacantCin);
            if ($ok) {
                $db = Database::getInstance()->getConnection();
                $stmt = $db->prepare("UPDATE gardes SET utilisateur_cin = ? WHERE id = ?");
                $stmt->execute([$remplacantCin, $gardeId]);
                $this->notifModel->ajouterNotification($remplacantCin, 'Remplacement validé', 'Vous avez été désigné comme remplaçant.');
            }
            $this->redirect('index.php?url=chef/demandes');
        }
    }

    // ========== NOTIFICATIONS ==========
    public function notifications() {
        $notifications = $this->notifModel->getAllByUser($_SESSION['user_cin']);
        $nonLues = $this->notifModel->getNonLues($_SESSION['user_cin']);
        $this->render('chef/notifications', compact('notifications', 'nonLues'));
    }

    public function marquerNotifLue() {
        $id = $_POST['id'] ?? 0;
        if ($id) $this->notifModel->marquerLue($id);
        $this->redirect('index.php?url=chef/notifications');
    }

    public function marquerToutesLues() {
        $this->notifModel->marquerToutesLues($_SESSION['user_cin']);
        $this->redirect('index.php?url=chef/notifications');
    }

    // ========== GESTION DES GARDES ==========
    public function gestionGardes() {
        $gardes = $this->gardeModel->getAllGardes();
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT cin, nom, prenom, role FROM utilisateur WHERE role IN ('technicien','biologiste')");
        $stmt->execute();
        $employes = $stmt->fetchAll();
        $this->render('chef/gestion_gardes', compact('gardes', 'employes'));
    }

    public function creerGarde() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cin = $_POST['utilisateur_cin'] ?? 0;
            $type = $_POST['type_garde'] ?? '';
            $date = $_POST['date_garde'] ?? '';
            $debut = $_POST['heure_debut'] ?? '';
            $fin = $_POST['heure_fin'] ?? '';
            $points = $_POST['points'] ?? 0;
            $this->gardeModel->creerGarde($cin, $type, $date, $debut, $fin, $points);
            $this->redirect('index.php?url=chef/gestionGardes');
        }
    }

    public function supprimerGarde() {
        $id = $_GET['id'] ?? 0;
        if ($id) $this->gardeModel->supprimerGarde($id);
        $this->redirect('index.php?url=chef/gestionGardes');
    }

    public function marquerEffectue() {
        $id = $_GET['id'] ?? 0;
        if ($id) $this->gardeModel->marquerEffectue($id);
        $this->redirect('index.php?url=chef/planning');
    }

    // ========== PROFIL ET HISTORIQUE POUR CHEF ==========
    public function profil() {
        $cin = $_SESSION['user_cin'];
        $userModel = new UserModel();
        $user = $userModel->getUserProfile($cin);
        $this->render('chef/profil', compact('user'));
    }

    public function historique() {
        $db = Database::getInstance()->getConnection();
        $annee = isset($_GET['annee']) ? (int)$_GET['annee'] : null;
        $employe_cin = isset($_GET['employe']) ? (int)$_GET['employe'] : null;
    
        // Requête principale
        $sql = "SELECT g.date_garde, g.type_garde, g.heure_debut, g.heure_fin, g.points, 
                       u.nom, u.prenom, u.role, u.cin
                FROM gardes g 
                JOIN utilisateur u ON g.utilisateur_cin = u.cin 
                WHERE g.statut = 'effectué'";
        $params = [];
        if ($annee) {
            $sql .= " AND YEAR(g.date_garde) = ?";
            $params[] = $annee;
        }
        if ($employe_cin) {
            $sql .= " AND u.cin = ?";
            $params[] = $employe_cin;
        }
        $sql .= " ORDER BY g.date_garde DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $gardes = $stmt->fetchAll();
    
        // Total des points
        $totalPoints = array_sum(array_column($gardes, 'points'));
    
        // Années disponibles
        $stmtAnnee = $db->prepare("SELECT DISTINCT YEAR(date_garde) as annee FROM gardes WHERE statut='effectué' ORDER BY annee DESC");
        $stmtAnnee->execute();
        $annees = $stmtAnnee->fetchAll();
    
        // Employés (techniciens et biologistes) pour le filtre
        $stmtEmp = $db->prepare("SELECT cin, nom, prenom, role FROM utilisateur WHERE role IN ('technicien','biologiste') ORDER BY nom");
        $stmtEmp->execute();
        $employes = $stmtEmp->fetchAll();
    
        $this->render('chef/historique', compact('gardes', 'totalPoints', 'annees', 'annee', 'employes', 'employe_cin'));
    }

    public function changePasswordForm() {
        $this->render('chef/change_password');
    }

    public function updatePassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cin = $_SESSION['user_cin'];
            $old = $_POST['old_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            $userModel = new UserModel();

            if ($new !== $confirm) {
                $this->redirect('index.php?url=chef/changePasswordForm&error=passwords_dont_match');
            }
            if (strlen($new) < 4) {
                $this->redirect('index.php?url=chef/changePasswordForm&error=password_too_short');
            }
            $success = $userModel->changePassword($cin, $old, $new);
            if ($success) {
                $this->redirect('index.php?url=chef/profil&success=password_changed');
            } else {
                $this->redirect('index.php?url=chef/changePasswordForm&error=wrong_old_password');
            }
        }
    }
    public function modifierGardeForm() {
        $id = $_GET['id'] ?? 0;
        $garde = $this->gardeModel->getGardeById($id);
        $employes = (new UserModel())->getAllEmployes(); // méthode à créer ou utiliser la même requête
        $this->render('chef/modifier_garde', compact('garde', 'employes'));
    }
}

?>