<h1 class="page-title">Demandes en attente</h1>
<?php if (empty($demandesConges) && empty($demandesRemplacements)): ?>
    <div class="empty-state">Aucune demande en attente.</div>
<?php else: ?>

    <?php if (!empty($demandesConges)): ?>
        <div class="card">
            <div class="card-title">📍 Demandes de congé</div>
            <?php foreach ($demandesConges as $dc): ?>
                <div class="demande-card">
                    <div class="demande-header">
                        <div class="demande-name"><?= htmlspecialchars($dc['prenom'] . ' ' . $dc['nom']) ?></div>
                        <div class="demande-type"><?= htmlspecialchars($dc['type_conge']) ?></div>
                    </div>
                    <div class="demande-dates">Du <?= date('d/m/Y', strtotime($dc['date_debut'])) ?> au <?= date('d/m/Y', strtotime($dc['date_fin'])) ?></div>
                    <div class="demande-motif"><?= nl2br(htmlspecialchars($dc['motif'])) ?></div>
                    <div class="demande-actions">
                        <button class="btn-approve" onclick="traiterDemandeConge(<?= $dc['id'] ?>, 'approuver')">✅ Approuver</button>
                        <button class="btn-refuse" onclick="traiterDemandeConge(<?= $dc['id'] ?>, 'refuser')">❌ Refuser</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($demandesRemplacements)): ?>
        <div class="card">
            <div class="card-title">🔄 Demandes de remplacement</div>
            <?php foreach ($demandesRemplacements as $dr): ?>
                <div class="demande-card">
                    <div class="demande-header">
                        <div class="demande-name"><?= htmlspecialchars($dr['prenom'] . ' ' . $dr['nom']) ?></div>
                        <div class="demande-type">Remplacement pour <?= htmlspecialchars($dr['type_garde']) ?></div>
                    </div>
                    <div class="demande-dates">Le <?= date('d/m/Y', strtotime($dr['date_garde'])) ?></div>
                    <div class="demande-motif"><?= nl2br(htmlspecialchars($dr['message'])) ?></div>
                    <div class="demande-actions">
                        <button class="btn-ia" onclick="suggérerRemplaçant(<?= $dr['id'] ?>, <?= $dr['garde_id'] ?>, <?= $dr['demandeur_cin'] ?>)">🤖 IA Remplaçant</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php endif; ?>

<div id="iaModal" class="modal-overlay" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>🤖 Suggestion IA - Remplacement</h3>
            <span class="modal-close" onclick="closeModal()">&times;</span>
        </div>
        <div id="modalBody"></div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeModal()">Fermer</button>
        </div>
    </div>
</div>

<script>
    function traiterDemandeConge(id, action) {
    fetch('/labgarde_mvc/index.php?url=chef/traiterDemandeConge', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}&action=${action}`
    }).then(() => location.reload());
}

function suggérerRemplaçant(demandeId, gardeId, demandeurCin) {
    fetch(`/labgarde_mvc/index.php?url=chef/suggererRemplacant&garde_id=${gardeId}&demandeur_cin=${demandeurCin}`)
        .then(r => r.json())
        .then(data => {
            const modalBody = document.getElementById('modalBody');
            if (data.success && data.suggestions.length) {
                let html = '<p>Voici les meilleurs remplaçants générés par l’IA :</p>';
                data.suggestions.forEach(s => {
                    html += `<div class="suggestion-card">
                                <div class="suggestion-name">${s.prenom} ${s.nom}</div>
                                <div class="suggestion-details">Spécialité : ${s.specialite}</div>
                                <div class="suggestion-details">Gardes ce mois : ${s.nb_gardes_mois}</div>
                                <button class="assign-btn" onclick="assignerRemplaçant(${demandeId}, ${gardeId}, ${s.cin})">✅ Assigner</button>
                            </div>`;
                });
                modalBody.innerHTML = html;
            } else {
                modalBody.innerHTML = '<p>Aucun remplaçant disponible trouvé.</p>';
            }
            document.getElementById('iaModal').style.display = 'flex';
        });
}

function assignerRemplaçant(demandeId, gardeId, remplacantCin) {
    fetch('/labgarde_mvc/index.php?url=chef/validerRemplacement', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `demande_id=${demandeId}&garde_id=${gardeId}&remplacant_cin=${remplacantCin}`
    }).then(() => location.reload());
}

function closeModal() {
    document.getElementById('iaModal').style.display = 'none';
}
</script>