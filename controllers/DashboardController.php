<?php
require_once 'models/EtudiantModel.php';
require_once 'models/ConsultationModel.php';
require_once 'models/MedicamentModel.php';

class DashboardController {
    private $etudiantModel;
    private $consultationModel;
    private $medicamentModel;
    
    public function __construct() {
        $this->etudiantModel = new EtudiantModel();
        $this->consultationModel = new ConsultationModel();
        $this->medicamentModel = new MedicamentModel();
    }
    
    public function index() {
        $stats = [
            'total_etudiants' => $this->etudiantModel->getCount(),
            'total_consultations' => $this->consultationModel->getCount(),
            'consultations_aujourdhui' => $this->consultationModel->getTodayCount(),
            'total_medicaments' => $this->medicamentModel->getCount(),
            'total_stock' => $this->medicamentModel->getTotalStock(),
            'stock_faible' => count($this->medicamentModel->getLowStock()),
            'medicaments_expires' => count($this->medicamentModel->getExpired()),
            'stock_stats' => $this->medicamentModel->getStatistiquesStock()
        ];
        
        $recent_consultations = $this->consultationModel->getAll();
        $recent_consultations = array_slice($recent_consultations, 0, 5);
        
        $low_stock = $this->medicamentModel->getLowStock();
        
        require_once 'views/dashboard/index.php';
    }
}
