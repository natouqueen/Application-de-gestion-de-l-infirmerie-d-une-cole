<?php 
$pageTitle = 'Ajouter Étudiant';
require_once 'views/layout/header.php'; 
?>

<div class="etudiants">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="page-title">
                <i class="fas fa-user-plus me-2"></i>Ajouter un Nouvel Étudiant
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
                    <label class="form-label">Matricule *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                        <input type="text" class="form-control" name="matricule" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Date de Naissance *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                        <input type="date" class="form-control" name="dateNaiss" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nom *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" name="nom" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Prénom *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" name="prenom" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Sexe *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                        <select class="form-select" name="sexe" required>
                            <option value="">Sélectionner...</option>
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Classe *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-school"></i></span>
                        <input type="text" class="form-control" name="classe" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Contact</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                        <input type="text" class="form-control" name="contact">
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Adresse</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                        <input type="text" class="form-control" name="adresse">
                    </div>
                </div>

                <div class="col-12 text-end">
                    <a href="?controller=etudiant" class="btn btn-secondary me-2">
                        <i class="fas fa-arrow-left me-1"></i> Retour
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>
