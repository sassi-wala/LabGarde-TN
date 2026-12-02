<h1 class="page-title">Mon historique</h1>
<div class="stats-row">
    <div class="stat-card"><div class="stat-info"><div class="stat-label">Total des points</div><div class="stat-val"><?= $totalPoints ?></div></div><div class="stat-ico">⭐</div></div>
</div>
<div class="card">
    <div class="filter-bar">
        <form method="get" action="/labgarde_mvc/index.php?url=profil/historique">
            <label>Filtrer par année :</label>
            <select name="annee" onchange="this.form.submit()">
                <option value="">Toutes les années</option>
                <?php foreach ($annees as $a): ?>
                    <option value="<?= $a['annee'] ?>" <?= ($annee == $a['annee']) ? 'selected' : '' ?>><?= $a['annee'] ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
    <?php if (!empty($gardes)): ?>
        <table class="data-table">
            <thead><tr><th>Date</th><th>Type</th><th>Horaires</th><th>Points</th></tr></thead>
            <tbody>
                <?php foreach ($gardes as $g): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($g['date_garde'])) ?></td>
                    <td><?= htmlspecialchars($g['type_garde']) ?></td>
                    <td><?= substr($g['heure_debut'],0,5).' - '.substr($g['heure_fin'],0,5) ?></td>
                    <td class="points">+<?= $g['points'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">Aucune garde effectuée.</div>
    <?php endif; ?>
</div>