<?php
include __DIR__ . '/../layouts/header.php';

/* ── Pagination ── */
$perPage      = 15;
$totalItems   = count($transactions);
$totalPages   = max(1, (int)ceil($totalItems / $perPage));
$currentPage  = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
$offset       = ($currentPage - 1) * $perPage;
$pageTrans    = array_slice($transactions, $offset, $perPage);
$pageBase     = 'index.php?action=admin_transactions&page=';
$anchor       = '#transactions-table';
?>

<div class="page-header">
    <h2><i class="bi bi-receipt me-2 text-warning"></i>Toutes les transactions</h2>
    <p class="text-muted mb-0 small">Historique complet des vérifications effectuées.</p>
</div>

<!-- Summary -->
<?php
    $total_accepted = count(array_filter($transactions, fn($t) => $t['resultat'] === 'accepte'));
    $total_rejected = count(array_filter($transactions, fn($t) => $t['resultat'] === 'rejete'));
?>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="card stat-card" style="border-left-color:#10b981;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-check-circle me-1"></i>Acceptés</p>
                <h3 class="fw-800 mb-0 text-success"><?php echo $total_accepted; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card stat-card" style="border-left-color:#e94560;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-x-circle me-1"></i>Rejetés</p>
                <h3 class="fw-800 mb-0 text-danger"><?php echo $total_rejected; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card stat-card" style="border-left-color:#3b82f6;">
            <div class="card-body p-3">
                <p class="text-muted small mb-1"><i class="bi bi-receipt me-1"></i>Total</p>
                <h3 class="fw-800 mb-0 text-primary"><?php echo $totalItems; ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card" id="transactions-table">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-600"><i class="bi bi-table me-2"></i>Historique des vérifications</span>
        <div class="d-flex align-items-center gap-2">
            <?php if($totalPages > 1): ?>
            <span class="text-muted small">
                <?php echo $offset + 1; ?>–<?php echo min($offset + $perPage, $totalItems); ?>
                sur <?php echo $totalItems; ?>
            </span>
            <?php endif; ?>
            <span class="badge bg-secondary"><?php echo $totalItems; ?> transaction(s)</span>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if(empty($transactions)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted mb-3 d-block"></i>
                <p class="text-muted">Aucune transaction pour le moment.</p>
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
                        <th class="d-none d-lg-table-cell">Agent</th>
                        <th class="d-none d-sm-table-cell">Date</th>
                        <th>Résultat</th>
                        <th class="d-none d-lg-table-cell">Raison rejet</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($pageTrans as $t): ?>
                    <tr>
                        <td class="text-muted small"><?php echo $t['id_verif']; ?></td>
                        <td><span class="badge bg-light text-dark">#<?php echo $t['id_don']; ?></span></td>
                        <td class="d-none d-md-table-cell"><?php echo htmlspecialchars($t['donateur_nom']); ?></td>
                        <td class="fw-700" style="color:var(--success);">
                            <?php echo number_format($t['montant'], 3); ?> TND
                        </td>
                        <td class="d-none d-lg-table-cell text-muted small">
                            <?php echo htmlspecialchars($t['agent_nom']); ?>
                        </td>
                        <td class="d-none d-sm-table-cell text-muted small">
                            <?php echo date('d/m/Y', strtotime($t['date_verif'])); ?>
                        </td>
                        <td>
                            <?php if($t['resultat'] === 'accepte'): ?>
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Accepté</span>
                            <?php else: ?>
                                <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Rejeté</span>
                            <?php endif; ?>
                        </td>
                        <td class="d-none d-lg-table-cell text-muted small">
                            <?php if($t['raison_rejet']): ?>
                                <span title="<?php echo htmlspecialchars($t['raison_rejet']); ?>">
                                    <?php echo htmlspecialchars(mb_substr($t['raison_rejet'], 0, 40)) . (mb_strlen($t['raison_rejet']) > 40 ? '…' : ''); ?>
                                </span>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if($totalPages > 1): ?>
    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="text-muted small">Page <?php echo $currentPage; ?> sur <?php echo $totalPages; ?></span>
        <nav aria-label="Pagination des transactions">
            <ul class="pagination mb-0">
                <li class="page-item <?php echo $currentPage <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?php echo $pageBase . ($currentPage - 1) . $anchor; ?>">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
                <?php
                    $start = max(1, $currentPage - 2);
                    $end   = min($totalPages, $currentPage + 2);
                    if ($start > 1): ?>
                        <li class="page-item"><a class="page-link" href="<?php echo $pageBase . 1 . $anchor; ?>">1</a></li>
                        <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link">…</span></li><?php endif; ?>
                    <?php endif;
                    for ($p = $start; $p <= $end; $p++): ?>
                        <li class="page-item <?php echo $p === $currentPage ? 'active' : ''; ?>">
                            <a class="page-link" href="<?php echo $pageBase . $p . $anchor; ?>"><?php echo $p; ?></a>
                        </li>
                    <?php endfor;
                    if ($end < $totalPages): ?>
                        <?php if ($end < $totalPages - 1): ?><li class="page-item disabled"><span class="page-link">…</span></li><?php endif; ?>
                        <li class="page-item"><a class="page-link" href="<?php echo $pageBase . $totalPages . $anchor; ?>"><?php echo $totalPages; ?></a></li>
                    <?php endif; ?>
                <li class="page-item <?php echo $currentPage >= $totalPages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?php echo $pageBase . ($currentPage + 1) . $anchor; ?>">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
