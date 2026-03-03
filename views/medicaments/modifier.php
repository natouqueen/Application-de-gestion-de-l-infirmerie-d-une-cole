    <?php 
    $pageTitle = 'Modifier Médicament';
    require_once 'views/layout/header.php'; 
    ?>

    <div class="medicaments">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="page-title">
                    <i class="fas fa-edit me-2"></i>Modifier le Médicament
                </h2>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nom du Médicament *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-pills"></i></span>
                            <input type="text" class="form-control" name="nomMedicament" value="<?php echo htmlspecialchars($medicament['nomMedicament']); ?>" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Molécule Active</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-flask"></i></span>
                            <input type="text" class="form-control" name="nomMolecule" value="<?php echo htmlspecialchars($medicament['nomMolecule'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Stock Disponible *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-boxes"></i></span>
                            <input type="number" class="form-control" name="stockDisponible" min="0" value="<?php echo $medicament['stockDisponible']; ?>" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Date d'Expiration *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            <input type="date" class="form-control" name="datePeremption" value="<?php echo $medicament['datePeremption']; ?>" required>
                        </div>
                    </div>

                    <div class="col-12 text-end">
                        <a href="?controller=medicament" class="btn btn-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i> Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php require_once 'views/layout/footer.php'; ?>
