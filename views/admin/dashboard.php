<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2><i class="bi bi-speedometer2 me-2"></i>Tableau de bord Admin</h2>
            <p class="text-muted mb-0 small">Vue globale de la plateforme Amanah TN.</p>
        </div>
        <span class="badge bg-danger px-3 py-2" style="font-size:.85rem;">
            <i class="bi bi-shield-fill me-1"></i>Administrateur
        </span>
    </div>
</div>

<!-- Global stats -->
<div class="row g-3 mb-5">
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100" style="border-left-color:#3b82f6;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Utilisateurs</p>
                        <h2 class="fw-800 mb-0 text-primary"><?php echo $stats['total_users']; ?></h2>
                    </div>
                    <div class="cause-icon flex-shrink-0" style="background:rgba(59,130,246,.1);">
                        <i class="bi bi-people" style="color:#3b82f6;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100" style="border-left-color:#10b981;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Total dons</p>
                        <h2 class="fw-800 mb-0 text-success"><?php echo $stats['total_dons']; ?></h2>
                    </div>
                    <div class="cause-icon flex-shrink-0" style="background:rgba(16,185,129,.1);">
                        <i class="bi bi-cash-stack" style="color:#10b981;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100" style="border-left-color:#f59e0b;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">En attente</p>
                        <h2 class="fw-800 mb-0 text-warning"><?php echo $stats['dons_en_attente']; ?></h2>
                    </div>
                    <div class="cause-icon flex-shrink-0" style="background:rgba(245,158,11,.1);">
                        <i class="bi bi-hourglass-split" style="color:#f59e0b;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100" style="border-left-color:#e94560;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Montant total</p>
                        <h2 class="fw-800 mb-0 text-danger" style="font-size:1.1rem;">
                            <?php echo number_format($stats['montant_total'], 0, ',', ' '); ?> TND
                        </h2>
                    </div>
                    <div class="cause-icon flex-shrink-0" style="background:rgba(233,69,96,.1);">
                        <i class="bi bi-cash" style="color:#e94560;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick links -->
<h5 class="fw-700 mb-3"><i class="bi bi-grid me-2 text-muted"></i>Gestion rapide</h5>
<div class="row g-3">
    <div class="col-6 col-md-3">
        <a href="index.php?action=admin_causes" class="card text-decoration-none h-100 cause-card">
            <div class="card-body text-center py-4 px-3">
                <div class="cause-icon mx-auto mb-3" style="background:rgba(233,69,96,.1);width:56px;height:56px;font-size:1.5rem;">
                    <i class="bi bi-hearts" style="color:#e94560;"></i>
                </div>
                <p class="fw-700 mb-0 text-dark">Causes</p>
                <p class="text-muted small mb-0">Gérer les causes</p>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="index.php?action=admin_donations" class="card text-decoration-none h-100 cause-card">
            <div class="card-body text-center py-4 px-3">
                <div class="cause-icon mx-auto mb-3" style="background:rgba(16,185,129,.1);width:56px;height:56px;font-size:1.5rem;">
                    <i class="bi bi-cash-stack" style="color:#10b981;"></i>
                </div>
                <p class="fw-700 mb-0 text-dark">Dons</p>
                <p class="text-muted small mb-0">Gérer les dons</p>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="index.php?action=admin_users" class="card text-decoration-none h-100 cause-card">
            <div class="card-body text-center py-4 px-3">
                <div class="cause-icon mx-auto mb-3" style="background:rgba(59,130,246,.1);width:56px;height:56px;font-size:1.5rem;">
                    <i class="bi bi-people" style="color:#3b82f6;"></i>
                </div>
                <p class="fw-700 mb-0 text-dark">Utilisateurs</p>
                <p class="text-muted small mb-0">Gérer les comptes</p>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="index.php?action=admin_transactions" class="card text-decoration-none h-100 cause-card">
            <div class="card-body text-center py-4 px-3">
                <div class="cause-icon mx-auto mb-3" style="background:rgba(245,158,11,.1);width:56px;height:56px;font-size:1.5rem;">
                    <i class="bi bi-receipt" style="color:#f59e0b;"></i>
                </div>
                <p class="fw-700 mb-0 text-dark">Transactions</p>
                <p class="text-muted small mb-0">Voir l'historique</p>
            </div>
        </a>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
