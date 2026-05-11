<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2><i class="bi bi-shield-check me-2 text-primary"></i>Tableau de bord Agent</h2>
            <p class="text-muted mb-0 small">
                Bonjour, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong> !
                Vérifiez et traitez les dons soumis.
            </p>
        </div>
        <a href="index.php?action=my_verifications" class="btn btn-outline-primary">
            <i class="bi bi-clock-history me-1"></i>Historique complet
        </a>
    </div>
</div>

<?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success d-flex align-items-center gap-2 alert-dismissible fade show">
        <i class="bi bi-check-circle-fill flex-shrink-0"></i>
        <span>Vérification enregistrée avec succès !</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
    <?php
        $errorMessages = [
            'missing_id'        => 'Identifiant du don manquant.',
            'not_found'         => 'Don introuvable. Il a peut-être été supprimé.',
            'already_processed' => 'Ce don a déjà été traité (accepté ou rejeté).',
        ];
        $msg = $errorMessages[$_GET['error']] ?? 'Une erreur inattendue s\'est produite.';
    ?>
    <div class="alert alert-warning d-flex align-items-center gap-2 alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
        <span><?php echo htmlspecialchars($msg); ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- ══════════════════════════════════════════
     AGENT STATS SECTION
══════════════════════════════════════════ -->
<?php
    $total   = (int)($agentStats['total']          ?? 0);
    $acc     = (int)($agentStats['accepte']         ?? 0);
    $rej     = (int)($agentStats['rejete']          ?? 0);
    $today   = (int)($agentStats['today']           ?? 0);
    $week    = (int)($agentStats['this_week']       ?? 0);
    $montant = (float)($agentStats['montant_valide'] ?? 0);
    $accRate = $total > 0 ? round(($acc / $total) * 100) : 0;
    $pending = count($donations);
?>

<div class="row g-3 mb-4">
    <!-- Pending -->
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100" style="border-left-color:#f59e0b;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-hourglass-split me-1"></i>En attente</p>
                <h3 class="fw-800 mb-0 text-warning"><?php echo $pending; ?></h3>
            </div>
        </div>
    </div>
    <!-- Total verified -->
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100" style="border-left-color:#3b82f6;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-collection me-1"></i>Total vérifiés</p>
                <h3 class="fw-800 mb-0 text-primary"><?php echo $total; ?></h3>
            </div>
        </div>
    </div>
    <!-- Accepted -->
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100" style="border-left-color:#10b981;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-check-circle me-1"></i>Acceptés</p>
                <h3 class="fw-800 mb-0 text-success"><?php echo $acc; ?></h3>
            </div>
        </div>
    </div>
    <!-- Rejected -->
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100" style="border-left-color:#e94560;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-x-circle me-1"></i>Rejetés</p>
                <h3 class="fw-800 mb-0 text-danger"><?php echo $rej; ?></h3>
            </div>
        </div>
    </div>
    <!-- Today -->
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100" style="border-left-color:#8b5cf6;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-calendar-day me-1"></i>Aujourd'hui</p>
                <h3 class="fw-800 mb-0" style="color:#8b5cf6;"><?php echo $today; ?></h3>
            </div>
        </div>
    </div>
    <!-- Amount validated -->
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100" style="border-left-color:#10b981;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-cash-stack me-1"></i>Montant validé</p>
                <h3 class="fw-800 mb-0 text-success" style="font-size:.95rem;"><?php echo number_format($montant, 0, ',', ' '); ?> TND</h3>
            </div>
        </div>
    </div>
</div>

