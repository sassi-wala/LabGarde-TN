<link rel="stylesheet" href="/labgarde_mvc/public/css/chef.css">
<h1 class="page-title">Changer mon mot de passe</h1>
<?php if (isset($_GET['error'])): ?>
    <div class="alert error"><?php
        $error = $_GET['error'];
        if ($error === 'passwords_dont_match') echo "Les nouveaux mots de passe ne correspondent pas.";
        elseif ($error === 'password_too_short') echo "Le mot de passe doit contenir au moins 4 caractères.";
        elseif ($error === 'wrong_old_password') echo "Ancien mot de passe incorrect.";
        else echo "Une erreur est survenue.";
    ?></div>
<?php endif; ?>
<div class="card" style="max-width:500px; margin:0 auto;">
    <form action="/labgarde_mvc/index.php?url=chef/updatePassword" method="post">
        <div class="form-group"><label>Ancien mot de passe</label><input type="password" name="old_password" required></div>
        <div class="form-group"><label>Nouveau mot de passe</label><input type="password" name="new_password" required><small>Minimum 4 caractères</small></div>
        <div class="form-group"><label>Confirmer</label><input type="password" name="confirm_password" required></div>
        <div class="form-actions"><button type="submit" class="btn-submit">Changer</button><a href="/labgarde_mvc/index.php?url=chef/profil" class="btn-cancel">Annuler</a></div>
    </form>
</div>