<h1 class="page-title">Historique des gardes effectuées</h1>

<!-- Cartes statistiques -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <div class="stat-label">Total des gardes effectuées</div>
            <div class="stat-val"><?= count($gardes) ?></div>
        </div>
        <div class="stat-ico">📊</div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <div class="stat-label">Points cumulés (équipe)</div>
            <div class="stat-val"><?= $totalPoints ?></div>
        </div>
        <div class="stat-ico">⭐</div>
    </div>
</div>

<!-- Filtres -->
<div class="card filter-card">
    <h3>Filtrer les données</h3>
    <form method="get" action="/labgarde_mvc/index.php">
    <input type="hidden" name="url" value="chef/historique">
    <div class="filter-row">
        <div class="filter-group">
            <label>Année</label>
            <select name="annee">
                <option value="">Toutes</option>
                <?php foreach ($annees as $a): ?>
                    <option value="<?= $a['annee'] ?>" <?= ($annee == $a['annee']) ? 'selected' : '' ?>><?= $a['annee'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-group">
            <label>Employé</label>
            <select name="employe">
                <option value="">Tous</option>
                <?php foreach ($employes as $e): ?>
                    <option value="<?= $e['cin'] ?>" <?= ($employe_cin == $e['cin']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?> (<?= $e['role'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn-filter">Filtrer</button>
            <a href="/labgarde_mvc/index.php?url=chef/historique" class="btn-reset">Réinitialiser</a>
        </div>
    </div>
</form>
</div>

<!-- Tableau des gardes -->
<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Employé</th>
                    <th>Rôle</th>
                    <th>Type de garde</th>
                    <th>Horaires</th>
                    <th>Points</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($gardes) > 0): ?>
                    <?php foreach ($gardes as $g): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($g['date_garde'])) ?></td>
                            <td><?= htmlspecialchars($g['prenom'] . ' ' . $g['nom']) ?></td>
                            <td><?= htmlspecialchars($g['role']) ?></td>
                            <td><?= htmlspecialchars($g['type_garde']) ?></td>
                            <td><?= substr($g['heure_debut'],0,5) . ' - ' . substr($g['heure_fin'],0,5) ?></td>
                            <td class="points">+<?= $g['points'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty-state">Aucune garde effectuée trouvée.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.filter-card {
    margin-bottom: 24px;
}
.filter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    align-items: flex-end;
}
.filter-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.filter-group label {
    font-size: 13px;
    font-weight: 500;
}
.filter-group select {
    padding: 8px 12px;
    border: 1px solid var(--border);
    border-radius: 20px;
    background: var(--bg);
}
.filter-actions {
    display: flex;
    gap: 8px;
}
.btn-filter {
    background: var(--purple);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 30px;
    cursor: pointer;
}
.btn-reset {
    background: #f0f0f0;
    color: #333;
    border: none;
    padding: 8px 16px;
    border-radius: 30px;
    text-decoration: none;
}
.btn-filter:hover, .btn-reset:hover {
    opacity: 0.9;
}
</style>