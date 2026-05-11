<?php
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/cause-images.php';

// ── Hero slideshow images — add your files to assets/ named image1.jpg, image2.jpg, etc.
$heroImages = [];
$i = 1;
while (file_exists(__DIR__ . '/../../assets/image' . $i . '.jpg')
    || file_exists(__DIR__ . '/../../assets/image' . $i . '.png')
    || file_exists(__DIR__ . '/../../assets/image' . $i . '.webp')) {
    foreach (['jpg', 'png', 'webp'] as $ext) {
        if (file_exists(__DIR__ . '/../../assets/image' . $i . '.' . $ext)) {
            $heroImages[] = [
                'url'   => 'assets/image' . $i . '.' . $ext,
                'label' => 'Image ' . $i,
            ];
            break;
        }
    }
    $i++;
}
// Fallback: if no local images found, use cause images from DB
if (empty($heroImages)) {
    foreach ($causes as $cause) {
        $img = getCauseImage($cause['code_cause'], $cause['nom_cause'], $cause['image_url'] ?? null);
        $heroImages[] = ['url' => $img['url'], 'label' => $cause['nom_cause']];
    }
}
shuffle($heroImages);
?>

<!-- ══════════════════════════════════════════
     HERO SECTION — cause image slideshow
══════════════════════════════════════════ -->
<div class="rounded-xl text-white text-center mb-5 overflow-hidden position-relative hero-banner"
     style="min-height:280px;padding:4rem 1.5rem;">

    <!-- Slideshow background layers (one per cause image) -->
    <div class="hero-slides" aria-hidden="true">
        <?php foreach ($heroImages as $i => $hi): ?>
        <div class="hero-slide <?php echo $i === 0 ? 'active' : ''; ?>"
             style="background-image:url('<?php echo htmlspecialchars($hi['url']); ?>');"
             data-label="<?php echo htmlspecialchars($hi['label']); ?>"></div>
        <?php endforeach; ?>
    </div>

    <!-- Dark overlay so text stays readable over any photo -->
    <div class="hero-overlay" aria-hidden="true"></div>

    <!-- Content -->
    <div class="position-relative" style="z-index:2;">
        <span class="badge mb-3 px-3 py-2"
              style="background:rgba(233,69,96,.25);color:#fca5a5;font-size:.85rem;border-radius:99px;backdrop-filter:blur(4px);">
            <i class="bi bi-shield-check me-1"></i>Plateforme de dons vérifiés
        </span>
        <h1 class="display-5 fw-800 mb-3">
            <span style="color:#3b82f6;">Bienvenue sur</span> <span style="color:#f87171;">Amanah TN</span>
        </h1>
        <p class="fs-5 mb-4 mx-auto" style="max-width:560px;color:rgba(255,255,255,.82);">
            Soutenez des causes qui vous tiennent à cœur. Chaque don est vérifié et fait une vraie différence.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="index.php?action=causes" class="btn btn-danger btn-lg px-4">
                <i class="bi bi-hearts me-2"></i>Voir les causes
            </a>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="index.php?action=register" class="btn btn-outline-light btn-lg px-4">
                    <i class="bi bi-person-plus me-2"></i>S'inscrire gratuitement
                </a>
            <?php elseif ($_SESSION['user_role'] === 'donateur'): ?>
                <a href="index.php?action=make_donation" class="btn btn-success btn-lg px-4">
                    <i class="bi bi-plus-circle me-2"></i>Faire un don
                </a>
            <?php endif; ?>
        </div>

        <!-- Slide indicator dots -->
        <?php if (count($heroImages) > 1): ?>
        <div class="hero-dots mt-4" role="tablist" aria-label="Diapositives">
            <?php foreach ($heroImages as $i => $hi): ?>
            <button class="hero-dot <?php echo $i === 0 ? 'active' : ''; ?>"
                    role="tab"
                    aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                    aria-label="<?php echo htmlspecialchars($hi['label']); ?>"
                    data-index="<?php echo $i; ?>"></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* ── Hero banner ── */
.hero-banner { isolation: isolate; }

/* Slide layers */
.hero-slides {
    position: absolute;
    inset: 0;
    z-index: 0;
}
.hero-slide {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    opacity: 0;
    transition: opacity 1.2s ease-in-out;
    will-change: opacity;
}
.hero-slide.active { opacity: 1; }

