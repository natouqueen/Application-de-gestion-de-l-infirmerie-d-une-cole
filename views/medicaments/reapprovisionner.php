    <?php 
    $pageTitle = 'Réapprovisionner';
    require_once 'views/layout/header.php'; 
    ?>

    <div class="medicaments">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="page-title">
                    <i class="fas fa-plus-circle me-2"></i>Réapprovisionner le Stock
                </h2>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="alert alert-info">
                    <h5><?php echo htmlspecialchars($medicament['nomMedicament']); ?></h5>
                    <p class="mb-1">Stock actuel: <strong><?php echo $medicament['stockDisponible']; ?></strong> unités</p>
                    <p class="mb-0">Expiration: <?php echo date('d/m/Y', strtotime($medicament['datePeremption'])); ?></p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Quantité à ajouter *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-plus"></i></span>
                            <input type="number" class="form-control" name="quantite" min="1" value="1" required>
                        </div>
                    </div>

                    <div class="col-12 text-end">
                        <a href="?controller=medicament" class="btn btn-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i> Retour
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check me-1"></i> Réapprovisionner
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php require_once 'views/layout/footer.php'; ?>
