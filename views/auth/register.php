<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-7 col-lg-6">

        <!-- Brand header -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                 style="width:64px;height:64px;background:linear-gradient(135deg,#10b981,#1E2E2D);">
                <i class="bi bi-person-plus-fill text-white fs-4"></i>
            </div>
            <h2 class="fw-800 mb-1">Créer un compte</h2>
            <p class="text-muted small">Rejoignez Amanah TN et commencez à donner</p>
        </div>

        <div class="card shadow-card-lg">
            <div class="card-body p-4 p-md-5">

                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                        <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php?action=register" id="registerForm" novalidate>
                    <div class="mb-3">
                        <label for="nom" class="form-label fw-600">Nom complet</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="nom" name="nom"
                                   placeholder="Votre nom complet" required autocomplete="name">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-600">Adresse email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email"
                                   placeholder="votre@email.com" required autocomplete="email">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="mot_de_passe" class="form-label fw-600">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="mot_de_passe"
                                   name="mot_de_passe" placeholder="Min. 6 caractères" required minlength="6"
                                   autocomplete="new-password">
                            <button class="btn btn-outline-secondary" type="button" id="togglePwd1">
                                <i class="bi bi-eye" id="eyeIcon1"></i>
                            </button>
                        </div>
                        <!-- Password strength -->
                        <div class="mt-2">
                            <div class="progress" style="height:5px;">
                                <div class="progress-bar" id="strengthBar" role="progressbar" style="width:0%;"></div>
                            </div>
                            <div id="strengthText" class="text-muted small mt-1"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="confirm_password" class="form-label fw-600">Confirmer le mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="confirm_password"
                                   placeholder="Répétez le mot de passe" required autocomplete="new-password">
                            <button class="btn btn-outline-secondary" type="button" id="togglePwd2">
                                <i class="bi bi-eye" id="eyeIcon2"></i>
                            </button>
                        </div>
                        <div id="passwordError" class="text-danger small mt-1" style="display:none;">
                            <i class="bi bi-x-circle me-1"></i>Les mots de passe ne correspondent pas.
                        </div>
                        <div id="passwordOk" class="text-success small mt-1" style="display:none;">
                            <i class="bi bi-check-circle me-1"></i>Les mots de passe correspondent.
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100 btn-lg">
                        <i class="bi bi-person-check me-2"></i>Créer mon compte
                    </button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted small">Déjà un compte ?</span>
                    <a href="index.php?action=login" class="fw-600 ms-1 small">Se connecter</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle password visibility
function togglePassword(btnId, inputId, iconId) {
    document.getElementById(btnId).addEventListener('click', function() {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        input.type  = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
}
togglePassword('togglePwd1', 'mot_de_passe', 'eyeIcon1');
togglePassword('togglePwd2', 'confirm_password', 'eyeIcon2');

// Password strength meter
document.getElementById('mot_de_passe').addEventListener('input', function() {
    const val = this.value;
    const bar = document.getElementById('strengthBar');
    const txt = document.getElementById('strengthText');
    let score = 0;
    if (val.length >= 6)  score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { pct: 0,   cls: '',        label: '' },
        { pct: 20,  cls: 'bg-danger',  label: '<span class="text-danger">Très faible</span>' },
        { pct: 40,  cls: 'bg-warning', label: '<span class="text-warning">Faible</span>' },
        { pct: 60,  cls: 'bg-info',    label: '<span class="text-info">Moyen</span>' },
        { pct: 80,  cls: 'bg-primary', label: '<span class="text-primary">Fort</span>' },
        { pct: 100, cls: 'bg-success', label: '<span class="text-success">Très fort</span>' },
    ];
    const lvl = levels[score] || levels[0];
    bar.style.width = lvl.pct + '%';
    bar.className   = 'progress-bar ' + lvl.cls;
    txt.innerHTML   = lvl.label;
});

// Password match check
function checkMatch() {
    const pass    = document.getElementById('mot_de_passe').value;
    const confirm = document.getElementById('confirm_password').value;
    const errDiv  = document.getElementById('passwordError');
    const okDiv   = document.getElementById('passwordOk');
    if (!confirm) { errDiv.style.display = 'none'; okDiv.style.display = 'none'; return; }
    if (pass !== confirm) {
        errDiv.style.display = 'block'; okDiv.style.display = 'none';
    } else {
        errDiv.style.display = 'none'; okDiv.style.display = 'block';
    }
}
document.getElementById('confirm_password').addEventListener('input', checkMatch);
document.getElementById('mot_de_passe').addEventListener('input', checkMatch);

// Form submit validation
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const pass    = document.getElementById('mot_de_passe').value;
    const confirm = document.getElementById('confirm_password').value;
    if (pass !== confirm) {
        e.preventDefault();
        document.getElementById('passwordError').style.display = 'block';
        document.getElementById('confirm_password').focus();
    }
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
