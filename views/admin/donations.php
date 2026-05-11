<?php
include __DIR__ . '/../layouts/header.php';

/* ── Pagination ── */
$perPage     = 15;
$totalItems  = count($donations);
$totalPages  = max(1, (int)ceil($totalItems / $perPage));
$currentPage = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
$offset      = ($currentPage - 1) * $perPage;
$pageDonations = array_slice($donations, $offset, $perPage);

/* Build query string without 'page' for pagination links */
$qp = $_GET;
unset($qp['page']);
$qpStr = http_build_query($qp);
$pageBase = 'index.php?' . $qpStr . ($qpStr ? '&' : '') . 'page=';
$anchor   = '#donations-table';
?>

<div class="page-header">
    <h2><i class="bi bi-cash-stack me-2 text-success"></i>Gestion des dons</h2>
    <p class="text-muted mb-0 small">Voir, filtrer et supprimer les dons.</p>
</div>

<?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success d-flex align-items-center gap-2 alert-dismissible fade show">
        <i class="bi bi-check-circle-fill flex-shrink-0"></i>
        <span>Don supprimé avec succès.</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-funnel"></i>
        <span class="fw-600">Filtrer les dons</span>
        <?php
            $hasFilter = !empty($_GET['montant_min']) || !empty($_GET['montant_max'])
                      || !empty($_GET['date_debut'])  || !empty($_GET['date_fin'])
                      || !empty($_GET['code_cause'])  || !empty($_GET['statut']);
        ?>
        <?php if($hasFilter): ?>
            <a href="index.php?action=admin_donations" class="btn btn-sm btn-outline-secondary ms-auto">
                <i class="bi bi-x me-1"></i>Réinitialiser
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-3">
            <input type="hidden" name="action" value="admin_donations">
            <div class="col-6 col-md-2">
                <label class="form-label small fw-600">Montant min</label>
                <input type="number" class="form-control form-control-sm" name="montant_min"
                       placeholder="0" value="<?php echo htmlspecialchars($_GET['montant_min'] ?? ''); ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-600">Montant max</label>
                <input type="number" class="form-control form-control-sm" name="montant_max"
                       placeholder="∞" value="<?php echo htmlspecialchars($_GET['montant_max'] ?? ''); ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-600">Date début</label>
                <input type="date" class="form-control form-control-sm" name="date_debut"
                       value="<?php echo htmlspecialchars($_GET['date_debut'] ?? ''); ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-600">Date fin</label>
                <input type="date" class="form-control form-control-sm" name="date_fin"
                       value="<?php echo htmlspecialchars($_GET['date_fin'] ?? ''); ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-600">Cause</label>
                <select class="form-select form-select-sm" name="code_cause">
                    <option value="">Toutes</option>
                    <?php foreach($causes as $cause): ?>
                    <option value="<?php echo $cause['code_cause']; ?>"
                        <?php echo (isset($_GET['code_cause']) && $_GET['code_cause'] == $cause['code_cause']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cause['nom_cause']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-600">Statut</label>
                <select class="form-select form-select-sm" name="statut">
                    <option value="">Tous</option>
                    <option value="en_attente" <?php echo (($_GET['statut'] ?? '') === 'en_attente') ? 'selected' : ''; ?>>En attente</option>
                    <option value="accepte"    <?php echo (($_GET['statut'] ?? '') === 'accepte')    ? 'selected' : ''; ?>>Accepté</option>
                    <option value="rejete"     <?php echo (($_GET['statut'] ?? '') === 'rejete')     ? 'selected' : ''; ?>>Rejeté</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Donations table -->
<div class="card" id="donations-table">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-600"><i class="bi bi-table me-2"></i>Liste des dons</span>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small">
                <?php echo $offset + 1; ?>–<?php echo min($offset + $perPage, $totalItems); ?>
                sur <?php echo $totalItems; ?>
            </span>
            <span class="badge bg-secondary"><?php echo $totalItems; ?> don(s)</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Donateur</th>
                        <th>Montant</th>
                        <th class="d-none d-sm-table-cell">Date</th>
                        <th class="d-none d-md-table-cell">Cause</th>
                        <th>Statut</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($pageDonations)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Aucun don trouvé.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach($pageDonations as $don): ?>
                    <tr>
                        <td class="text-muted small"><?php echo $don['id_don']; ?></td>
                        <td>
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle me-1"
                                  style="width:26px;height:26px;background:var(--bg);font-size:.7rem;font-weight:700;color:var(--primary);">
                                <?php echo strtoupper(substr($don['donateur_nom'], 0, 1)); ?>
                            </span>
                            <?php echo htmlspecialchars($don['donateur_nom']); ?>
                        </td>
                        <td class="fw-700" style="color:var(--success);"><?php echo number_format($don['montant'], 3); ?> TND</td>
                        <td class="d-none d-sm-table-cell text-muted small">
                            <?php echo date('d/m/Y', strtotime($don['date_don'])); ?>
                        </td>
                        <td class="d-none d-md-table-cell text-muted small">
                            <?php echo htmlspecialchars($don['nom_cause']); ?>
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
                        </td>
                        <td class="text-end">
                            <a href="index.php?action=delete_donation&id=<?php echo $don['id_don']; ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Supprimer ce don ?')"
                               title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if($totalPages > 1): ?>
    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="text-muted small">
            Page <?php echo $currentPage; ?> sur <?php echo $totalPages; ?>
        </span>
        <nav aria-label="Pagination des dons">
            <ul class="pagination mb-0">
                <li class="page-item <?php echo $currentPage <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?php echo $pageBase . ($currentPage - 1) . $anchor; ?>" aria-label="Précédent">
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
                    <a class="page-link" href="<?php echo $pageBase . ($currentPage + 1) . $anchor; ?>" aria-label="Suivant">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
