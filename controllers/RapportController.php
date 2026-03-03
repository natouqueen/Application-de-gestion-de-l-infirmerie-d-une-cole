<?php
require_once 'models/ConsultationModel.php';
require_once 'models/EtudiantModel.php';
require_once 'models/MedicamentModel.php';

class RapportController {
    private $consultationModel;
    private $etudiantModel;
    private $medicamentModel;
    
    public function __construct() {
        $this->consultationModel = new ConsultationModel();
        $this->etudiantModel = new EtudiantModel();
        $this->medicamentModel = new MedicamentModel();
    }
    
    public function index() {
        $dateDebut = $_GET['date_debut'] ?? date('Y-01-01');
        $dateFin = $_GET['date_fin'] ?? date('Y-12-31');
        
        $stats = [
            'total_consultations' => $this->consultationModel->getCount(),
            'total_etudiants' => $this->etudiantModel->getCount(),
            'stock_stats' => $this->medicamentModel->getStatistiquesStock(),
            'consultations' => $this->consultationModel->getStatistiques($dateDebut, $dateFin)
        ];
        
        require_once 'views/rapports/index.php';
    }
    
    public function exporter() {
        $dateDebut = $_GET['date_debut'] ?? date('Y-01-01');
        $dateFin = $_GET['date_fin'] ?? date('Y-12-31');
        
        $consultations = $this->consultationModel->getAll();
        
        // Filtrer par date
        $consultations = array_filter($consultations, function($c) use ($dateDebut, $dateFin) {
            return $c['dateConsultation'] >= $dateDebut && $c['dateConsultation'] <= $dateFin;
        });
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="rapport_consulations.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Date', 'Étudiant', 'Matricule', 'Motif', 'Diagnostic', 'Traitement', 'Infirmier']);
        
        foreach ($consultations as $c) {
            fputcsv($output, [
                $c['dateConsultation'],
                $c['etudiant_prenom'] . ' ' . $c['etudiant_nom'],
                $c['matricule'],
                $c['motif'],
                $c['diagnostic'] ?? '',
                $c['traitement'] ?? '',
                $c['infirmiere_prenom'] . ' ' . $c['infirmiere_nom']
            ]);
        }
        
        fclose($output);
        exit;
    }
}