/* Dark overlay */
.hero-overlay {
    position: absolute;
    inset: 0;
    z-index: 1;
    background: linear-gradient(
        135deg,
        rgba(10,20,50,.72) 0%,
        rgba(15,30,60,.65) 50%,
        rgba(10,20,40,.72) 100%
    );
}

/* Dots */
.hero-dots {
    display: flex;
    gap: 8px;
    justify-content: center;
    align-items: center;
}
.hero-dot {
    width: 8px;
    height: 8px;
    border-radius: 99px;
    border: none;
    background: rgba(255,255,255,.4);
    padding: 0;
    cursor: pointer;
    transition: background .3s, width .3s;
}
.hero-dot.active {
    background: #fff;
    width: 24px;
}
.hero-dot:hover { background: rgba(255,255,255,.7); }
</style>

<script>
(function() {
    var slides = document.querySelectorAll('.hero-slide');
    var dots   = document.querySelectorAll('.hero-dot');
    if (!slides.length) return;

    var current  = 0;
    var total    = slides.length;
    var interval = null;

    function goTo(index) {
        slides[current].classList.remove('active');
        if (dots[current]) { dots[current].classList.remove('active'); dots[current].setAttribute('aria-selected','false'); }
        current = (index + total) % total;
        slides[current].classList.add('active');
        if (dots[current]) { dots[current].classList.add('active'); dots[current].setAttribute('aria-selected','true'); }
    }

    function startAuto() {
        clearInterval(interval);
        interval = setInterval(function() { goTo(current + 1); }, 4000);
    }

    // Dot click — go to slide and reset the 4s timer from scratch
    dots.forEach(function(dot) {
        dot.addEventListener('click', function() {
            goTo(parseInt(this.getAttribute('data-index')));
            startAuto();
        });
    });

    // Pause on hover
    var banner = document.querySelector('.hero-banner');
    if (banner) {
        banner.addEventListener('mouseenter', function() { clearInterval(interval); });
        banner.addEventListener('mouseleave', startAuto);
    }

    startAuto();
})();
</script>
<?php // slideshow interval: 4000ms ?>

<!-- Stats Summary Row -->
<?php
    $total_causes    = count($causes);
    $total_collected = array_sum(array_column($stats, 'total_montant'));
    $total_dons      = array_sum(array_column($stats, 'nb_dons'));
?>
<div class="row g-3 mb-5">
    <div class="col-6 col-md-4">
        <div class="card stat-card h-100 text-center p-3" style="border-left-color:#e94560;">
            <div class="card-body p-2">
                <div class="cause-icon mx-auto" style="background:rgba(233,69,96,.1);">
                    <i class="bi bi-hearts" style="color:#e94560;"></i>
                </div>
                <h3 class="fw-800 mb-0" style="color:var(--text);"><?php echo $total_causes; ?></h3>
                <p class="text-muted mb-0 small">Causes actives</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card stat-card h-100 text-center p-3" style="border-left-color:#10b981;">
            <div class="card-body p-2">
                <div class="cause-icon mx-auto" style="background:rgba(16,185,129,.1);">
                    <i class="bi bi-cash-stack" style="color:#10b981;"></i>
                </div>
                <h3 class="fw-800 mb-0" style="font-size:1.2rem;color:var(--text);"><?php echo number_format($total_collected, 0, ',', ' '); ?> TND</h3>
                <p class="text-muted mb-0 small">Collectés</p>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card stat-card h-100 text-center p-3" style="border-left-color:#3b82f6;">
            <div class="card-body p-2">
                <div class="cause-icon mx-auto" style="background:rgba(59,130,246,.1);">
                    <i class="bi bi-people" style="color:#3b82f6;"></i>
                </div>
                <h3 class="fw-800 mb-0" style="color:var(--text);"><?php echo $total_dons; ?></h3>
                <p class="text-muted mb-0 small">Dons acceptés</p>
            </div>
        </div>
    </div>
</div>

