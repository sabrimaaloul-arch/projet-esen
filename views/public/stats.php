<?php
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/cause-images.php';
?>

<div class="page-header">
    <h2><i class="bi bi-bar-chart-fill text-primary me-2"></i>Statistiques des dons</h2>
    <p class="text-muted mb-0 small">Vue d'ensemble publique des dons par cause.</p>
</div>

<!-- Summary totals -->
<?php
    $grand_total  = array_sum(array_column($stats, 'total_montant'));
    $grand_dons   = array_sum(array_column($stats, 'nb_dons'));
    $max_montant  = max(array_column($stats, 'total_montant') ?: [1]);
?>
<div class="row g-3 mb-5">
    <div class="col-6 col-md-4">
        <div class="card stat-card text-center p-3" style="border-left-color:#3b82f6;">
            <div class="card-body p-2">
                <div class="cause-icon mx-auto" style="background:rgba(59,130,246,.1);">
                    <i class="bi bi-hearts" style="color:#3b82f6;"></i>
                </div>
                <h3 class="fw-800 mb-0" style="color:var(--text);"><?php echo count($stats); ?></h3>
                <p class="text-muted mb-0 small">Causes</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card stat-card text-center p-3" style="border-left-color:#10b981;">
            <div class="card-body p-2">
                <div class="cause-icon mx-auto" style="background:rgba(16,185,129,.1);">
                    <i class="bi bi-cash-stack" style="color:#10b981;"></i>
                </div>
                <h3 class="fw-800 mb-0" style="font-size:1.1rem;color:var(--text);"><?php echo number_format($grand_total, 0, ',', ' '); ?> TND</h3>
                <p class="text-muted mb-0 small">Total collecté</p>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card stat-card text-center p-3" style="border-left-color:#f59e0b;">
            <div class="card-body p-2">
                <div class="cause-icon mx-auto" style="background:rgba(245,158,11,.1);">
                    <i class="bi bi-people" style="color:#f59e0b;"></i>
                </div>
                <h3 class="fw-800 mb-0" style="color:var(--text);"><?php echo $grand_dons; ?></h3>
                <p class="text-muted mb-0 small">Dons acceptés</p>
            </div>
        </div>
    </div>
</div>

<!-- Per-cause cards with progress bars -->
<div class="row g-4 mb-5">
    <?php foreach($stats as $i => $stat):
        $img = getCauseImage($stat['code_cause'] ?? '', $stat['nom_cause'], $stat['image_url'] ?? null);
    ?>
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card cause-card h-100" style="overflow:hidden;">
            <!-- Image header -->
            <div class="position-relative" style="height:130px;overflow:hidden;">
                <img src="<?php echo $img['thumb']; ?>"
                     alt="<?php echo htmlspecialchars($img['alt']); ?>"
                     class="w-100 h-100"
                     style="object-fit:cover;transition:transform .4s;"
                     loading="lazy"
                     onerror="causeImgFallback(this,'<?php echo $img['color']; ?>')">
                <div class="position-absolute bottom-0 start-0 w-100"
                     style="height:60px;background:linear-gradient(to top,rgba(0,0,0,.6),transparent);"></div>
                <div class="position-absolute bottom-0 start-0 p-2 text-white fw-700 small">
                    <?php echo htmlspecialchars($stat['nom_cause']); ?>
                </div>
                <div class="position-absolute top-0 end-0 m-2">
                    <span class="badge px-2 py-2 rounded-circle"
                          style="background:<?php echo $img['color']; ?>;font-size:.9rem;">
                        <i class="bi <?php echo $img['icon']; ?> text-white"></i>
                    </span>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-800 fs-5" style="color:<?php echo $img['color']; ?>;">
                        <?php echo number_format($stat['total_montant'] ?? 0, 3); ?> TND
                    </span>
                    <span class="text-muted small">
                        <?php echo $grand_total > 0 ? round(($stat['total_montant'] / $grand_total) * 100, 1) : 0; ?>%
                    </span>
                </div>
                <?php
                    $obj = !empty($stat['objectif']) ? (float)$stat['objectif'] : null;
                    $pct = $obj && $obj > 0 ? min(100, round(($stat['total_montant'] / $obj) * 100)) : 0;
                ?>
                <?php if($obj): ?>
                <!-- Goal progress bar -->
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted fw-600">Objectif</span>
                        <span class="fw-700" style="color:<?php echo $img['color']; ?>;"><?php echo $pct; ?>%</span>
                    </div>
                    <div class="progress mb-1">
                        <div class="progress-bar" role="progressbar"
                             style="width:<?php echo $pct; ?>%;background:<?php echo $img['color']; ?>;">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between text-muted small">
                        <span><?php echo number_format($stat['total_montant'], 0, ',', ' '); ?> TND collectés</span>
                        <span><?php echo number_format($obj, 0, ',', ' '); ?> TND</span>
                    </div>
                </div>
                <?php else: ?>
                <!-- Relative progress bar (vs max cause) -->
                <div class="progress mb-2">
                    <div class="progress-bar" role="progressbar"
                         style="width:<?php echo $max_montant > 0 ? round(($stat['total_montant'] / $max_montant) * 100) : 0; ?>%;background:<?php echo $img['color']; ?>;">
                    </div>
                </div>
                <?php endif; ?>
                <span class="text-muted small">
                    <i class="bi bi-people me-1"></i><?php echo $stat['nb_dons']; ?> don(s) accepté(s)
                </span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<style>.cause-card:hover img { transform: scale(1.06); }</style>

<!-- Chart -->
<div class="card">
    <div class="card-header bg-dark text-white d-flex align-items-center gap-2">
        <i class="bi bi-pie-chart"></i>
        <span>Répartition des dons par cause</span>
    </div>
    <div class="card-body p-4">
        <div style="position:relative;max-height:380px;">
            <canvas id="donationChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const labels = <?php echo json_encode(array_column($stats, 'nom_cause')); ?>;
const data   = <?php echo json_encode(array_map('floatval', array_column($stats, 'total_montant'))); ?>;
const colors = ['#e94560','#10b981','#3b82f6','#f59e0b','#8b5cf6','#06b6d4','#f97316','#ec4899'];

const ctx = document.getElementById('donationChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Total des dons (TND)',
            data: data,
            backgroundColor: colors.slice(0, labels.length),
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' ' + parseFloat(ctx.raw).toFixed(3) + ' TND'
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,.05)' },
                ticks: { callback: v => v + ' TND' }
            },
            x: { grid: { display: false } }
        }
    }
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
