<h1 class="page-title">Planning Équipe</h1>
<div class="card">
    <?php if (!empty($gardes)): ?>
        <table class="planning-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Employé</th>
                    <th>Type</th>
                    <th>Horaires</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($gardes as $g): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($g['date_garde'])) ?></td>
                        <td><?= htmlspecialchars($g['prenom'] . ' ' . $g['nom']) ?></td>
                        <td><?= htmlspecialchars($g['type_garde']) ?></td>
                        <td><?= substr($g['heure_debut'],0,5) . ' - ' . substr($g['heure_fin'],0,5) ?></td>
                        <td><?= htmlspecialchars($g['role']) ?></td>
                        <td>
                            <?php if ($g['statut'] === 'effectué'): ?>
                                <span class="badge-success">Effectuée</span>
                            <?php elseif ($g['statut'] === 'planifié'): ?>
                                <span class="badge-warning">À venir</span>
                            <?php else: ?>
                                <?= $g['statut'] ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($g['statut'] === 'planifié'): ?>
                                <a href="/labgarde_mvc/index.php?url=chef/marquerEffectue&id=<?= $g['id'] ?>" class="btn-mark-effectue" onclick="return confirm('Marquer cette garde comme effectuée ?')">✅ Effectuée</a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">Aucune garde planifiée.</div>
    <?php endif; ?>
</div>