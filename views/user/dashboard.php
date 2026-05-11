<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2><i class="bi bi-speedometer2 me-2"></i>Mes Dons</h2>
            <p class="text-muted mb-0 small">
                Bonjour, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong> !
                Voici un aperçu de vos contributions.
            </p>
        </div>
        <a href="index.php?action=make_donation" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i>Faire un don
        </a>
    </div>
</div>

<?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success d-flex align-items-center gap-2 alert-dismissible fade show">
        <i class="bi bi-check-circle-fill flex-shrink-0"></i>
        <span>Votre don a été soumis avec succès ! Il sera examiné par un agent.</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Summary cards -->
<?php
    $total_amount   = array_sum(array_column(array_filter($donations, fn($d) => $d['statut'] === 'accepte'), 'montant'));
    $count_accepted = count(array_filter($donations, fn($d) => $d['statut'] === 'accepte'));
    $count_pending  = count(array_filter($donations, fn($d) => $d['statut'] === 'en_attente'));
    $count_rejected = count(array_filter($donations, fn($d) => $d['statut'] === 'rejete'));
?>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100" style="border-left-color:#3b82f6;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-collection me-1"></i>Total dons</p>
                <h3 class="fw-800 mb-0 text-primary"><?php echo count($donations); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100" style="border-left-color:#10b981;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-check-circle me-1"></i>Acceptés</p>
                <h3 class="fw-800 mb-0 text-success"><?php echo $count_accepted; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100" style="border-left-color:#f59e0b;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-hourglass-split me-1"></i>En attente</p>
                <h3 class="fw-800 mb-0 text-warning"><?php echo $count_pending; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100" style="border-left-color:#10b981;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-cash-stack me-1"></i>Montant total</p>
                <h3 class="fw-800 mb-0 text-success" style="font-size:1.1rem;"><?php echo number_format($total_amount, 3); ?> TND</h3>
            </div>
        </div>
    </div>
</div>

<!-- Donations table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-600"><i class="bi bi-table me-2"></i>Historique de mes dons</span>
        <span class="badge bg-secondary"><?php echo count($donations); ?> don(s)</span>
    </div>
    <div class="card-body p-0">
        <?php if(empty($donations)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted mb-3 d-block"></i>
                <h5 class="fw-600">Aucun don pour le moment</h5>
                <p class="text-muted small mb-3">Commencez à soutenir une cause dès aujourd'hui.</p>
                <a href="index.php?action=make_donation" class="btn btn-success">
                    <i class="bi bi-heart me-1"></i>Faire mon premier don
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Cause</th>
                            <th>Montant</th>
                            <th class="d-none d-sm-table-cell">Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($donations as $don): ?>
                        <tr>
                            <td class="text-muted small"><?php echo $don['id_don']; ?></td>
                            <td class="fw-600"><?php echo htmlspecialchars($don['nom_cause']); ?></td>
                            <td class="fw-700" style="color:#10b981;"><?php echo number_format($don['montant'], 3); ?> TND</td>
                            <td class="d-none d-sm-table-cell text-muted small">
                                <?php echo date('d/m/Y', strtotime($don['date_don'])); ?>
                            </td>
                            <td>
                                <?php
                                    $badges = [
                                        'en_attente' => ['warning',  'bi-hourglass-split', 'En attente'],
                                        'accepte'    => ['success',  'bi-check-circle',    'Accepté'],
                                        'rejete'     => ['danger',   'bi-x-circle',        'Rejeté'],
                                    ];
                                    $b = $badges[$don['statut']] ?? ['secondary', 'bi-question', $don['statut']];
                                ?>
                                <span class="badge bg-<?php echo $b[0]; ?>">
                                    <i class="bi <?php echo $b[1]; ?> me-1"></i><?php echo $b[2]; ?>
                                </span>
                                <?php if(!empty($don['anonyme'])): ?>
                                    <span class="badge bg-secondary ms-1" title="Don anonyme">
                                        <i class="bi bi-eye-slash"></i>
                                    </span>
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
