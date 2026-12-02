<?php
class NotificationController extends Controller {
    private $notifModel;
    public function __construct() {
        if (!$this->isLoggedIn()) $this->redirect('index.php?url=/');
        $this->notifModel = new NotificationModel();
    }

    public function index() {
        $notifications = $this->notifModel->getAllByUser($_SESSION['user_cin']);
        $nonLues = $this->notifModel->getNonLues($_SESSION['user_cin']);
        $this->render('notification/index', compact('notifications', 'nonLues'));
    }

    public function marquerLue() {
        $id = $_POST['id'] ?? 0;
        if ($id) $this->notifModel->marquerLue($id);
        $this->redirect('index.php?url=notification');
    }

    public function marquerToutLu() {
        $this->notifModel->marquerToutesLues($_SESSION['user_cin']);
        $this->redirect('index.php?url=notification');
    }
}
?>