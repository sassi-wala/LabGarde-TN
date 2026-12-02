<?php
class Controller {
    protected function render($view, $data = []) {
        extract($data);
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/' . $view . '.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
    protected function redirect($url) { header("Location: " . $url); exit; }
    protected function isLoggedIn() { return isset($_SESSION['user_cin']); }
    protected function isChef() { return isset($_SESSION['role']) && $_SESSION['role'] === 'chef'; }
    protected function isEmploye() { return isset($_SESSION['role']) && in_array($_SESSION['role'], ['technicien','biologiste']); }
}
?>