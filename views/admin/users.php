<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2><i class="bi bi-people me-2 text-primary"></i>Gestion des utilisateurs</h2>
            <p class="text-muted mb-0 small">Voir et gérer tous les comptes.</p>
        </div>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-person-plus me-1"></i>Créer un compte
        </button>
    </div>
</div>

<?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success d-flex align-items-center gap-2 alert-dismissible fade show">
        <i class="bi bi-check-circle-fill flex-shrink-0"></i>
        <span>Opération effectuée avec succès !</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if(isset($_GET['error'])): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
        <span><?php echo htmlspecialchars($_GET['error']); ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Role summary badges -->
<?php
    $roleCount = ['admin' => 0, 'agent' => 0, 'donateur' => 0];
    foreach($users as $u) { if(isset($roleCount[$u['role']])) $roleCount[$u['role']]++; }
?>
<div class="d-flex gap-2 flex-wrap mb-4">
    <span class="badge bg-danger px-3 py-2"><i class="bi bi-shield-fill me-1"></i><?php echo $roleCount['admin']; ?> Admin(s)</span>
    <span class="badge bg-info px-3 py-2"><i class="bi bi-person-badge me-1"></i><?php echo $roleCount['agent']; ?> Agent(s)</span>
    <span class="badge bg-success px-3 py-2"><i class="bi bi-heart me-1"></i><?php echo $roleCount['donateur']; ?> Donateur(s)</span>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-600"><i class="bi bi-table me-2"></i>Liste des utilisateurs</span>
        <span class="badge bg-secondary"><?php echo count($users); ?> compte(s)</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th class="d-none d-md-table-cell">Email</th>
                        <th>Rôle</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                    <tr>
                        <td class="text-muted small"><?php echo $user['id_user']; ?></td>
                        <td>
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle me-2"
                                  style="width:30px;height:30px;background:#f1f5f9;font-size:.8rem;font-weight:700;color:#0f3460;">
                                <?php echo strtoupper(substr($user['nom'], 0, 1)); ?>
                            </span>
                            <span class="fw-600"><?php echo htmlspecialchars($user['nom']); ?></span>
                            <?php if($user['id_user'] == $_SESSION['user_id']): ?>
                                <span class="badge bg-light text-dark ms-1 small">Vous</span>
                            <?php endif; ?>
                        </td>
                        <td class="d-none d-md-table-cell text-muted small">
                            <?php echo htmlspecialchars($user['email']); ?>
                        </td>
                        <td>
                            <?php
                                $roleColors = ['admin' => 'danger', 'agent' => 'info', 'donateur' => 'success'];
                                $roleLabels = ['admin' => 'Admin', 'agent' => 'Agent', 'donateur' => 'Donateur'];
                                $color = $roleColors[$user['role']] ?? 'secondary';
                                $label = $roleLabels[$user['role']] ?? ucfirst($user['role']);
                            ?>
                            <span class="badge bg-<?php echo $color; ?>"><?php echo $label; ?></span>
                        </td>
                        <td class="text-end">
                            <?php if($user['id_user'] != $_SESSION['user_id']): ?>
                            <a href="index.php?action=delete_user&id=<?php echo $user['id_user']; ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Supprimer l\'utilisateur « <?php echo addslashes($user['nom']); ?> » ?')"
                               title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </a>
                            <?php else: ?>
                            <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#10b981,#0f3460);">
                <h5 class="modal-title text-white" id="addUserModalLabel">
                    <i class="bi bi-person-plus me-2"></i>Créer un compte
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="index.php?action=admin_create_user">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-600">Nom complet</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" name="nom" required placeholder="Nom complet">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" name="email" required placeholder="email@exemple.com">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" name="mot_de_passe"
                                   minlength="6" required placeholder="Min. 6 caractères">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Rôle</label>
                        <select class="form-select" name="role" required>
                            <option value="agent">Agent</option>
                            <option value="admin">Admin</option>
                            <option value="donateur">Donateur</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i>Créer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
