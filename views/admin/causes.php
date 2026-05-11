<?php
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/cause-images.php';
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2><i class="bi bi-hearts me-2 text-danger"></i>Gestion des causes</h2>
            <p class="text-muted mb-0 small">Ajouter, modifier ou supprimer des causes.</p>
        </div>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCauseModal">
            <i class="bi bi-plus-circle me-1"></i>Ajouter une cause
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

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-600"><i class="bi bi-table me-2"></i>Liste des causes</span>
        <span class="badge bg-secondary"><?php echo count($causes); ?> cause(s)</span>
    </div>
    <div class="card-body p-0">
        <?php if(empty($causes)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted mb-3 d-block"></i>
                <p class="text-muted">Aucune cause. Commencez par en ajouter une.</p>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width:70px;">Image</th>
                        <th>Code</th>
                        <th>Nom</th>
                        <th class="d-none d-md-table-cell">Description</th>
                        <th class="d-none d-lg-table-cell">Objectif</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($causes as $cause):
                        $img = getCauseImage($cause['code_cause'], $cause['nom_cause'], $cause['image_url'] ?? null);
                    ?>
                    <tr>
                        <td>
                            <div class="position-relative d-inline-block">
                                <img src="<?php echo htmlspecialchars($img['thumb']); ?>"
                                     alt="<?php echo htmlspecialchars($img['alt']); ?>"
                                     style="width:54px;height:40px;object-fit:cover;border-radius:8px;"
                                     loading="lazy"
                                     onerror="causeThumbFallback(this,'<?php echo $img['color']; ?>')">
                                <?php if(!empty($img['custom'])): ?>
                                    <span class="position-absolute top-0 end-0 translate-middle badge rounded-circle p-1"
                                          style="background:#10b981;font-size:.55rem;" title="Image personnalisée">
                                        <i class="bi bi-check-lg text-white"></i>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <code class="px-2 py-1 rounded" style="font-size:.8rem;background:var(--code-bg);color:var(--accent);">
                                <?php echo htmlspecialchars($cause['code_cause']); ?>
                            </code>
                        </td>
                        <td class="fw-600"><?php echo htmlspecialchars($cause['nom_cause']); ?></td>
                        <td class="text-muted small d-none d-md-table-cell" style="max-width:280px;">
                            <?php echo htmlspecialchars(mb_substr($cause['description'], 0, 80)) . (mb_strlen($cause['description']) > 80 ? '…' : ''); ?>
                        </td>
                        <td class="d-none d-lg-table-cell small">
                            <?php if(!empty($cause['objectif'])): ?>
                                <span class="fw-600" style="color:var(--success);">
                                    <?php echo number_format($cause['objectif'], 0, ',', ' '); ?> TND
                                </span>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-warning me-1"
                                    onclick="openEditModal(
                                        '<?php echo addslashes($cause['code_cause']); ?>',
                                        '<?php echo addslashes($cause['nom_cause']); ?>',
                                        '<?php echo addslashes($cause['description']); ?>',
                                        '<?php echo addslashes($img['thumb']); ?>',
                                        <?php echo !empty($cause['image_url']) ? 'true' : 'false'; ?>,
                                        '<?php echo !empty($cause['objectif']) ? (float)$cause['objectif'] : ''; ?>'
                                    )" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="index.php?action=delete_cause&code=<?php echo urlencode($cause['code_cause']); ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Supprimer la cause « <?php echo addslashes($cause['nom_cause']); ?> » ?')"
                               title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ══════════════════════════════════════════
     ADD CAUSE MODAL
══════════════════════════════════════════ -->
<div class="modal fade" id="addCauseModal" tabindex="-1" aria-labelledby="addCauseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#10b981,#0f3460);">
                <h5 class="modal-title text-white" id="addCauseModalLabel">
                    <i class="bi bi-plus-circle me-2"></i>Ajouter une cause
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="index.php?action=add_cause" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-600">Code cause</label>
                        <input type="text" class="form-control" name="code_cause"
                               placeholder="Ex: EDU01" required maxlength="20">
                        <div class="form-text">Identifiant unique, max 20 caractères.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Nom de la cause</label>
                        <input type="text" class="form-control" name="nom_cause"
                               placeholder="Ex: Éducation des enfants" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Description</label>
                        <textarea class="form-control" name="description" rows="3"
                                  placeholder="Décrivez cette cause..." required></textarea>
                    </div>
                    <!-- Image upload -->
                    <div class="mb-3">
                        <label class="form-label fw-600">
                            <i class="bi bi-image me-1 text-primary"></i>Image de la cause
                            <span class="text-muted fw-400 small">(optionnel)</span>
                        </label>
                        <input type="file" class="form-control" name="image" id="addImageInput"
                               accept="image/jpeg,image/png,image/webp"
                               onchange="previewImage(this, 'addPreview')">
                        <div class="form-text">JPG, PNG ou WEBP — max 2 Mo. Si vide, une image automatique sera utilisée.</div>
                        <!-- Preview -->
                        <div id="addPreview" class="mt-2" style="display:none;">
                            <img src="" alt="Aperçu"
                                 style="width:100%;height:140px;object-fit:cover;border-radius:10px;border:2px solid var(--border);">
                        </div>
                    </div>
                    <!-- Goal amount -->
                    <div class="mb-3">
                        <label class="form-label fw-600">
                            <i class="bi bi-bullseye me-1 text-success"></i>Objectif de collecte
                            <span class="text-muted fw-400 small">(optionnel)</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text fw-600">TND</span>
                            <input type="number" class="form-control" name="objectif"
                                   min="1" step="1" placeholder="Ex: 5000">
                        </div>
                        <div class="form-text">Laissez vide si aucun objectif n'est défini.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════
     EDIT CAUSE MODAL
