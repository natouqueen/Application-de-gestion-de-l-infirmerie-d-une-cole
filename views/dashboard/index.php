    <?php 
    $pageTitle = 'Dashboard';
    require_once 'views/layout/header.php'; 

    // Message de bienvenue
    $nom = $_SESSION['infirmiere']['prenom'] ?? '';
    $heure = date('H');
    if ($heure < 12) {
        $message = 'Bon matin';
    } elseif ($heure < 18) {
        $message = 'Bon après-midi';
    } else {
        $message = 'Bonne soirée';
    }

    // Date en français
    setlocale(LC_TIME, 'fr_FR.UTF-8', 'french');
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $jour_semaine = $jours[date('w')];
    $jour = date('d');
    $mois_fr = $mois[date('n') - 1];
    $annee = date('Y');
    $date_fr = ucfirst($jour_semaine) . ' ' . $jour . ' ' . $mois_fr . ' ' . $annee;
    ?>

    <div class="dashboard">
        <!-- Message de bienvenue compact -->
        <div class="welcome-banner mb-4">
            <div class="welcome-content">
                <div class="welcome-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="welcome-text">
                    <h2><?php echo $message; ?>, <?php echo htmlspecialchars($nom); ?> !</h2>
                    <p>Bienvenue dans votre espace de travaille scolaire.</p>
                </div>
            </div>
            <div class="welcome-date">
                <i class="fas fa-calendar-alt"></i>
                <?php echo $date_fr; ?>
            </div>
        </div>

        <!-- En-tête avec titre et actions rapides -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="page-title mb-0">
                <i class="fas fa-chart-pie me-2"></i>Tableau de Bord
            </h2>
            <div class="quick-actions">
                <a href="?controller=consultation&action=ajouter" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-2"></i>Nouvelle consultation
                </a>
                <a href="?controller=etudiant&action=ajouter" class="btn btn-success">
                    <i class="fas fa-user-plus me-2"></i>Nouvel étudiant
                </a>
                <a href="?controller=medicament&action=ajouter" class="btn btn-info text-white">
                    <i class="fas fa-pills me-2"></i>Nouveau médicament
                </a>
            </div>
        </div>

        <!-- Petites alertes stock -->
        <?php if (!empty($low_stock) || $stats['stock_stats']['expires'] > 0 || $stats['stock_stats']['faible_stock'] > 0): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="stock-alerts">
                    <div class="alert-box">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="me-3">
                            <span class="badge bg-danger"><?php echo count($low_stock); ?></span> Stock faible
                        </span>
                    </div>
                    <div class="alert-box">
                        <i class="fas fa-calendar-xmark"></i>
                        <span class="me-3">
                            <span class="badge bg-dark"><?php echo $stats['stock_stats']['expires']; ?></span> Expirés
                        </span>
                    </div>
                    <div class="alert-box">
                        <i class="fas fa-clock"></i>
                        <span>
                            <span class="badge bg-warning text-dark"><?php echo $stats['stock_stats']['expire_bientot']; ?></span> Expirent bientôt
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Cartes de statistiques -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card stat-card-primary">
                    <div class="stat-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_etudiants']; ?></h3>
                        <p>Total Étudiants</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-card-success">
                    <div class="stat-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_consultations']; ?></h3>
                        <p>Consultations</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-card-warning">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['consultations_aujourdhui']; ?></h3>
                        <p>Aujourd'hui</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-card-info">
                    <div class="stat-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_stock']; ?></h3>
                        <p>Unités en Stock</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques détaillées -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-pills me-2"></i>État du Stock</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Médicaments</span>
                                <strong><?php echo $stats['stock_stats']['total_medicaments']; ?></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Unités</span>
                                <strong><?php echo $stats['stock_stats']['total_unites']; ?></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Stock Faible</span>
                                <strong class="text-danger"><?php echo $stats['stock_stats']['faible_stock']; ?></strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Expirés</span>
                                <strong class="text-secondary"><?php echo $stats['stock_stats']['expires']; ?></strong>
                            </div>
                        </div>
                        <a href="?controller=medicament" class="btn btn-primary btn-sm w-100">
                            <i class="fas fa-eye me-1"></i> Voir les détails
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-user-clock me-2"></i>Consultations Récentes</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Étudiant</th>
                                        <th>Motif</th>
                                        <th>Infirmier(ère)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_consultations as $consultation): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y', strtotime($consultation['dateConsultation'])); ?></td>
                                        <td><?php echo htmlspecialchars(($consultation['etudiant_prenom'] ?? '') . ' ' . ($consultation['etudiant_nom'] ?? '')); ?></td>
                                        <td><?php echo htmlspecialchars($consultation['motif']); ?></td>
                                        <td><?php echo htmlspecialchars(($consultation['infirmiere_prenom'] ?? '') . ' ' . ($consultation['infirmiere_nom'] ?? '')); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($recent_consultations)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox me-2"></i>Aucune consultation récente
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

        <!-- Médicaments en stock faible -->
        <?php if (!empty($low_stock)): ?>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="fas fa-exclamation-circle me-2"></i>Médicaments en Stock Faible</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Médicament</th>
                                        <th>Molécule</th>
                                        <th>Stock</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($low_stock as $medicament): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($medicament['nomMedicament']); ?></td>
                                        <td><?php echo htmlspecialchars($medicament['nomMolecule']); ?></td>
                                        <td><span class="badge bg-danger"><?php echo $medicament['stockDisponible']; ?></span></td>
                                        <td>
                                            <a href="?controller=medicament&action=reapprovisionner&id=<?php echo $medicament['idMedicament']; ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-plus"></i> Réapprovisionner
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <style>
    .welcome-banner {
        background: linear-gradient(135deg, #1e88e5 0%, #42a5f5 100%);
        border-radius: 10px;
        padding: 15px 20px;
        color: white;
        box-shadow: 0 4px 15px rgba(30, 136, 229, 0.3);
    }

    .welcome-content {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .welcome-icon {
        width: 45px;
        height: 45px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .welcome-text h2 {
        margin: 0 0 3px 0;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .welcome-text p {
        margin: 0;
        opacity: 0.9;
        font-size: 0.8rem;
    }

    .welcome-date {
        margin-top: 8px;
        font-size: 0.8rem;
        opacity: 0.85;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .stock-alerts {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    .alert-box {
        display: flex;
        align-items: center;
        gap: 8px;
        background: white;
        padding: 10px 15px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-left: 4px solid #dc3545;
    }
    .alert-box i {
        color: #dc3545;
    }
    </style>

    <?php require_once 'views/layout/footer.php'; ?>