<!-- Causes Section -->
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-700 mb-0"><i class="bi bi-heart-fill text-danger me-2"></i>Nos causes</h3>
            <p class="text-muted mb-0 small">Choisissez la cause qui vous touche le plus</p>
        </div>
        <a href="index.php?action=causes" class="btn btn-outline-primary btn-sm">
            Voir toutes <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <?php if (empty($causes)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>Aucune cause disponible pour le moment.
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
            <?php foreach ($causes as $cause):
                $img = getCauseImage($cause['code_cause'], $cause['nom_cause'], $cause['image_url'] ?? null);
            ?>
            <div class="col">
                <div class="card cause-card h-100" style="overflow:hidden;">
                    <!-- Cover image -->
                    <div class="position-relative" style="height:160px;overflow:hidden;">
                        <img src="<?php echo $img['thumb']; ?>"
                             alt="<?php echo htmlspecialchars($img['alt']); ?>"
                             class="w-100 h-100"
                             style="object-fit:cover;transition:transform .4s;"
                             loading="lazy"
                             onerror="causeImgFallback(this,'<?php echo $img['color']; ?>')">
                        <div class="position-absolute bottom-0 start-0 w-100"
                             style="height:70px;background:linear-gradient(to top,rgba(0,0,0,.5),transparent);"></div>
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge px-2 py-2 rounded-circle"
                                  style="background:<?php echo $img['color']; ?>;font-size:.95rem;">
                                <i class="bi <?php echo $img['icon']; ?> text-white"></i>
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <h6 class="fw-700 mb-1" style="color:var(--text);"><?php echo htmlspecialchars($cause['nom_cause']); ?></h6>
                        <p class="text-muted small mb-0" style="line-height:1.5;">
                            <?php echo htmlspecialchars(mb_substr($cause['description'], 0, 80)) . (mb_strlen($cause['description']) > 80 ? '…' : ''); ?>
                        </p>
                    </div>
                    <div class="card-footer bg-transparent px-3 pb-3 pt-0" style="border-top:none;">
                        <?php
                            $obj       = !empty($cause['objectif']) ? (float)$cause['objectif'] : null;
                            $collected = 0;
                            foreach ($stats as $s) {
                                if ($s['code_cause'] === $cause['code_cause']) {
                                    $collected = (float)$s['total_montant'];
                                    break;
                                }
                            }
                        ?>
                        <?php if($obj): ?>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between" style="font-size:.75rem;">
                                <span class="text-muted"><?php echo number_format($collected, 0, ',', ' '); ?> TND</span>
                                <span class="fw-700" style="color:<?php echo $img['color']; ?>;">
                                    <?php echo min(100, round(($collected / $obj) * 100)); ?>%
                                </span>
                            </div>
                            <div class="progress" style="height:5px;">
                                <div class="progress-bar" style="width:<?php echo min(100, round(($collected / $obj) * 100)); ?>%;background:<?php echo $img['color']; ?>;"></div>
                            </div>
                            <div class="text-muted" style="font-size:.72rem;">
                                Objectif : <?php echo number_format($obj, 0, ',', ' '); ?> TND
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'donateur'): ?>
                            <a href="index.php?action=make_donation&cause=<?php echo htmlspecialchars($cause['code_cause']); ?>"
                               class="btn btn-sm w-100 text-white fw-600"
                               style="background:<?php echo $img['color']; ?>;border-color:<?php echo $img['color']; ?>;">
                                <i class="bi bi-heart me-1"></i>Faire un don
                            </a>
                        <?php else: ?>
                            <a href="index.php?action=login" class="btn btn-sm btn-outline-primary w-100">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Connectez-vous pour donner
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <style>.cause-card:hover img { transform: scale(1.06); }</style>
    <?php endif; ?>
</div>

