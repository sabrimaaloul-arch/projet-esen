</div><!-- end container -->

<footer class="py-5 mt-5">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-md-4">
                <div class="mb-2">
                    <img src="assets/logo.png" alt="Amanah TN"
                         style="height:80px;width:auto;">
                </div>
                <p class="mb-0" style="font-size:.88rem;">
                    Plateforme de dons transparente et sécurisée. Ensemble, faisons la différence.
                </p>
            </div>
            <div class="col-md-4">
                <div class="fw-600 text-white mb-2" style="font-size:.9rem;">Navigation</div>
                <ul class="list-unstyled mb-0" style="font-size:.88rem;">
                    <li class="mb-1"><a href="index.php?action=home" style="color:rgba(255,255,255,.75);text-decoration:none;"><i class="bi bi-house me-1"></i>Accueil</a></li>
                    <li class="mb-1"><a href="index.php?action=causes" style="color:rgba(255,255,255,.75);text-decoration:none;"><i class="bi bi-hearts me-1"></i>Causes</a></li>
                    <li><a href="index.php?action=stats" style="color:rgba(255,255,255,.75);text-decoration:none;"><i class="bi bi-bar-chart me-1"></i>Statistiques</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <div class="fw-600 text-white mb-2" style="font-size:.9rem;">Compte</div>
                <ul class="list-unstyled mb-0" style="font-size:.88rem;">
                    <?php if(!isset($_SESSION['user_id'])): ?>
                    <li class="mb-1"><a href="index.php?action=login" style="color:rgba(255,255,255,.75);text-decoration:none;"><i class="bi bi-box-arrow-in-right me-1"></i>Connexion</a></li>
                    <li><a href="index.php?action=register" style="color:rgba(255,255,255,.75);text-decoration:none;"><i class="bi bi-person-plus me-1"></i>S'inscrire</a></li>
                    <?php else: ?>
                    <li class="mb-1"><a href="index.php?action=logout" style="color:rgba(255,255,255,.75);text-decoration:none;"><i class="bi bi-box-arrow-right me-1"></i>Se déconnecter</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <hr style="border-color:rgba(255,255,255,.12); margin: 1.5rem 0 1rem;">
        <div class="text-center" style="font-size:.82rem;color:rgba(255,255,255,.55);">
            <i class="bi bi-heart-fill text-danger me-1"></i>
            Amanah TN &copy; <?php echo date('Y'); ?> — Tous droits réservés.
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ══════════════════════════════════════════════════════
   1. DARK MODE TOGGLE
══════════════════════════════════════════════════════ */
(function() {
    const html      = document.documentElement;
    const saved     = localStorage.getItem('amanah-theme') || 'light';
    const sunIcon   = 'bi-sun-fill';
    const moonIcon  = 'bi-moon-stars-fill';

    function applyTheme(theme) {
        html.setAttribute('data-theme', theme);
        localStorage.setItem('amanah-theme', theme);
        const isDark = theme === 'dark';
        ['darkIcon', 'darkIconMobile'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.className = 'bi ' + (isDark ? sunIcon : moonIcon);
            }
        });
    }

    applyTheme(saved);

    ['darkModeToggle', 'darkModeToggleMobile'].forEach(id => {
        const btn = document.getElementById(id);
        if (btn) {
            btn.addEventListener('click', function() {
                const current = html.getAttribute('data-theme');
                applyTheme(current === 'dark' ? 'light' : 'dark');
            });
        }
    });
})();

/* ══════════════════════════════════════════════════════
   2. COPY DONATION LINK
══════════════════════════════════════════════════════ */
function copyDonationLink(causeCode) {
    const base = window.location.origin + window.location.pathname;
    const url  = base + '?action=make_donation&cause=' + encodeURIComponent(causeCode);
    navigator.clipboard.writeText(url).then(function() {
        const toastEl = document.getElementById('copyToast');
        if (toastEl) {
            bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2500 }).show();
        }
    }).catch(function() {
        // Fallback for older browsers
        const ta = document.createElement('textarea');
        ta.value = url;
        ta.style.position = 'fixed';
        ta.style.opacity  = '0';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        const toastEl = document.getElementById('copyToast');
        if (toastEl) bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2500 }).show();
    });
}

/* ══════════════════════════════════════════════════════
   3. AUTO-DISMISS ALERTS
══════════════════════════════════════════════════════ */
document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
    setTimeout(function() {
        var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
        if (bsAlert) bsAlert.close();
    }, 5000);
});
</script>
</body>
</html>
