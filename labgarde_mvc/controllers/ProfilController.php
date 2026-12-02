<?php
class ProfilController extends Controller {
    private $userModel;
    public function __construct() {
        if (!$this->isLoggedIn()) {
            $this->redirect('index.php?url=/');
        }
        $this->userModel = new UserModel();
    }

    public function index() {
        $cin = $_SESSION['user_cin'];
        $user = $this->userModel->getUserProfile($cin);
        $this->render('profil/index', compact('user'));
    }

    public function historique() {
        $cin = $_SESSION['user_cin'];
        $annee = isset($_GET['annee']) ? (int)$_GET['annee'] : null;
        $gardes = $this->userModel->getHistoriqueGardes($cin, $annee);
        $annees = $this->userModel->getAnneesDisponibles($cin);
        $totalPoints = array_sum(array_column($gardes, 'points'));
        $this->render('profil/historique', compact('gardes', 'annees', 'annee', 'totalPoints'));
    }

    public function changePasswordForm() {
        $this->render('profil/change_password');
    }

    public function updatePassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cin = $_SESSION['user_cin'];
            $old = $_POST['old_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            if ($new !== $confirm) {
                $this->redirect('index.php?url=profil/changePasswordForm&error=passwords_dont_match');
            }
            if (strlen($new) < 4) {
                $this->redirect('index.php?url=profil/changePasswordForm&error=password_too_short');
            }
            $success = $this->userModel->changePassword($cin, $old, $new);
            if ($success) {
                $this->redirect('index.php?url=profil&success=password_changed');
            } else {
                $this->redirect('index.php?url=profil/changePasswordForm&error=wrong_old_password');
            }
        }
    }
}
?>