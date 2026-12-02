<div class="content active">
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-info">
                <div class="stat-label">Points bonus</div>
                <div class="stat-val"><?= htmlspecialchars($points) ?></div>
            </div>
            <div class="stat-ico">⭐</div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <div class="stat-label">Congés restants</div>
                <div class="stat-val"><?= htmlspecialchars($conges_restants) ?>j</div>
            </div>
            <div class="stat-ico">🗓️</div>
        </div>
    </div>
    <div class="card">
        <h2>Mes gardes à venir</h2>
        <?php if (count($gardes) > 0): ?>
            <?php foreach ($gardes as $g): ?>
                <?php
                    $badgeClass = 'badge-day';
                    if ($g['type_garde'] === 'Garde de nuit') $badgeClass = 'badge-night';
                    elseif ($g['type_garde'] === 'Week-end') $badgeClass = 'badge-weekend';
                    elseif ($g['type_garde'] === 'Jour férié') $badgeClass = 'badge-ferie';
                ?>
                <div class="garde-card">
                    <div class="garde-info">
                        <div class="garde-date"><?= date('d/m/Y', strtotime($g['date_garde'])) ?></div>
                        <div class="garde-hours"><?= substr($g['heure_debut'],0,5) ?> - <?= substr($g['heure_fin'],0,5) ?></div>
                        <div class="<?= $badgeClass ?>"><?= htmlspecialchars($g['type_garde']) ?></div>
                    </div>
                    <button class="btn-remplacement" onclick="openRemplacementModal(<?= $g['id'] ?>, '<?= date('d/m/Y', strtotime($g['date_garde'])) ?>')">
                        🔄 Demander remplacement
                    </button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty">Aucune garde à venir</div>
        <?php endif; ?>
    </div>
    <div class="card">
        <h2>Légende des gardes</h2>
        <div class="legend">
            <span class="badge-night">🌙 Garde de nuit</span>
            <span class="badge-weekend">📅 Week-end</span>
            <span class="badge-ferie">☀️ Jour férié</span>
            <span class="badge-day">⏰ Journée</span>
        </div>
    </div>
</div>
<div id="remplacementModal" class="modal-overlay" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>🔄 Demander un remplacement</h3>
            <button class="modal-close" onclick="closeRemplacementModal()">&times;</button>
        </div>
        <form id="remplacementForm" action="/labgarde_mvc/index.php?url=remplacement/demander" method="post">
            <input type="hidden" name="garde_id" id="remplacementGardeId">
            <div class="modal-body">
                <div class="info-line">
                    <span class="info-label">Garde du :</span>
                    <span class="info-value" id="remplacementDate"></span>
                </div>
                <div class="form-group">
                    <label for="remplacementMessage">Motif (optionnel)</label>
                    <textarea name="message" id="remplacementMessage" rows="4" placeholder="Décrivez la raison du remplacement"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeRemplacementModal()">Annuler</button>
                <button type="submit" class="btn-submit">Envoyer la demande</button>
            </div>
        </form>
        <?php if (isset($_GET['success']) && $_GET['success'] === 'remplacement_sent'): ?>
    <div class="alert success">Demande de remplacement envoyée au chef.</div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="alert error">
        <?php
        $err = $_GET['error'];
        if ($err === 'missing_garde') echo "Erreur : garde non spécifiée.";
        elseif ($err === 'invalid_garde') echo "Garde invalide ou déjà effectuée.";
        elseif ($err === 'already_requested') echo "Une demande est déjà en attente pour cette garde.";
        elseif ($err === 'insert_failed') echo "Erreur technique. Veuillez réessayer.";
        else echo "Une erreur est survenue.";
        ?>
    </div>
<?php endif; ?>
    </div>
</div>
<script>
    function openRemplacementModal(gardeId, dateStr) {
        document.getElementById('remplacementGardeId').value = gardeId;
        document.getElementById('remplacementDate').innerText = dateStr;
        document.getElementById('remplacementModal').style.display = 'flex';
    }
    function closeRemplacementModal() {
        document.getElementById('remplacementModal').style.display = 'none';
    }
    window.onclick = function(event) {
        const modal = document.getElementById('remplacementModal');
        if (event.target == modal) closeRemplacementModal();
    };
</script>