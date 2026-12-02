<?php
class AuthController extends Controller {
    private $userModel;
    public function __construct() { $this->userModel = new UserModel(); }

    public function index() {
        if ($this->isLoggedIn()) {
            $this->redirect($this->isChef() ? 'index.php?url=chef/planning' : 'index.php?url=planning');
        }
        // Vue de connexion sans layout
        require_once 'views/auth/login.php';
        exit;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $mdp = trim($_POST['mdp'] ?? '');
            $role_form = trim($_POST['role'] ?? '');
            if ($role_form === 'technicien' || $role_form === 'biologiste') $role_base = $role_form;
            elseif ($role_form === 'chef') $role_base = 'chef';
            else $this->redirect('index.php?url=auth&error=Rôle incorrect');
            $user = $this->userModel->getUserByEmailAndMdp($email, $mdp, $role_base);
            if ($user) {
                $_SESSION['user_cin'] = $user['cin'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['prenom'] = $user['prenom'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['points_total'] = $user['points_total'];
                $this->redirect($user['role'] === 'chef' ? 'index.php?url=chef/planning' : 'index.php?url=planning');
            } else {
                $this->redirect('index.php?url=auth&error=Identifiants incorrects');
            }
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('index.php?url=auth');
    }
}
?>