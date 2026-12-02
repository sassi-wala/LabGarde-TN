<div class="content active">
    <h1 class="page-title">Mon profil</h1>
    <?php if (isset($_GET['success']) && $_GET['success'] === 'password_changed'): ?>
        <div class="alert success">Mot de passe modifié avec succès !</div>
    <?php endif; ?>
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar"><?= strtoupper(substr($user['prenom'],0,1).substr($user['nom'],0,1)) ?></div>
            <div class="profile-name"><?= htmlspecialchars($user['prenom'].' '.$user['nom']) ?></div>
            <div class="profile-role"><?= htmlspecialchars($_SESSION['role']) ?></div>
        </div>
        <div class="profile-info">
            <div class="info-row"><div class="info-label">Email</div><div class="info-value"><?= htmlspecialchars($user['email']) ?></div></div>
            <div class="info-row"><div class="info-label">Téléphone</div><div class="info-value"><?= htmlspecialchars($user['telephone'] ?? 'Non renseigné') ?></div></div>
            <div class="info-row"><div class="info-label">Spécialité</div><div class="info-value"><?= htmlspecialchars($user['specialite'] ?? 'Non renseignée') ?></div></div>
            <div class="info-row"><div class="info-label">Points totaux</div><div class="info-value"><?= $user['points_total'] ?></div></div>
        </div>
        <div class="profile-footer">
            <a href="/labgarde_mvc/index.php?url=chef/planning" class="btn-back">← Retour</a>
            <a href="/labgarde_mvc/index.php?url=profil/changePasswordForm" class="btn-change-pwd">🔒 Changer mot de passe</a>
        </div>
    </div>
</div>