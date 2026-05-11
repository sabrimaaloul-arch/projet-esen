<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2><i class="bi bi-clock-history me-2 text-primary"></i>Mes vérifications</h2>
            <p class="text-muted mb-0 small">Historique de toutes vos décisions de vérification.</p>
        </div>
        <a href="index.php?action=agent_dashboard" class="btn btn-outline-primary">
            <i class="bi bi-shield-check me-1"></i>Dons en attente
        </a>
    </div>
</div>

<!-- Summary -->
<?php
    $accepted = count(array_filter($verifications, fn($v) => $v['resultat'] === 'accepte'));
    $rejected = count(array_filter($verifications, fn($v) => $v['resultat'] === 'rejete'));
?>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="card stat-card" style="border-left-color:#10b981;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-check-circle me-1"></i>Acceptés</p>
                <h3 class="fw-800 mb-0 text-success"><?php echo $accepted; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card stat-card" style="border-left-color:#e94560;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-x-circle me-1"></i>Rejetés</p>
                <h3 class="fw-800 mb-0 text-danger"><?php echo $rejected; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card stat-card" style="border-left-color:#3b82f6;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-collection me-1"></i>Total</p>
                <h3 class="fw-800 mb-0 text-primary"><?php echo count($verifications); ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-600"><i class="bi bi-table me-2"></i>Historique</span>
        <span class="badge bg-secondary"><?php echo count($verifications); ?> vérification(s)</span>
    </div>
    <div class="card-body p-0">
        <?php if(empty($verifications)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted mb-3 d-block"></i>
                <h5 class="fw-600">Aucune vérification</h5>
                <p class="text-muted small mb-3">Vous n'avez pas encore effectué de vérification.</p>
                <a href="index.php?action=agent_dashboard" class="btn btn-primary btn-sm">
                    <i class="bi bi-shield-check me-1"></i>Voir les dons en attente
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Don</th>
                            <th class="d-none d-md-table-cell">Donateur</th>
                            <th>Montant</th>
                            <th class="d-none d-sm-table-cell">Date</th>
                            <th>Résultat</th>
                            <th class="d-none d-lg-table-cell">Raison rejet</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($verifications as $v): ?>
                        <tr>
                            <td class="text-muted small"><?php echo $v['id_verif']; ?></td>
                            <td>
                                <span class="badge bg-light text-dark">#<?php echo $v['id_don']; ?></span>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <?php echo htmlspecialchars($v['donateur_nom']); ?>
                            </td>
                            <td class="fw-700" style="color:#10b981;">
                                <?php echo number_format($v['montant'], 3); ?> TND
                            </td>
                            <td class="d-none d-sm-table-cell text-muted small">
                                <?php echo date('d/m/Y', strtotime($v['date_verif'])); ?>
                            </td>
                            <td>
                                <?php if($v['resultat'] === 'accepte'): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i>Accepté
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="bi bi-x-circle me-1"></i>Rejeté
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="d-none d-lg-table-cell text-muted small">
                                <?php if($v['raison_rejet']): ?>
                                    <span title="<?php echo htmlspecialchars($v['raison_rejet']); ?>">
                                        <?php echo htmlspecialchars(mb_substr($v['raison_rejet'], 0, 50)) . (mb_strlen($v['raison_rejet']) > 50 ? '…' : ''); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
