<?php 
$pageTitle = 'Étudiants';
require_once 'views/layout/header.php'; 
?>

<div class="etudiants">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="page-title">
                <i class="fas fa-user-graduate me-2"></i>Gestion des Étudiants
            </h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="?controller=etudiant&action=ajouter" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Ajouter un étudiant
            </a>
        </div>
    </div>

    <!-- Recherche -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <input type="hidden" name="controller" value="etudiant">
                <div class="col-md-10">
                    <input type="text" class="form-control" name="search" placeholder="Rechercher par nom, prénom ou matricule..." value="<?php echo $_GET['search'] ?? ''; ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Rechercher
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des étudiants -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-users me-2"></i>Liste des Étudiants</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Date Naissance</th>
                            <th>Sexe</th>
                            <th>Classe</th>
                            <th>Contact</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($etudiants as $etudiant): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($etudiant['matricule']); ?></strong></td>
                            <td><?php echo htmlspecialchars($etudiant['nom']); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['prenom']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($etudiant['dateNaiss'])); ?></td>
                            <td>
                                <?php if ($etudiant['sexe'] === 'M'): ?>
                                    <i class="fas fa-mars text-primary"></i> M
                                <?php else: ?>
                                    <i class="fas fa-venus text-danger"></i> F
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-info"><?php echo htmlspecialchars($etudiant['classe']); ?></span></td>
                            <td><?php echo htmlspecialchars($etudiant['contact'] ?? '-'); ?></td>
                            <td>
                                <a href="?controller=consultation&action=historique&id=<?php echo $etudiant['idEtudiant']; ?>" class="btn btn-sm btn-outline-info" title="Historique">
                                    <i class="fas fa-history"></i>
                                </a>
                                <a href="?controller=etudiant&action=modifier&id=<?php echo $etudiant['idEtudiant']; ?>" class="btn btn-sm btn-outline-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?controller=etudiant&action=supprimer&id=<?php echo $etudiant['idEtudiant']; ?>" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($etudiants)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-user-slash me-2"></i>Aucun étudiant trouvé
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
