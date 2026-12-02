<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>LabGarde TN</title>
    <link rel="stylesheet" href="/labgarde_mvc/public/css/<?= isset($_SESSION['role']) && $_SESSION['role'] === 'chef' ? 'chef.css' : 'dashboard.css' ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-icon">
            <svg viewBox="0 0 24 24">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
            </svg>
        </div>
        <span class="logo-text">LabGarde TN</span>
        <span class="close-sidebar" onclick="toggleSidebar()"></span>
    </div>

    <nav class="nav-items">
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'chef'): ?>
            <!-- Chef specific menu -->
            <button class="nav-item" onclick="location.href='/labgarde_mvc/index.php?url=chef/planning'">📅 Planning Équipe</button>
            <button class="nav-item" onclick="location.href='/labgarde_mvc/index.php?url=chef/statistiques'">📊 Statistiques</button>
            <button class="nav-item" onclick="location.href='/labgarde_mvc/index.php?url=chef/demandes'">📋 Demandes en attente</button>
            <button class="nav-item" onclick="location.href='/labgarde_mvc/index.php?url=chef/notifications'">🔔 Notifications</button>
            <button class="nav-item" onclick="location.href='/labgarde_mvc/index.php?url=chef/gestionGardes'">⚙️ Gérer les gardes</button>
            <button class="nav-item" onclick="location.href='/labgarde_mvc/index.php?url=chef/profil'">🏠 Mon profil</button>
            <button class="nav-item" onclick="location.href='/labgarde_mvc/index.php?url=chef/historique'">📅 Mon historique</button>
        <?php else: ?>
            <!-- Employé menu -->
            <button class="nav-item" onclick="location.href='/labgarde_mvc/index.php?url=planning'">📅 Mon Planning</button>
            <button class="nav-item" onclick="location.href='/labgarde_mvc/index.php?url=conge'">📝 Demande de congé</button>
            <button class="nav-item" onclick="location.href='/labgarde_mvc/index.php?url=notification'">🔔 Notifications</button>
            <button class="nav-item" onclick="location.href='/labgarde_mvc/index.php?url=profil'">🏠 Mon profil</button>
            <button class="nav-item" onclick="location.href='/labgarde_mvc/index.php?url=profil/historique'">📅 Mon historique</button>
        <?php endif; ?>
    </nav>

    <div class="user-card">
        <div class="user-avatar"><?= strtoupper(substr($_SESSION['prenom'] ?? '', 0, 1) . substr($_SESSION['nom'] ?? '', 0, 1)) ?></div>
        <div class="user-info">
            <div class="user-name"><?= htmlspecialchars(($_SESSION['prenom'] ?? '') . ' ' . ($_SESSION['nom'] ?? '')) ?></div>
            <div class="user-role"><?= htmlspecialchars($_SESSION['role'] ?? '') ?></div>
        </div>
        <button class="logout-btn" onclick="location.href='/labgarde_mvc/index.php?url=auth/logout'">🚪</button>
    </div>
</aside>

<main class="main">
    <div class="topbar">
        <div class="topbar-title">
            <?php
            $url = $_GET['url'] ?? '';
            if (str_contains($url, 'chef/planning')) echo 'Planning Équipe';
            elseif (str_contains($url, 'chef/statistiques')) echo 'Statistiques';
            elseif (str_contains($url, 'chef/demandes')) echo 'Demandes en attente';
            elseif (str_contains($url, 'chef/notifications')) echo 'Notifications';
            elseif (str_contains($url, 'chef/gestionGardes')) echo 'Gérer les gardes';
            elseif (str_contains($url, 'chef/profil')) echo 'Mon profil';
            elseif (str_contains($url, 'chef/historique')) echo 'Mon historique';
            elseif (str_contains($url, 'planning')) echo 'Mon Planning';
            elseif (str_contains($url, 'conge')) echo 'Demande de congé';
            elseif (str_contains($url, 'notification')) echo 'Notifications';
            elseif (str_contains($url, 'profil/historique')) echo 'Mon historique';
            elseif (str_contains($url, 'profil')) echo 'Mon profil';
            else echo 'Accueil';
            ?>
        </div>
        <div style="display: flex; align-items: center; gap: 15px;">
            <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
            <div class="topbar-user">
                <div>
                    <div class="topbar-name"><?= htmlspecialchars(($_SESSION['prenom'] ?? '') . ' ' . ($_SESSION['nom'] ?? '')) ?></div>
                    <div class="topbar-role"><?= htmlspecialchars($_SESSION['role'] ?? '') ?></div>
                </div>
                <div class="user-avatar small"><?= strtoupper(substr($_SESSION['prenom'] ?? '', 0, 1) . substr($_SESSION['nom'] ?? '', 0, 1)) ?></div>
            </div>
        </div>
    </div>
    <div class="content active">