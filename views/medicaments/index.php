    <?php 
    $pageTitle = 'Médicaments';
    require_once 'views/layout/header.php'; 
    ?>

    <div class="medicaments">
        <div class="row mb-4">
            <div class="col-md-6">
                <h2 class="page-title">
                    <i class="fas fa-pills me-2"></i>Gestion des Médicaments
                </h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="?controller=medicament&action=ajouter" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Ajouter un médicament
                </a>
            </div>
        </div>

        <!-- Statistiques Stock -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card stat-card-primary">
                    <div class="stat-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stock_stats['total_medicaments']; ?></h3>
                        <p>Total Médicaments</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-card-success">
                    <div class="stat-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stock_stats['total_unites']; ?></h3>
                        <p>Unités en Stock</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-card-warning">
                    <div class="stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stock_stats['faible_stock']; ?></h3>
                        <p>Stock Faible</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-card-danger">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stock_stats['expires']; ?></h3>
                        <p>Expirés</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alertes -->
        <?php if (!empty($low_stock) || !empty($expired) || !empty($expiring_soon)): ?>
        <div class="row mb-4">
            <?php if (!empty($low_stock)): ?>
            <div class="col-md-4">
                <div class="alert alert-danger">
                    <h5><i class="fas fa-exclamation-circle me-2"></i>Stock Faible</h5>
                    <ul class="mb-0">
                        <?php foreach ($low_stock as $m): ?>
                        <li><?php echo htmlspecialchars($m['nomMedicament']); ?> (<?php echo $m['stockDisponible']; ?>)</li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($expired)): ?>
            <div class="col-md-4">
                <div class="alert alert-dark">
                    <h5><i class="fas fa-times-circle me-2"></i>Expirés</h5>
                    <ul class="mb-0">
                        <?php foreach ($expired as $m): ?>
                        <li><?php echo htmlspecialchars($m['nomMedicament']); ?> (<?php echo date('d/m/Y', strtotime($m['datePeremption'])); ?>)</li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($expiring_soon)): ?>
            <div class="col-md-4">
                <div class="alert alert-warning">
                    <h5><i class="fas fa-clock me-2"></i>Expirent Bientôt</h5>
                    <ul class="mb-0">
                        <?php foreach ($expiring_soon as $m): ?>
                        <li><?php echo htmlspecialchars($m['nomMedicament']); ?> (<?php echo date('d/m/Y', strtotime($m['datePeremption'])); ?>)</li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Liste des médicaments -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Liste des Médicaments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Médicament</th>
                                <th>Molécule</th>
                                <th>Stock</th>
                                <th>Expiration</th>
                                <th>Responsable</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($medicaments as $medicament): 
                                $is_expired = strtotime($medicament['datePeremption']) < time();
                                $is_low = $medicament['stockDisponible'] <= 10;
                            ?>
                            <tr class="<?php echo $is_expired ? 'table-dark' : ($is_low ? 'table-warning' : ''); ?>">
                                <td><strong><?php echo htmlspecialchars($medicament['nomMedicament']); ?></strong></td>
                                <td><?php echo htmlspecialchars($medicament['nomMolecule'] ?? '-'); ?></td>
                                <td>
                                    <?php if ($is_expired): ?>
                                        <span class="badge bg-dark"><?php echo $medicament['stockDisponible']; ?></span>
                                    <?php elseif ($is_low): ?>
                                        <span class="badge bg-danger"><?php echo $medicament['stockDisponible']; ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success"><?php echo $medicament['stockDisponible']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($is_expired): ?>
                                        <span class="text-danger"><i class="fas fa-times"></i> <?php echo date('d/m/Y', strtotime($medicament['datePeremption'])); ?></span>
                                    <?php else: ?>
                                        <?php echo date('d/m/Y', strtotime($medicament['datePeremption'])); ?>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($medicament['infirmiere_nom'] ?? '-'); ?></td>
                                <td>
                                    <a href="?controller=medicament&action=reapprovisionner&id=<?php echo $medicament['idMedicament']; ?>" class="btn btn-sm btn-outline-success" title="Réapprovisionner">
                                        <i class="fas fa-plus-circle"></i>
                                    </a>
                                    <a href="?controller=medicament&action=modifier&id=<?php echo $medicament['idMedicament']; ?>" class="btn btn-sm btn-outline-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?controller=medicament&action=supprimer&id=<?php echo $medicament['idMedicament']; ?>" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce médicament?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($medicaments)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-pills me-2"></i>Aucun médicament trouvé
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
