<?php
require_once 'models/ConsultationModel.php';
require_once 'models/EtudiantModel.php';
require_once 'models/MedicamentModel.php';

class ConsultationController {
    private $consultationModel;
    private $etudiantModel;
    private $medicamentModel;
    
    public function __construct() {
        $this->consultationModel = new ConsultationModel();
        $this->etudiantModel = new EtudiantModel();
        $this->medicamentModel = new MedicamentModel();
    }
    
    public function index() {
        $consultations = $this->consultationModel->getAll();
        require_once 'views/consultations/index.php';
    }
    
    public function ajouter() {
        $error = '';
        $etudiants = $this->etudiantModel->getAll();
        $medicaments = $this->medicamentModel->getAvailable();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'dateConsultation' => $_POST['dateConsultation'] ?? date('Y-m-d'),
                'motif' => $_POST['motif'] ?? '',
                'diagnostic' => $_POST['diagnostic'] ?? '',
                'traitement' => $_POST['traitement'] ?? '',
                'idEtudiant' => $_POST['idEtudiant'] ?? 0,
                'medicaments' => $_POST['medicaments'] ?? []  // Tableau des médicaments sélectionnés
            ];
            
            if (empty($data['idEtudiant']) || empty($data['motif'])) {
                $error = 'Veuillez sélectionner un étudiant et remplir le motif';
            } else {
                // Créer la consultation
                $idConsultation = $this->consultationModel->create($data);
                
                if ($idConsultation) {
                    // Traiter les médicaments sélectionnés et diminuer le stock
                    if (!empty($data['medicaments'])) {
                        foreach ($data['medicaments'] as $idMedicament => $medicament) {
                            if (isset($medicament['selected']) && $medicament['selected'] == 1) {
                                $quantite = intval($medicament['quantite'] ?? 1);
                                
                                if ($quantite > 0) {
                                    $this->medicamentModel->decreaseStock($idMedicament, $quantite);
                                }
                            }
                        }
                    }
                    
                    header('Location: ' . BASE_URL . '?controller=consultation');
                    exit;
                } else {
                    $error = 'Erreur lors de la création de la consultation';
                }
            }
        }
        
        require_once 'views/consultations/ajouter.php';
    }
    
    public function modifier() {
        $id = $_GET['id'] ?? 0;
        $consultation = $this->consultationModel->getById($id);
        $etudiants = $this->etudiantModel->getAll();
        $error = '';
        
        if (!$consultation) {
            header('Location: ' . BASE_URL . '?controller=consultation');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'dateConsultation' => $_POST['dateConsultation'] ?? '',
                'motif' => $_POST['motif'] ?? '',
                'diagnostic' => $_POST['diagnostic'] ?? '',
                'traitement' => $_POST['traitement'] ?? ''
            ];
            
            if ($this->consultationModel->update($id, $data)) {
                header('Location: ' . BASE_URL . '?controller=consultation');
                exit;
            } else {
                $error = 'Erreur lors de la modification';
            }
        }
        
        require_once 'views/consultations/modifier.php';
    }
    
    public function supprimer() {
        $id = $_GET['id'] ?? 0;
        
        if ($id && $this->consultationModel->delete($id)) {
            header('Location: ' . BASE_URL . '?controller=consultation');
            exit;
        }
        
        header('Location: ' . BASE_URL . '?controller=consultation');
        exit;
    }
    
    public function historique() {
        $idEtudiant = $_GET['id'] ?? 0;
        $etudiant = $this->etudiantModel->getById($idEtudiant);
        $consultations = $this->consultationModel->getByEtudiant($idEtudiant);
        
        require_once 'views/consultations/historique.php';
    }
}
