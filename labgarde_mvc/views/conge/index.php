<h1 class="page-title">Demande de congé</h1>
<p class="page-sub">Soumettez votre demande au chef de service</p>

<?php if (isset($_GET['success'])): ?>
    <div class="alert success">Demande envoyée avec succès !</div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="alert error">
        <?php
        $msg = '';
        if ($_GET['error'] === 'date_passee') $msg = "La date de début ne peut pas être dans le passé.";
        elseif ($_GET['error'] === 'dates_incoherentes') $msg = "La date de fin doit être postérieure à la date de début.";
        else $msg = "Une erreur est survenue.";
        echo $msg;
        ?>
    </div>
<?php endif; ?>

<div class="card">
<form action="/labgarde_mvc/index.php?url=conge/ajouter" method="post">
        <div class="form-group">
            <label>Type de congé</label>
            <select name="type_conge" required>
                <option>Congé annuel</option>
                <option>Congé maladie</option>
                <option>Congé maternité/paternité</option>
                <option>Congé sans solde</option>
                <option>Congé exceptionnel</option>
            </select>
        </div>
        <div class="row">
            <div class="form-group">
                <label>Date de début</label>
                <input type="date" name="date_debut" required>
            </div>
            <div class="form-group">
                <label>Date de fin</label>
                <input type="date" name="date_fin" required>
            </div>
        </div>
        <div class="form-group">
            <label>Motif (optionnel)</label>
            <textarea name="motif" rows="3" placeholder="Indiquez la raison de votre demande..."></textarea>
        </div>
        <div class="form-note">
            <strong>Note :</strong> Votre demande sera examinée par le chef de service.
            Vous recevrez une notification une fois qu'elle sera approuvée ou refusée.
        </div>
        <button type="submit" class="btn-submit">Soumettre la demande</button>
    </form>
</div>

<div class="card">
    <div class="card-title">Mes demandes récentes</div>
    <?php if (count($demandes) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date demande</th>
                        <th>Type</th>
                        <th>Période</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($demandes as $d): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($d['date_demande'])) ?></td>
                            <td><?= htmlspecialchars($d['type_conge']) ?></td>
                            <td><?= date('d/m/Y', strtotime($d['date_debut'])) ?> - <?= date('d/m/Y', strtotime($d['date_fin'])) ?></td>
                            <td class="status-<?= strtolower($d['statut']) ?>"><?= htmlspecialchars($d['statut']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">Aucune demande de congé</div>
    <?php endif; ?>
</div>