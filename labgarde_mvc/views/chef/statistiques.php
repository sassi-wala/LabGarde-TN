<h1 class="page-title">Statistiques</h1>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <div class="stat-label">Gardes ce mois</div>
            <div class="stat-val"><?= (int)($gardesMois ?? 0) ?></div>
        </div>
        <div class="stat-ico">📅</div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <div class="stat-label">Taux de réalisation</div>
            <div class="stat-val"><?= (int)($taux ?? 0) ?>%</div>
        </div>
        <div class="stat-ico">✅</div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <div class="stat-label">Congés en attente</div>
            <div class="stat-val"><?= (int)($congesAttente ?? 0) ?></div>
        </div>
        <div class="stat-ico">⏳</div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <div class="stat-label">Employés actifs</div>
            <div class="stat-val"><?= (int)($employesActifs ?? 0) ?></div>
        </div>
        <div class="stat-ico">👥</div>
    </div>
</div>

<div class="card">
    <h2>Répartition par type de garde (année en cours)</h2>
    <canvas id="pieChart" style="max-width: 400px; margin: 0 auto;"></canvas>
</div>

<div class="card">
    <h2>Évolution mensuelle des gardes</h2>
    <canvas id="lineChart" style="max-height: 300px;"></canvas>
</div>

<div class="card">
    <h2>Top 5 des employés les plus actifs</h2>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr><th>Employé</th><th>Rôle</th><th>Gardes effectuées</th><th>Points</th></tr>
            </thead>
            <tbody>
                <?php if (!empty($topEmployes)): ?>
                    <?php foreach ($topEmployes as $e): ?>
                        <tr>
                            <td><?= htmlspecialchars(($e['prenom'] ?? '') . ' ' . ($e['nom'] ?? '')) ?></td>
                            <td><?= htmlspecialchars($e['role'] ?? '') ?></td>
                            <td><?= (int)($e['nb_gardes'] ?? 0) ?></td>
                            <td><?= (int)($e['points'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="empty-state">Aucune donnée disponible</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const pieLabels = <?= json_encode(array_column($repartition ?? [], 'type_garde')) ?>;
    const pieData = <?= json_encode(array_column($repartition ?? [], 'nb')) ?>;
    if (pieLabels.length && pieData.length) {
        new Chart(document.getElementById('pieChart'), {
            type: 'pie',
            data: { labels: pieLabels, datasets: [{ data: pieData, backgroundColor: ['#5B4CF5', '#1D9E75', '#E24B4A', '#F4B400'] }] }
        });
    } else {
        document.getElementById('pieChart').parentElement.innerHTML = '<p class="empty-state">Aucune donnée de répartition</p>';
    }

    const lineLabels = <?= json_encode($evolution['labels'] ?? []) ?>;
    const lineValues = <?= json_encode($evolution['values'] ?? []) ?>;
    if (lineLabels.length) {
        new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: { labels: lineLabels, datasets: [{ label: 'Nombre de gardes', data: lineValues, borderColor: '#5B4CF5', fill: false }] },
            options: { responsive: true }
        });
    } else {
        document.getElementById('lineChart').parentElement.innerHTML = '<p class="empty-state">Aucune donnée d’évolution</p>';
    }
</script>