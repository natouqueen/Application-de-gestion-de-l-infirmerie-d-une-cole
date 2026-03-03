<?php 
$pageTitle = 'Consultations';
require_once 'views/layout/header.php'; 
?>

<div class="consultations">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="page-title">
                <i class="fas fa-stethoscope me-2"></i>Gestion des Consultations
            </h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="?controller=consultation&action=ajouter" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Nouvelle consultation
            </a>
        </div>
    </div>

    <!-- Liste des consultations -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Étudiant</th>
                            <th>Matricule</th>
                            <th>Motif</th>
                            <th>Diagnostic</th>
                            <th>Traitement</th>
                            <th>Infirmier(ère)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($consultations as $consultation): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($consultation['dateConsultation'])); ?></td>
                            <td><?php echo htmlspecialchars(($consultation['etudiant_prenom'] ?? '') . ' ' . ($consultation['etudiant_nom'] ?? '')); ?></td>
                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($consultation['matricule'] ?? '-'); ?></span></td>
                            <td><?php echo htmlspecialchars($consultation['motif'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($consultation['diagnostic'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($consultation['traitement'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars(($consultation['infirmiere_prenom'] ?? '') . ' ' . ($consultation['infirmiere_nom'] ?? '')); ?></td>
                            <td>
                                <a href="?controller=consultation&action=modifier&id=<?php echo $consultation['idConsultation']; ?>" class="btn btn-sm btn-outline-primary" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?controller=consultation&action=supprimer&id=<?php echo $consultation['idConsultation']; ?>" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette consultation?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($consultations)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-user-md me-2"></i>Aucune consultation trouvée
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>
