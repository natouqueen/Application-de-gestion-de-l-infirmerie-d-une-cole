    <?php // Config déjà chargé dans index.php ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Infirmerie Scolaire - <?php echo $pageTitle ?? 'Dashboard'; ?></title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../assets/css/style.css">
        <style>
            :root {
                --header-blue: #1e88e5;
                --header-blue-light: #42a5f5;
            }
            
            body {
                font-family: 'Poppins', sans-serif;
                background-color: #f5f7fa;
                min-height: 100vh;
            }
            
            /* Header Style */
            .main-header {
                background: linear-gradient(135deg, var(--header-blue-light) 0%, var(--header-blue) 100%);
                box-shadow: 0 2px 10px rgba(0,0,0,0.15);
                padding: 0;
            }
            
            .menu-container {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 20px;
                max-width: 1600px;
                margin: 0 auto;
            }
            
            .brand-section {
                display: flex;
                align-items: center;
                padding: 10px 0;
            }
            
            .brand-icon {
                width: 42px;
                height: 42px;
                background: rgba(255,255,255,0.25);
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 18px;
                margin-right: 12px;
            }
            
            .brand-text {
                color: white;
                font-weight: 700;
                font-size: 1.15rem;
            }
            
            /* Sidebar Links - Original Style */
            .horizontal-menu {
                display: flex;
                align-items: center;
                gap: 4px;
            }
            
            .menu-item {
                display: flex;
                align-items: center;
                padding: 12px 14px;
                color: rgba(255,255,255,0.85);
                text-decoration: none;
                font-weight: 500;
                font-size: 0.85rem;
                border-radius: 6px;
                transition: all 0.2s;
                gap: 7px;
            }
            
            .menu-item:hover {
                background: rgba(255,255,255,0.15);
                color: white;
            }
            
            .menu-item.active {
                background: rgba(255,255,255,0.2);
                color: white;
                border-bottom: 2px solid white;
            }
            
            .menu-item i {
                font-size: 0.95rem;
            }
            
            /* User Section */
            .user-section {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 8px 0;
            }
            
            .user-avatar {
                width: 38px;
                height: 38px;
                background: rgba(255,255,255,0.25);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 14px;
                font-weight: 600;
                border: 2px solid rgba(255,255,255,0.4);
            }
            
            .user-details {
                display: flex;
                flex-direction: column;
            }
            
            .user-greeting {
                color: rgba(255,255,255,0.75);
                font-size: 0.65rem;
                text-transform: uppercase;
            }
            
            .user-name {
                color: white;
                font-weight: 600;
                font-size: 0.9rem;
                line-height: 1.2;
            }
            
            .logout-btn {
                background: rgba(255,255,255,0.15);
                border: none;
                color: white;
                width: 34px;
                height: 34px;
                border-radius: 50%;
                font-size: 0.8rem;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s;
                cursor: pointer;
                text-decoration: none;
            }
            
            .logout-btn:hover {
                background: rgba(220, 53, 69, 0.9);
            }
            
            /* Main Content */
            .main-content {
                padding: 25px;
                max-width: 1600px;
                margin: 0 auto;
            }
            
            @media (max-width: 991px) {
                .menu-container {
                    flex-wrap: wrap;
                }
                .horizontal-menu {
                    order: 3;
                    width: 100%;
                    overflow-x: auto;
                    padding: 10px 0;
                    justify-content: flex-start;
                }
                .user-details {
                    display: none;
                }
            }
        </style>
    </head>
    <body>
        <!-- Header avec menu horizontal -->
        <header class="main-header">
            <div class="menu-container">
                <div class="brand-section">
                    <div class="brand-icon">
                        <i class="fas fa-hospital-user"></i>
                    </div>
                    <div class="brand-text">Infirmerie Scolaire</div>
                </div>
                
                <nav class="horizontal-menu">
                    <a href="?controller=dashboard" class="menu-item <?php echo ($_GET['controller'] ?? 'dashboard') === 'dashboard' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a>
                    <a href="?controller=etudiant" class="menu-item <?php echo ($_GET['controller'] ?? '') === 'etudiant' ? 'active' : ''; ?>">
                        <i class="fas fa-user-graduate"></i> Étudiants
                    </a>
                    <a href="?controller=consultation" class="menu-item <?php echo ($_GET['controller'] ?? '') === 'consultation' ? 'active' : ''; ?>">
                        <i class="fas fa-stethoscope"></i> Consultations
                    </a>
                    <a href="?controller=medicament" class="menu-item <?php echo ($_GET['controller'] ?? '') === 'medicament' ? 'active' : ''; ?>">
                        <i class="fas fa-pills"></i> Médicaments
                    </a>
                    <a href="?controller=rapport" class="menu-item <?php echo ($_GET['controller'] ?? '') === 'rapport' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-bar"></i> Rapports
                    </a>
                </nav>
                
                <div class="user-section">
                    <div class="user-avatar">
                        <i class="fas fa-user-nurse"></i>
                    </div>
                    <div class="user-details">
                        <span class="user-greeting">Connecté(e)</span>
                        <span class="user-name"><?php echo htmlspecialchars($_SESSION['infirmiere']['prenom'] . ' ' . $_SESSION['infirmiere']['nom']); ?></span>
                    </div>
                    <a href="?controller=auth&action=logout" class="logout-btn" title="Déconnexion">
                        <i class="fas fa-power-off"></i>
                    </a>
                </div>
            </div>
        </header>

        <main class="main-content">
