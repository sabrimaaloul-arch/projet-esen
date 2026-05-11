<?php
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/cause-images.php';
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2><i class="bi bi-hearts text-danger me-2"></i>Nos Causes</h2>
            <p class="text-muted mb-0 small">Découvrez toutes les causes que vous pouvez soutenir.</p>
        </div>
        <?php if(isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'donateur'): ?>
        <a href="index.php?action=make_donation" class="btn btn-success">
            <i class="bi bi-heart me-1"></i>Faire un don
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Live search bar (no page reload) -->
<div class="card mb-4">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-9">
                <label class="form-label fw-600 small mb-1">Rechercher par mot-clé</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="liveSearch"
                           placeholder="Ex: enfants, eau, éducation..."
                           autocomplete="off">
                    <button class="btn btn-outline-secondary" type="button" id="clearSearch"
                            style="display:none;" title="Effacer">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label fw-600 small mb-1 d-none d-md-block">&nbsp;</label>
                <div id="searchCount" class="text-muted small pt-1">
                    <?php echo count($causes); ?> cause(s)
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Causes grid -->
<?php if(empty($causes)): ?>
    <div class="text-center py-5">
        <i class="bi bi-inbox fs-1 text-muted mb-3 d-block"></i>
        <h5 class="fw-600">Aucune cause disponible</h5>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4" id="causesGrid">
        <?php foreach($causes as $cause):
            $img = getCauseImage($cause['code_cause'], $cause['nom_cause'], $cause['image_url'] ?? null);
        ?>
        <div class="col cause-item"
             data-name="<?php echo htmlspecialchars(strtolower($cause['nom_cause'])); ?>"
             data-desc="<?php echo htmlspecialchars(strtolower($cause['description'])); ?>"
             data-code="<?php echo htmlspecialchars(strtolower($cause['code_cause'])); ?>">
            <div class="card cause-card h-100" style="overflow:hidden;">

                <!-- Cover image -->
                <div class="position-relative" style="height:180px;overflow:hidden;">
                    <img src="<?php echo $img['thumb']; ?>"
                         alt="<?php echo htmlspecialchars($img['alt']); ?>"
                         class="w-100 h-100"
                         style="object-fit:cover;transition:transform .4s;"
                         loading="lazy"
                         onerror="causeImgFallback(this,'<?php echo $img['color']; ?>')">
                    <div class="position-absolute bottom-0 start-0 w-100"
                         style="height:80px;background:linear-gradient(to top,rgba(0,0,0,.55),transparent);"></div>
                    <div class="position-absolute top-0 end-0 m-2">
                        <span class="badge px-2 py-2 rounded-circle"
                              style="background:<?php echo $img['color']; ?>;font-size:1rem;">
                            <i class="bi <?php echo $img['icon']; ?> text-white"></i>
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">
                    <h5 class="fw-700 mb-2" style="color:var(--text);"><?php echo htmlspecialchars($cause['nom_cause']); ?></h5>
                    <p class="text-muted small mb-0" style="line-height:1.6;">
                        <?php echo htmlspecialchars($cause['description']); ?>
                    </p>
                </div>

                <div class="card-footer bg-transparent px-4 pb-4 pt-0" style="border-top:none;">
                    <?php
                        // Goal progress (requires getDonationStats data — use objectif from cause)
                        $obj = !empty($cause['objectif']) ? (float)$cause['objectif'] : null;
                        $collected = !empty($cause['total_montant']) ? (float)$cause['total_montant'] : 0;
                    ?>
                    <?php if($obj): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">
                                <i class="bi bi-cash-stack me-1"></i>
                                <?php echo number_format($collected, 0, ',', ' '); ?> TND collectés
                            </span>
                            <span class="fw-700" style="color:<?php echo $img['color']; ?>;">
                                <?php echo min(100, round(($collected / $obj) * 100)); ?>%
                            </span>
                        </div>
                        <div class="progress mb-1">
                            <div class="progress-bar" role="progressbar"
                                 style="width:<?php echo min(100, round(($collected / $obj) * 100)); ?>%;background:<?php echo $img['color']; ?>;"
                                 aria-valuenow="<?php echo $collected; ?>"
                                 aria-valuemin="0" aria-valuemax="<?php echo $obj; ?>">
                            </div>
                        </div>
                        <div class="text-muted small">
                            Objectif : <strong><?php echo number_format($obj, 0, ',', ' '); ?> TND</strong>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="d-flex gap-2">
                        <?php if(isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'donateur'): ?>
                            <a href="index.php?action=make_donation&cause=<?php echo urlencode($cause['code_cause']); ?>"
                               class="btn flex-grow-1 text-white fw-600"
                               style="background:<?php echo $img['color']; ?>;border-color:<?php echo $img['color']; ?>;">
                                <i class="bi bi-heart me-1"></i>Faire un don
                            </a>
                        <?php elseif(!isset($_SESSION['user_id'])): ?>
                            <a href="index.php?action=login" class="btn btn-outline-primary flex-grow-1">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Connectez-vous pour donner
                            </a>
                        <?php else: ?>
                            <span class="text-muted small d-flex align-items-center flex-grow-1">
                                <i class="bi bi-info-circle me-1"></i>Réservé aux donateurs
                            </span>
                        <?php endif; ?>

                        <!-- Copy link button -->
                        <button class="btn btn-outline-secondary btn-sm px-2"
                                onclick="copyDonationLink('<?php echo addslashes($cause['code_cause']); ?>')"
                                title="Copier le lien de cette cause">
                            <i class="bi bi-share"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- No results message (hidden by default) -->
    <div id="noResults" class="text-center py-5" style="display:none;">
        <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
        <h5 class="fw-600">Aucune cause trouvée</h5>
        <p class="text-muted small">Essayez un autre mot-clé.</p>
    </div>

    <style>
        .cause-card:hover img { transform: scale(1.06); }
        .cause-item { transition: opacity .2s; }
        .cause-item.hidden { display: none !important; }
    </style>

    <script>
    /* ── Live search ── */
    const searchInput  = document.getElementById('liveSearch');
    const clearBtn     = document.getElementById('clearSearch');
    const countEl      = document.getElementById('searchCount');
    const noResults    = document.getElementById('noResults');
    const items        = document.querySelectorAll('.cause-item');
    const total        = items.length;

    searchInput.addEventListener('input', function() {
        const q = this.value.trim().toLowerCase();
        clearBtn.style.display = q ? 'block' : 'none';
        let visible = 0;

        items.forEach(function(item) {
            const match = !q
                || item.dataset.name.includes(q)
                || item.dataset.desc.includes(q)
                || item.dataset.code.includes(q);
            item.classList.toggle('hidden', !match);
            if (match) visible++;
        });

        countEl.textContent = q
            ? visible + ' résultat(s) pour "' + q + '"'
            : total + ' cause(s)';
        noResults.style.display = (visible === 0) ? 'block' : 'none';
    });

    clearBtn.addEventListener('click', function() {
        searchInput.value = '';
        searchInput.dispatchEvent(new Event('input'));
        searchInput.focus();
    });
    </script>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
