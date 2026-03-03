    <?php
    // Point d'entrée principal de l'application

    // Chargement de la configuration
    require_once 'config/db.php';

    // Chargement des contrôleurs
    require_once 'controllers/AuthController.php';
    require_once 'controllers/DashboardController.php';
    require_once 'controllers/EtudiantController.php';
    require_once 'controllers/ConsultationController.php';
    require_once 'controllers/MedicamentController.php';
    require_once 'controllers/RapportController.php';

    // Vérification de l'authentification (sauf pour auth)
    $controller = $_GET['controller'] ?? 'auth';
    $action = $_GET['action'] ?? 'login';

    if ($controller !== 'auth') {
        $auth = new AuthController();
        $auth->checkAuth();
    }

    // Routage des requêtes
    switch ($controller) {
        case 'auth':
            $auth = new AuthController();
            if ($action === 'logout') {
                $auth->logout();
            } else {
                $auth->login();
            }
            break;
            
        case 'dashboard':
            $dashboard = new DashboardController();
            $dashboard->index();
            break;
            
        case 'etudiant':
            $etudiant = new EtudiantController();
            switch ($action) {
                case 'ajouter':
                    $etudiant->ajouter();
                    break;
                case 'modifier':
                    $etudiant->modifier();
                    break;
                case 'supprimer':
                    $etudiant->supprimer();
                    break;
                default:
                    $etudiant->index();
            }
            break;
            
        case 'consultation':
            $consultation = new ConsultationController();
            switch ($action) {
                case 'ajouter':
                    $consultation->ajouter();
                    break;
                case 'modifier':
                    $consultation->modifier();
                    break;
                case 'supprimer':
                    $consultation->supprimer();
                    break;
                case 'historique':
                    $consultation->historique();
                    break;
                default:
                    $consultation->index();
            }
            break;
            
        case 'medicament':
            $medicament = new MedicamentController();
            switch ($action) {
                case 'ajouter':
                    $medicament->ajouter();
                    break;
                case 'modifier':
                    $medicament->modifier();
                    break;
                case 'supprimer':
                    $medicament->supprimer();
                    break;
                case 'reapprovisionner':
                    $medicament->reapprovisionner();
                    break;
                default:
                    $medicament->index();
            }
            break;
            
        case 'rapport':
            $rapport = new RapportController();
            if ($action === 'exporter') {
                $rapport->exporter();
            } else {
                $rapport->index();
            }
            break;
            
        default:
            $auth = new AuthController();
            $auth->login();
    }