══════════════════════════════════════════ -->
<div class="modal fade" id="editCauseModal" tabindex="-1" aria-labelledby="editCauseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
                <h5 class="modal-title text-white" id="editCauseModalLabel">
                    <i class="bi bi-pencil me-2"></i>Modifier la cause
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="index.php?action=edit_cause" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <input type="hidden" name="code_cause" id="editCode">

                    <div class="mb-3">
                        <label class="form-label fw-600">Code cause</label>
                        <input type="text" class="form-control" id="editCodeDisplay"
                               style="background:var(--bg);opacity:.7;" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Nom de la cause</label>
                        <input type="text" class="form-control" name="nom_cause" id="editNom" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Description</label>
                        <textarea class="form-control" name="description" id="editDesc" rows="3" required></textarea>
                    </div>

                    <!-- Current image + controls -->
                    <div class="mb-3">
                        <label class="form-label fw-600">
                            <i class="bi bi-image me-1 text-primary"></i>Image de la cause
                        </label>

                        <!-- Current image preview -->
                        <div id="currentImgWrapper" class="mb-2">
                            <div class="position-relative d-inline-block w-100">
                                <img id="editCurrentImg" src="" alt="Image actuelle"
                                     style="width:100%;height:140px;object-fit:cover;border-radius:10px;border:2px solid var(--border);">
                                <span id="editImgBadge" class="position-absolute top-0 start-0 m-2 badge"
                                      style="font-size:.7rem;"></span>
                            </div>
                        </div>

                        <!-- Remove existing image checkbox (only shown when custom image exists) -->
                        <div id="removeImgRow" class="form-check mb-2" style="display:none;">
                            <input class="form-check-input" type="checkbox" name="remove_image"
                                   id="removeImageCheck" value="1"
                                   onchange="toggleRemoveImage(this)">
                            <label class="form-check-label text-danger small fw-600" for="removeImageCheck">
                                <i class="bi bi-trash me-1"></i>Supprimer l'image personnalisée (revenir à l'image automatique)
                            </label>
                        </div>

                        <!-- New image upload -->
                        <div id="newImgUploadRow">
                            <input type="file" class="form-control" name="image" id="editImageInput"
                                   accept="image/jpeg,image/png,image/webp"
                                   onchange="previewImage(this, 'editPreview')">
                            <div class="form-text">Choisir une nouvelle image remplace l'actuelle. JPG, PNG ou WEBP — max 2 Mo.</div>
                            <div id="editPreview" class="mt-2" style="display:none;">
                                <img src="" alt="Aperçu"
                                     style="width:100%;height:140px;object-fit:cover;border-radius:10px;border:2px dashed var(--success);">
                                <div class="text-success small mt-1 fw-600">
                                    <i class="bi bi-check-circle me-1"></i>Nouvelle image sélectionnée
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Goal amount -->
                    <div class="mb-3">
                        <label class="form-label fw-600">
                            <i class="bi bi-bullseye me-1 text-success"></i>Objectif de collecte
                            <span class="text-muted fw-400 small">(optionnel)</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text fw-600">TND</span>
                            <input type="number" class="form-control" name="objectif" id="editObjectif"
                                   min="1" step="1" placeholder="Ex: 5000">
                        </div>
                        <div class="form-text">Laissez vide pour supprimer l'objectif existant.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save me-1"></i>Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
/* ── Open edit modal ── */
function openEditModal(code, nom, desc, imgSrc, hasCustom, objectif) {
    document.getElementById('editCode').value        = code;
    document.getElementById('editCodeDisplay').value = code;
    document.getElementById('editNom').value         = nom;
    document.getElementById('editDesc').value        = desc;
    document.getElementById('editObjectif').value    = objectif || '';

    // Set current image
    const imgEl   = document.getElementById('editCurrentImg');
    const badge   = document.getElementById('editImgBadge');
    const removeRow = document.getElementById('removeImgRow');
    const check   = document.getElementById('removeImageCheck');

    imgEl.src = imgSrc;
    check.checked = false;
    document.getElementById('editImageInput').value = '';
    document.getElementById('editPreview').style.display = 'none';
    document.getElementById('newImgUploadRow').style.display = 'block';

    if (hasCustom) {
        badge.textContent = '✓ Image personnalisée';
        badge.style.background = '#10b981';
        removeRow.style.display = 'block';
    } else {
        badge.textContent = 'Image automatique';
        badge.style.background = '#64748b';
        removeRow.style.display = 'none';
    }

    new bootstrap.Modal(document.getElementById('editCauseModal')).show();
}

/* ── Image preview ── */
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const img     = preview.querySelector('img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}

/* ── Toggle remove image ── */
function toggleRemoveImage(checkbox) {
    const uploadRow = document.getElementById('newImgUploadRow');
    if (checkbox.checked) {
        uploadRow.style.display = 'none';
        document.getElementById('editImageInput').value = '';
        document.getElementById('editPreview').style.display = 'none';
    } else {
        uploadRow.style.display = 'block';
    }
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
