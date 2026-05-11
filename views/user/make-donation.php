<?php
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/cause-images.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                 style="width:64px;height:64px;background:linear-gradient(135deg,#10b981,#1E2E2D);">
                <i class="bi bi-heart-fill text-white fs-4"></i>
            </div>
            <h2 class="fw-800 mb-1">Faire un don</h2>
            <p class="text-muted small">Votre générosité fait la différence</p>
        </div>

        <div class="card shadow-card-lg">
            <div class="card-body p-4 p-md-5">

                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                        <span>Une erreur est survenue. Vérifiez les champs et réessayez.</span>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php?action=make_donation">
                    <!-- Choose cause -->
                    <div class="mb-4">
                        <label for="code_cause" class="form-label fw-600">
                            <i class="bi bi-hearts me-1 text-danger"></i>Choisir une cause
                        </label>
                        <select class="form-select" id="code_cause" name="code_cause" required>
                            <option value="">— Sélectionnez une cause —</option>
                            <?php foreach($causes as $cause): ?>
                            <option value="<?php echo $cause['code_cause']; ?>"
                                    data-desc="<?php echo htmlspecialchars($cause['description']); ?>"
                                <?php echo (isset($_GET['cause']) && $_GET['cause'] == $cause['code_cause']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cause['nom_cause']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Cause description preview -->
                    <div id="causeDescription" class="mb-4" style="display:none;">
                        <div class="card" style="overflow:hidden;">
                            <div class="position-relative" style="height:120px;overflow:hidden;">
                                <img id="causeImg" src="" alt="" class="w-100 h-100"
                                     style="object-fit:cover;" loading="lazy">
                                <div class="position-absolute bottom-0 start-0 w-100"
                                     style="height:60px;background:linear-gradient(to top,rgba(0,0,0,.6),transparent);"></div>
                                <div class="position-absolute bottom-0 start-0 p-2 text-white fw-700 small" id="causeImgTitle"></div>
                            </div>
                            <div class="card-body p-3 d-flex align-items-start gap-2" style="background:#f8fafc;">
                                <i class="bi bi-info-circle-fill text-info flex-shrink-0 mt-1"></i>
                                <span class="small text-muted" id="causeDescText"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Amount -->
                    <div class="mb-3">
                        <label for="montant" class="form-label fw-600">
                            <i class="bi bi-cash me-1 text-success"></i>Montant du don
                        </label>
                        <div class="input-group">
                            <span class="input-group-text fw-600">TND</span>
                            <input type="number" class="form-control form-control-lg" id="montant"
                                   name="montant" min="1" step="0.001"
                                   placeholder="0.000" required>
                        </div>
                    </div>

                    <!-- Quick amount buttons -->
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-600">Montants suggérés :</label>
                        <div class="d-flex gap-2 flex-wrap">
                            <?php foreach([5, 10, 25, 50, 100, 200] as $amount): ?>
                            <button type="button"
                                    class="btn btn-outline-success btn-sm quick-amount"
                                    data-amount="<?php echo $amount; ?>">
                                <?php echo $amount; ?> TND
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Summary preview -->
                    <div id="donationSummary" class="card mb-4" style="display:none;background:var(--bg);">
                        <div class="card-body p-3">
                            <div class="fw-600 small text-muted mb-2"><i class="bi bi-receipt me-1"></i>Récapitulatif</div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Cause</span>
                                <span class="fw-600 small" id="summCause">—</span>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <span class="text-muted small">Montant</span>
                                <span class="fw-700 text-success" id="summAmount">—</span>
                            </div>
                            <div class="d-flex justify-content-between mt-1" id="summAnonRow" style="display:none!important;">
                                <span class="text-muted small">Visibilité</span>
                                <span class="badge bg-secondary small" id="summAnon">Public</span>
                            </div>
                        </div>
                    </div>

                    <!-- Anonymous donation toggle -->
                    <div class="card mb-4 p-3" style="background:var(--bg);border:1px solid var(--border);">
                        <div class="form-check form-switch d-flex align-items-start gap-3 m-0">
                            <input class="form-check-input mt-1 flex-shrink-0" type="checkbox"
                                   role="switch" id="anonyme" name="anonyme" value="1"
                                   onchange="updateAnonSummary(this)">
                            <label class="form-check-label" for="anonyme">
                                <span class="fw-600 d-block">Don anonyme</span>
                                <span class="text-muted small">
                                    Votre nom n'apparaîtra pas sur la page publique des dons récents.
                                    Votre identité reste visible pour les agents et l'administration.
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-heart-fill me-2"></i>Confirmer le don
                        </button>
                        <a href="index.php?action=user_dashboard" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Build cause data map from PHP
const causeData = {
    <?php foreach($causes as $cause):
        $img = getCauseImage($cause['code_cause'], $cause['nom_cause'], $cause['image_url'] ?? null);
    ?>
    "<?php echo addslashes($cause['code_cause']); ?>": {
        desc:  "<?php echo addslashes($cause['description']); ?>",
        name:  "<?php echo addslashes($cause['nom_cause']); ?>",
        img:   "<?php echo addslashes($img['thumb']); ?>",
        color: "<?php echo $img['color']; ?>"
    },
    <?php endforeach; ?>
};

const causeSelect   = document.getElementById('code_cause');
const montantInput  = document.getElementById('montant');
const descBox       = document.getElementById('causeDescription');
const descText      = document.getElementById('causeDescText');
const causeImg      = document.getElementById('causeImg');
const causeImgTitle = document.getElementById('causeImgTitle');
const summary       = document.getElementById('donationSummary');
const summCause     = document.getElementById('summCause');
const summAmount    = document.getElementById('summAmount');
const summAnonRow   = document.getElementById('summAnonRow');
const summAnon      = document.getElementById('summAnon');

function updateUI() {
    const code = causeSelect.value;
    const data = causeData[code];
    const amt  = parseFloat(montantInput.value);

    if (data && code) {
        descText.textContent      = data.desc;
        causeImg.src              = data.img;
        causeImg.alt              = data.name;
        causeImgTitle.textContent = data.name;
        descBox.style.display     = 'block';
    } else {
        descBox.style.display = 'none';
    }

    if (code && amt > 0) {
        summCause.textContent  = data ? data.name : code;
        summAmount.textContent = amt.toFixed(3) + ' TND';
        summary.style.display  = 'block';
        summAnonRow.style.display = 'flex';
    } else {
        summary.style.display = 'none';
    }
}

function updateAnonSummary(checkbox) {
    if (checkbox.checked) {
        summAnon.textContent = 'Anonyme';
        summAnon.className   = 'badge bg-secondary small';
    } else {
        summAnon.textContent = 'Public';
        summAnon.className   = 'badge bg-success small';
    }
}

causeSelect.addEventListener('change', updateUI);
montantInput.addEventListener('input', updateUI);

document.querySelectorAll('.quick-amount').forEach(function(btn) {
    btn.addEventListener('click', function() {
        montantInput.value = this.getAttribute('data-amount');
        document.querySelectorAll('.quick-amount').forEach(b => {
            b.classList.remove('btn-success', 'text-white');
            b.classList.add('btn-outline-success');
        });
        this.classList.add('btn-success', 'text-white');
        this.classList.remove('btn-outline-success');
        updateUI();
    });
});

window.addEventListener('load', updateUI);
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
