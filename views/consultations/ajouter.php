<?php 
$pageTitle = 'Nouvelle Consultation';
require_once 'views/layout/header.php'; 
?>

<div class="consultations">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="page-title">
                <i class="fas fa-user-md me-2"></i>Nouvelle Consultation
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

            <form method="POST" action="" id="consultationForm" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Étudiant *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user-graduate"></i></span>
                        <select class="form-select" name="idEtudiant" id="idEtudiant" required>
                            <option value="">Sélectionner un étudiant...</option>
                            <?php foreach ($etudiants as $etudiant): ?>
                                <option value="<?php echo $etudiant['idEtudiant']; ?>">
                                    <?php echo htmlspecialchars($etudiant['matricule'] . ' - ' . $etudiant['prenom'] . ' ' . $etudiant['nom'] . ' (' . $etudiant['classe'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Date de Consultation *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                        <input type="date" class="form-control" name="dateConsultation" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Motif de Consultation *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-comment-medical"></i></span>
                        <textarea class="form-control" name="motif" rows="2" required placeholder="Décrivez le motif de la consultation..."></textarea>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Diagnostic</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-diagnoses"></i></span>
                        <textarea class="form-control" name="diagnostic" rows="2" placeholder="Diagnostic établi..."></textarea>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Traitement Prescrit</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-prescription"></i></span>
                        <textarea class="form-control" name="traitement" rows="2" placeholder="Traitement recommandé..."></textarea>
                    </div>
                </div>

                <!-- Sélection des médicaments -->
                <div class="col-12">
                    <div class="card bg-light">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-pills me-2"></i>Sélection des Médicaments
                                <small class="ms-2">(Le stock sera diminué automatiquement)</small>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="medicaments-list">
                                <?php if (empty($medicaments)): ?>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Aucun médicament disponible en stock. Veuillez d'abord approvisionner le stock.
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm" id="medicaments-table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 50px;">Sélection</th>
                                                    <th>Médicament</th>
                                                    <th>Molécule</th>
                                                    <th>Stock Disponible</th>
                                                    <th>Quantité à délivrer</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($medicaments as $medicament): ?>
                                                <tr>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="form-check-input medicament-checkbox" 
                                                               name="medicaments[<?php echo $medicament['idMedicament']; ?>][selected]" 
                                                               value="1" data-id="<?php echo $medicament['idMedicament']; ?>">
                                                    </td>
                                                    <td><?php echo htmlspecialchars($medicament['nomMedicament']); ?></td>
                                                    <td><?php echo htmlspecialchars($medicament['nomMolecule'] ?? '-'); ?></td>
                                                    <td>
                                                        <span class="badge <?php echo $medicament['stockDisponible'] <= 10 ? 'bg-danger' : 'bg-success'; ?>">
                                                            <?php echo $medicament['stockDisponible']; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control form-control-sm quantite-input" 
                                                               name="medicaments[<?php echo $medicament['idMedicament']; ?>][quantite]" 
                                                               min="1" max="<?php echo $medicament['stockDisponible']; ?>" 
                                                               value="1" disabled>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 text-end">
                    <a href="?controller=consultation" class="btn btn-secondary me-2">
                        <i class="fas fa-arrow-left me-1"></i> Retour
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Enregistrer la Consultation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.medicament-checkbox');
    const quantiteInputs = document.querySelectorAll('.quantite-input');
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const quantiteInput = document.querySelector(`input[name="medicaments[${id}][quantite]"]`);
            if (quantiteInput) {
                quantiteInput.disabled = !this.checked;
                if (!this.checked) {
                    quantiteInput.value = 1;
                }
            }
        });
    });
});
</script>

<?php require_once 'views/layout/footer.php'; ?>