<!-- Acceptance rate + chart row -->
<div class="row g-4 mb-4">

    <!-- Acceptance rate card -->
    <div class="col-12 col-md-4">
        <div class="card h-100">
            <div class="card-header fw-600">
                <i class="bi bi-speedometer2 me-2 text-primary"></i>Taux d'acceptation
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
                <!-- Donut chart via canvas -->
                <div style="position:relative;width:160px;height:160px;">
                    <canvas id="rateDonut"></canvas>
                    <div class="position-absolute top-50 start-50 translate-middle text-center">
                        <div class="fw-800" style="font-size:1.8rem;color:var(--text);"><?php echo $accRate; ?>%</div>
                        <div class="text-muted small">acceptés</div>
                    </div>
                </div>
                <div class="d-flex gap-3 mt-3 small">
                    <span><span class="badge" style="background:#10b981;">&nbsp;</span> Acceptés (<?php echo $acc; ?>)</span>
                    <span><span class="badge" style="background:#e94560;">&nbsp;</span> Rejetés (<?php echo $rej; ?>)</span>
                </div>
                <?php if($total > 0): ?>
                <div class="w-100 mt-3">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Cette semaine</span>
                        <span class="fw-600"><?php echo $week; ?> vérification(s)</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width:<?php echo $total > 0 ? round(($week/$total)*100) : 0; ?>%;background:#8b5cf6;"></div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Monthly activity chart -->
    <div class="col-12 col-md-8">
        <div class="card h-100">
            <div class="card-header fw-600">
                <i class="bi bi-bar-chart me-2 text-primary"></i>Activité des 6 derniers mois
            </div>
            <div class="card-body p-3">
                <?php if(empty($monthlyStats)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-bar-chart fs-1 d-block mb-2"></i>
                        Pas encore de données d'activité.
                    </div>
                <?php else: ?>
                    <canvas id="monthlyChart" style="max-height:220px;"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════
     PENDING DONATIONS TABLE
══════════════════════════════════════════ -->
<div class="card">
    <div class="card-header d-flex align-items-center gap-2"
         style="background:linear-gradient(135deg,#f59e0b,#d97706);">
        <i class="bi bi-hourglass-split text-white"></i>
        <span class="fw-600 text-white">Dons en attente de vérification</span>
        <span class="badge bg-dark ms-auto"><?php echo $pending; ?></span>
    </div>
    <div class="card-body p-0">
        <?php if(empty($donations)): ?>
            <div class="text-center py-5">
                <i class="bi bi-check-all fs-1 text-success mb-3 d-block"></i>
                <h5 class="fw-600">Tout est à jour !</h5>
                <p class="text-muted small">Aucun don en attente de vérification.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Donateur</th>
                            <th>Montant</th>
                            <th class="d-none d-sm-table-cell">Date</th>
                            <th class="d-none d-md-table-cell">Cause</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($donations as $don): ?>
                        <tr>
                            <td class="text-muted small"><?php echo $don['id_don']; ?></td>
                            <td>
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle me-1"
                                      style="width:28px;height:28px;background:var(--bg);font-size:.75rem;font-weight:700;color:var(--primary);">
                                    <?php echo strtoupper(substr($don['donateur_nom'], 0, 1)); ?>
                                </span>
                                <?php echo htmlspecialchars($don['donateur_nom']); ?>
                            </td>
                            <td class="fw-700" style="color:var(--success);">
                                <?php echo number_format($don['montant'], 3); ?> TND
                            </td>
                            <td class="d-none d-sm-table-cell text-muted small">
                                <?php echo date('d/m/Y', strtotime($don['date_don'])); ?>
                            </td>
                            <td class="d-none d-md-table-cell text-muted small">
                                <?php echo htmlspecialchars($don['nom_cause']); ?>
                            </td>
                            <td class="text-end">
                                <a href="index.php?action=verify_donation&id=<?php echo $don['id_don']; ?>"
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye me-1"></i>Vérifier
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
/* ── Donut: acceptance rate ── */
(function() {
    const acc  = <?php echo $acc; ?>;
    const rej  = <?php echo $rej; ?>;
    const ctx  = document.getElementById('rateDonut');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: acc + rej > 0 ? [acc, rej] : [1, 0],
                backgroundColor: acc + rej > 0 ? ['#10b981','#e94560'] : ['#e2e8f0','#e2e8f0'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            cutout: '72%',
            responsive: true,
            plugins: { legend: { display: false }, tooltip: { enabled: acc + rej > 0 } }
        }
    });
})();

/* ── Bar: monthly activity ── */
(function() {
    const canvas = document.getElementById('monthlyChart');
    if (!canvas) return;
    const labels  = <?php echo json_encode(array_column($monthlyStats, 'label')); ?>;
    const accData = <?php echo json_encode(array_map('intval', array_column($monthlyStats, 'accepte'))); ?>;
    const rejData = <?php echo json_encode(array_map('intval', array_column($monthlyStats, 'rejete'))); ?>;

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Acceptés',
                    data: accData,
                    backgroundColor: '#10b981',
                    borderRadius: 6,
                    borderSkipped: false
                },
                {
                    label: 'Rejetés',
                    data: rejData,
                    backgroundColor: '#e94560',
                    borderRadius: 6,
                    borderSkipped: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top', labels: { font: { size: 12 }, boxWidth: 12 } }
            },
            scales: {
                x: { grid: { display: false }, stacked: false },
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.05)' }, ticks: { stepSize: 1 } }
            }
        }
    });
})();
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
