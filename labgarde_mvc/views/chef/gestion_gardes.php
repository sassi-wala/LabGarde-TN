
<h1 class="page-title">Gérer les gardes</h1>

<?php if (isset($_GET['success'])): ?>
    <div class="alert success"><?= htmlspecialchars($_GET['success']) ?></div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="alert error"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<!-- Formulaire de création -->
<div class="card">
    <h2 class="card-title">➕ Créer une nouvelle garde</h2>
    <form action="/labgarde_mvc/index.php?url=chef/creerGarde" method="post" class="form-garde">
        <div class="form-row">
            <div class="form-group">
                <label>Employé</label>
                <select name="utilisateur_cin" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($employes as $e): ?>
                        <option value="<?= $e['cin'] ?>"><?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?> (<?= htmlspecialchars($e['role'] ?? '') ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Type de garde</label>
                <select name="type_garde" required>
                    <option>Garde de nuit</option>
                    <option>Week-end</option>
                    <option>Journée</option>
                    <option>Jour férié</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="date_garde" required>
            </div>
            <div class="form-row-half">
                <div class="form-group">
                    <label>Heure début</label>
                    <input type="time" name="heure_debut" required>
                </div>
                <div class="form-group">
                    <label>Heure fin</label>
                    <input type="time" name="heure_fin" required>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label>Points bonus</label>
            <input type="number" name="points" value="0" step="5">
        </div>
        <button type="submit" class="btn-submit">Créer la garde</button>
    </form>
</div>

<!-- Liste des gardes existantes -->
<div class="card">
    <h2 class="card-title">📋 Liste des gardes</h2>
    <?php if (count($gardes) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Employé</th>
                        <th>Type</th>
                        <th>Horaires</th>
                        <th>Points</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($gardes as $g): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($g['date_garde'])) ?></td>
                            <td><?= htmlspecialchars($g['prenom'] . ' ' . $g['nom']) ?></td>
                            <td><?= htmlspecialchars($g['type_garde']) ?></td>
                            <td><?= substr($g['heure_debut'],0,5) . ' - ' . substr($g['heure_fin'],0,5) ?></td>
                            <td><?= $g['points'] ?></td>
                            <td>
                                <span class="badge <?= $g['statut'] === 'planifié' ? 'badge-warning' : 'badge-success' ?>">
                                    <?= $g['statut'] === 'planifié' ? 'Planifiée' : 'Effectuée' ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="/labgarde_mvc/index.php?url=chef/supprimerGarde&id=<?= $g['id'] ?>" class="btn-icon delete" title="Supprimer" onclick="return confirm('Supprimer cette garde ?')">🗑️</a>
                                <?php if ($g['statut'] === 'planifié'): ?>
                                    <a href="/labgarde_mvc/index.php?url=chef/marquerEffectue&id=<?= $g['id'] ?>" class="btn-icon check" title="Marquer effectuée" onclick="return confirm('Marquer cette garde comme effectuée ?')">✅</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">Aucune garde en base de données.</div>
    <?php endif; ?>
</div>

