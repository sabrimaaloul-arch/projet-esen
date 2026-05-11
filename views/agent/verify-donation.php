<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

        <div class="d-flex align-items-center gap-2 mb-4">
            <a href="index.php?action=agent_dashboard" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2 class="fw-800 mb-0" style="font-size:1.4rem;">
                    Vérifier le don <span style="color:#e94560;">#<?php echo $donation['id_don']; ?></span>
                </h2>
                <p class="text-muted mb-0 small">Examinez les détails et prenez une décision.</p>
            </div>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'raison_requise'): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                <span>Veuillez fournir une raison pour le rejet.</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Donation details card -->
        <div class="card mb-4">
            <div class="card-header fw-600">
                <i class="bi bi-info-circle me-2 text-primary"></i>Détails du don
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-6">
                        <p class="text-muted small mb-1">Donateur</p>
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                  style="width:32px;height:32px;background:var(--bg);font-size:.8rem;font-weight:700;color:var(--primary);flex-shrink:0;">
                                <?php echo strtoupper(substr($donation['donateur_nom'], 0, 1)); ?>
                            </span>
                            <span class="fw-600" style="color:var(--text);"><?php echo htmlspecialchars($donation['donateur_nom']); ?></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <p class="text-muted small mb-1">Montant</p>
                        <p class="fw-800 mb-0" style="font-size:1.4rem;color:#10b981;">
                            <?php echo number_format($donation['montant'], 3); ?> TND
                        </p>
                    </div>
                    <div class="col-6">
                        <p class="text-muted small mb-1">Date du don</p>
                        <p class="fw-600 mb-0" style="color:var(--text);">
                            <i class="bi bi-calendar me-1 text-muted"></i>
                            <?php echo date('d/m/Y', strtotime($donation['date_don'])); ?>
                        </p>
                    </div>
                    <div class="col-6">
                        <p class="text-muted small mb-1">Cause</p>
                        <p class="fw-600 mb-0" style="color:var(--text);">
                            <i class="bi bi-heart-fill me-1 text-danger"></i>
                            <?php echo htmlspecialchars($donation['nom_cause']); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Verification form -->
        <div class="card">
            <div class="card-header fw-600">
                <i class="bi bi-shield-check me-2 text-primary"></i>Votre décision
            </div>
            <div class="card-body p-4">
                <form method="POST" action="index.php?action=verify_donation">
                    <input type="hidden" name="id_don" value="<?php echo $donation['id_don']; ?>">

                    <div class="mb-4">
                        <!-- Accept option -->
                        <label class="d-flex align-items-center gap-3 p-3 rounded-xl border mb-2 cursor-pointer decision-option"
                               for="accepter" style="cursor:pointer;transition:all .2s;">
                            <input class="form-check-input mt-0 flex-shrink-0" type="radio"
                                   name="decision" id="accepter" value="accepter" checked>
                            <div class="cause-icon flex-shrink-0" style="background:rgba(16,185,129,.1);width:44px;height:44px;font-size:1.2rem;">
                                <i class="bi bi-check-circle-fill" style="color:#10b981;"></i>
                            </div>
                            <div>
                                <div class="fw-700 text-success">Accepter ce don</div>
                                <div class="text-muted small">Le don sera validé et comptabilisé.</div>
                            </div>
                        </label>

                        <!-- Reject option -->
                        <label class="d-flex align-items-center gap-3 p-3 rounded-xl border decision-option"
                               for="rejeter" style="cursor:pointer;transition:all .2s;">
                            <input class="form-check-input mt-0 flex-shrink-0" type="radio"
                                   name="decision" id="rejeter" value="rejeter">
                            <div class="cause-icon flex-shrink-0" style="background:rgba(233,69,96,.1);width:44px;height:44px;font-size:1.2rem;">
                                <i class="bi bi-x-circle-fill" style="color:#e94560;"></i>
                            </div>
                            <div>
                                <div class="fw-700 text-danger">Rejeter ce don</div>
                                <div class="text-muted small">Le don sera refusé. Une raison est requise.</div>
                            </div>
                        </label>
                    </div>

                    <!-- Rejection reason -->
                    <div class="mb-4" id="rejectionBox" style="display:none;">
                        <label for="raison_rejet" class="form-label fw-600">
                            Raison du rejet <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="raison_rejet" name="raison_rejet"
                                  rows="3" placeholder="Expliquez pourquoi ce don est rejeté..."></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                            <i class="bi bi-save me-2"></i>Confirmer la décision
                        </button>
                        <a href="index.php?action=agent_dashboard" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Retour sans décision
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const radios    = document.querySelectorAll('input[name="decision"]');
const rejectBox = document.getElementById('rejectionBox');
const textarea  = document.getElementById('raison_rejet');
const submitBtn = document.getElementById('submitBtn');
const labels    = document.querySelectorAll('.decision-option');

function updateDecision() {
    const val = document.querySelector('input[name="decision"]:checked').value;

    // Highlight selected label
    labels.forEach(l => {
        l.style.borderColor = '';
        l.style.background  = '';
    });
    const selected = document.querySelector('input[name="decision"]:checked').closest('.decision-option');
    if (val === 'accepter') {
        selected.style.borderColor = '#10b981';
        selected.style.background  = 'rgba(16,185,129,.05)';
        submitBtn.className = 'btn btn-success btn-lg';
        submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Confirmer l\'acceptation';
    } else {
        selected.style.borderColor = '#e94560';
        selected.style.background  = 'rgba(233,69,96,.05)';
        submitBtn.className = 'btn btn-danger btn-lg';
        submitBtn.innerHTML = '<i class="bi bi-x-circle me-2"></i>Confirmer le rejet';
    }

    rejectBox.style.display = val === 'rejeter' ? 'block' : 'none';
    textarea.required       = val === 'rejeter';
}

radios.forEach(r => r.addEventListener('change', updateDecision));
updateDecision(); // init
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