<!-- How it works -->
<div class="card mb-5 how-it-works-card" style="background:linear-gradient(135deg,#f8fafc,#f1f5f9);">
    <div class="card-body p-4 p-md-5">
        <h3 class="fw-700 text-center mb-4" style="color:#1e293b !important;"><i class="bi bi-info-circle me-2 text-primary"></i>Comment ça marche ?</h3>
        <div class="row g-4 text-center">
            <div class="col-12 col-md-4">
                <div class="cause-icon mx-auto mb-3" style="background:rgba(15,52,96,.1);width:60px;height:60px;font-size:1.6rem;">
                    <i class="bi bi-person-plus" style="color:#1E2E2D;"></i>
                </div>
                <h6 class="fw-700" style="color:#1e293b !important;">1. Créez un compte</h6>
                <p class="small mb-0" style="color:#64748b !important;">Inscrivez-vous gratuitement en quelques secondes.</p>
            </div>
            <div class="col-12 col-md-4">
                <div class="cause-icon mx-auto mb-3" style="background:rgba(233,69,96,.1);width:60px;height:60px;font-size:1.6rem;">
                    <i class="bi bi-heart-fill" style="color:#e94560;"></i>
                </div>
                <h6 class="fw-700" style="color:#1e293b !important;">2. Choisissez une cause</h6>
                <p class="small mb-0" style="color:#64748b !important;">Parcourez nos causes et sélectionnez celle qui vous touche.</p>
            </div>
            <div class="col-12 col-md-4">
                <div class="cause-icon mx-auto mb-3" style="background:rgba(16,185,129,.1);width:60px;height:60px;font-size:1.6rem;">
                    <i class="bi bi-shield-check" style="color:#10b981;"></i>
                </div>
                <h6 class="fw-700" style="color:#1e293b !important;">3. Don vérifié</h6>
                <p class="small mb-0" style="color:#64748b !important;">Votre don est examiné par nos agents avant validation.</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Donations Section -->
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-700 mb-0"><i class="bi bi-clock-history text-success me-2"></i>Dons récents</h3>
            <p class="text-muted mb-0 small">Les derniers dons acceptés sur la plateforme</p>
        </div>
        <a href="index.php?action=stats" class="btn btn-outline-success btn-sm">
            Voir les stats <i class="bi bi-bar-chart ms-1"></i>
        </a>
    </div>

    <?php if (empty($donations)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>Aucun don accepté pour le moment.
        </div>
    <?php else: ?>
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th><i class="bi bi-person me-1"></i>Donateur</th>
                                <th><i class="bi bi-cash me-1"></i>Montant</th>
                                <th class="d-none d-md-table-cell"><i class="bi bi-hearts me-1"></i>Cause</th>
                                <th class="d-none d-sm-table-cell"><i class="bi bi-calendar me-1"></i>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($donations as $don): ?>
                            <tr>
                                <td>
                                    <?php if(!empty($don['anonyme'])): ?>
                                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle me-2"
                                              style="width:28px;height:28px;background:#f1f5f9;font-size:.75rem;font-weight:700;color:#64748b;">
                                            <i class="bi bi-incognito"></i>
                                        </span>
                                        <span class="text-muted fst-italic">Anonyme</span>
                                    <?php else: ?>
                                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle me-2"
                                              style="width:28px;height:28px;background:#f1f5f9;font-size:.75rem;font-weight:700;color:#1E2E2D;">
                                            <?php echo strtoupper(substr($don['donateur_nom'], 0, 1)); ?>
                                        </span>
                                        <?php echo htmlspecialchars($don['donateur_nom']); ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="fw-700" style="color:#10b981;">
                                        <?php echo number_format($don['montant'], 3); ?> TND
                                    </span>
                                </td>
                                <td class="d-none d-md-table-cell text-muted">
                                    <?php echo htmlspecialchars($don['nom_cause']); ?>
                                </td>
                                <td class="d-none d-sm-table-cell text-muted small">
                                    <?php echo date('d/m/Y', strtotime($don['date_don'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Call to action for guests -->
<?php if (!isset($_SESSION['user_id'])): ?>
<div class="rounded-xl text-white text-center p-5 mb-4"
     style="background: linear-gradient(135deg, #1E2E2D 0%, #e94560 100%);">
    <h4 class="fw-800 mb-2">Prêt à faire la différence ?</h4>
    <p class="mb-4" style="color:rgba(255,255,255,.8);">
        Créez un compte gratuit et commencez à soutenir les causes qui vous importent.
    </p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="index.php?action=register" class="btn btn-light btn-lg px-4 fw-700" style="color:#1E2E2D;">
            <i class="bi bi-person-plus me-2"></i>Créer un compte
        </a>
        <a href="index.php?action=login" class="btn btn-outline-light btn-lg px-4">
            <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
        </a>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
