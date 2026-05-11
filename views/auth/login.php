<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-6 col-lg-5">

        <!-- Brand header -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                 style="width:64px;height:64px;background:linear-gradient(135deg,#1E2E2D,#e94560);">
                <i class="bi bi-heart-fill text-white fs-4"></i>
            </div>
            <h2 class="fw-800 mb-1">Connexion</h2>
            <p class="text-muted small">Accédez à votre espace Amanah TN</p>
        </div>

        <div class="card shadow-card-lg">
            <div class="card-body p-4 p-md-5">

                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                        <span>Email ou mot de passe incorrect.</span>
                    </div>
                <?php endif; ?>

                <?php if(isset($_GET['success'])): ?>
                    <div class="alert alert-success d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                        <span>Inscription réussie ! Connectez-vous.</span>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php?action=login">
                    <div class="mb-3">
                        <label for="email" class="form-label fw-600">Adresse email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email"
                                   placeholder="votre@email.com" required autocomplete="email">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="mot_de_passe" class="form-label fw-600">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="mot_de_passe"
                                   name="mot_de_passe" placeholder="••••••••" required autocomplete="current-password">
                            <button class="btn btn-outline-secondary" type="button" id="togglePwd"
                                    title="Afficher/masquer le mot de passe">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                    </button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted small">Pas encore de compte ?</span>
                    <a href="index.php?action=register" class="fw-600 ms-1 small">S'inscrire</a>
                </div>
                <div class="text-center mt-2">
                    <a href="index.php?action=causes" class="text-muted small">
                        <i class="bi bi-eye me-1"></i>Voir les causes sans connexion
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('togglePwd').addEventListener('click', function() {
    const input = document.getElementById('mot_de_passe');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
