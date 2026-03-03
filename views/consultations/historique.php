<?php 
$pageTitle = 'Historique Consultations';
require_once 'views/layout/header.php'; 
?>

<div class="consultations">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="page-title">
                <i class="fas fa-history me-2"></i>Historique des Consultations
            </h2>
            <?php if ($etudiant): ?>
            <div class="alert alert-info">
                <i class="fas fa-user-graduate me-2"></i>
                <strong><?php echo htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']); ?></strong> 
                - Matricule: <?php echo htmlspecialchars($etudiant['matricule']); ?> 
                - Classe: <?php echo htmlspecialchars($etudiant['classe']); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Motif</th>
                            <th>Diagnostic</th>
                            <th>Traitement</th>
                            <th>Infirmier(ère)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($consultations as $consultation): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($consultation['dateConsultation'])); ?></td>
                            <td><?php echo htmlspecialchars($consultation['motif']); ?></td>
                            <td><?php echo htmlspecialchars($consultation['diagnostic'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($consultation['traitement'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($consultation['infirmiere_prenom'] . ' ' . $consultation['infirmiere_nom']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($consultations)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-user-md me-2"></i>Aucune consultation trouvée
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="?controller=etudiant" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour aux étudiants
        </a>
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>
