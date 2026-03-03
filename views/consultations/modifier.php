<?php 
$pageTitle = 'Modifier Consultation';
require_once 'views/layout/header.php'; 
?>

<div class="consultations">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="page-title">
                <i class="fas fa-edit me-2"></i>Modifier la Consultation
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
                    <label class="form-label">Date de Consultation *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                        <input type="date" class="form-control" name="dateConsultation" value="<?php echo $consultation['dateConsultation']; ?>" required>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Motif de Consultation *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-comment-medical"></i></span>
                        <textarea class="form-control" name="motif" rows="2" required><?php echo htmlspecialchars($consultation['motif']); ?></textarea>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Diagnostic</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-diagnoses"></i></span>
                        <textarea class="form-control" name="diagnostic" rows="2"><?php echo htmlspecialchars($consultation['diagnostic'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Traitement</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-prescription"></i></span>
                        <textarea class="form-control" name="traitement" rows="2"><?php echo htmlspecialchars($consultation['traitement'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="col-12 text-end">
                    <a href="?controller=consultation" class="btn btn-secondary me-2">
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
