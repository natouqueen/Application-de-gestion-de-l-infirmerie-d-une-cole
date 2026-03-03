    <?php 
    $pageTitle = 'Rapports';
    require_once 'views/layout/header.php'; 
    ?>

    <div class="rapports">
        <div class="row mb-4">
            <div class="col-md-6">
                <h2 class="page-title">
                    <i class="fas fa-file-alt me-2"></i>Rapports et Statistiques
                </h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="?controller=rapport&action=exporter&date_debut=<?php echo $dateDebut; ?>&date_fin=<?php echo $dateFin; ?>" class="btn btn-success">
                    <i class="fas fa-download me-1"></i> Exporter CSV
                </a>
            </div>
        </div>

        <!-- Filtres -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <input type="hidden" name="controller" value="rapport">
                    <div class="col-md-4">
                        <label class="form-label">Date de début</label>
                        <input type="date" class="form-control" name="date_debut" value="<?php echo $dateDebut; ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date de fin</label>
                        <input type="date" class="form-control" name="date_fin" value="<?php echo $dateFin; ?>">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i> Filtrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Statistiques générales -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h3><?php echo $stats['total_consultations']; ?></h3>
                        <p class="mb-0"><i class="fas fa-stethoscope me-2"></i>Total Consultations</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h3><?php echo $stats['total_etudiants']; ?></h3>
                        <p class="mb-0"><i class="fas fa-user-graduate me-2"></i>Total Étudiants</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h3><?php echo $stats['stock_stats']['total_unites']; ?></h3>
                        <p class="mb-0"><i class="fas fa-pills me-2"></i>Unités en Stock</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques stock -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-warehouse me-2"></i>État du Stock</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h4 class="text-primary"><?php echo $stats['stock_stats']['total_medicaments']; ?></h4>
                                    <p class="text-muted">Médicaments</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h4 class="text-success"><?php echo $stats['stock_stats']['total_unites']; ?></h4>
                                    <p class="text-muted">Unités Totales</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h4 class="text-warning"><?php echo $stats['stock_stats']['faible_stock']; ?></h4>
                                    <p class="text-muted">Stock Faible</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h4 class="text-danger"><?php echo $stats['stock_stats']['expires']; ?></h4>
                                    <p class="text-muted">Expirés</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Consultations par jour -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Consultations par Jour</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Nombre de Consultations</th>
                                        <th>Étudiants Différents</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($stats['consultations'] as $stat): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y', strtotime($stat['date'])); ?></td>
                                        <td><span class="badge bg-primary"><?php echo $stat['total']; ?></span></td>
                                        <td><span class="badge bg-info"><?php echo $stat['eleves_diff']; ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($stats['consultations'])): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            <i class="fas fa-calendar-times me-2"></i>Aucune donnée pour cette période
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once 'views/layout/footer.php'; ?>
