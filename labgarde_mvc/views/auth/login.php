<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - LabGarde TN</title>
    <link rel="stylesheet" href="/labgarde_mvc/public/css/login.css">
</head>
<body>
<div class="login-box">
    <div class="login-logo">
        <div class="logo-icon">
            <svg viewBox="0 0 24 24">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
            </svg>
        </div>
        <div>
            <h1>LabGarde TN</h1>
            <p>Gestion des gardes de laboratoire</p>
        </div>
    </div>
    <form action="/labgarde_mvc/index.php?url=auth/login" method="post">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="nom@labgarde.tn" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="mdp" placeholder="••••••••" required>
        </div>
        <div class="role-group">
            <label>Rôle</label>
            <div class="role-options">
                <label><input type="radio" name="role" value="technicien" checked> Technicien</label>
                <label><input type="radio" name="role" value="biologiste"> Biologiste</label>
                <label><input type="radio" name="role" value="chef"> Chef de service</label>
            </div>
        </div>
        <?php if (isset($_GET['error'])): ?>
            <div class="error-msg"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>
        <button type="submit" class="btn-login">Se connecter</button>
    </form>
    <div class="links-bottom">
        <a href="/labgarde_mvc/accueil.html">← Accueil</a>
    </div>
</div>
</body>
</html>