<div class="notif-header">
    <h1>Notifications</h1>
    <button class="btn-markall" onclick="fetch('/labgarde_mvc/index.php?url=chef/marquerToutesLues').then(() => location.reload())">✓ Tout marquer comme lu</button>
</div>

<?php if (!empty($notifications)): ?>
    <?php foreach ($notifications as $n): ?>
        <div class="notif-item <?= $n['est_lu'] ? '' : 'unread' ?>">
            <div class="notif-title"><?= htmlspecialchars($n['titre']) ?></div>
            <div class="notif-msg"><?= htmlspecialchars($n['message']) ?></div>
            <div class="notif-date"><?= date('d/m/Y H:i', strtotime($n['date_notification'])) ?></div>
            <?php if (!$n['est_lu']): ?>
                <form action="/labgarde_mvc/index.php?url=chef/marquerNotifLue" method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $n['id'] ?>">
                    <button type="submit" class="mark-read">Marquer comme lu</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="empty-state">Aucune notification</div>
<?php endif; ?>