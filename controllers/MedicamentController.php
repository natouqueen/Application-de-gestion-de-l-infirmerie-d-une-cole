<?php
require_once 'models/MedicamentModel.php';

class MedicamentController {
    private $model;
    
    public function __construct() {
        $this->model = new MedicamentModel();
    }
    
    public function index() {
        $medicaments = $this->model->getAll();
        $stock_stats = $this->model->getStatistiquesStock();
        $low_stock = $this->model->getLowStock();
        $expiring_soon = $this->model->getExpiringSoon();
        $expired = $this->model->getExpired();
        
        require_once 'views/medicaments/index.php';
    }
    
    public function ajouter() {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nomMedicament' => $_POST['nomMedicament'] ?? '',
                'nomMolecule' => $_POST['nomMolecule'] ?? '',
                'stockDisponible' => intval($_POST['stockDisponible'] ?? 0),
                'datePeremption' => $_POST['datePeremption'] ?? ''
            ];
            
            if (empty($data['nomMedicament']) || $data['stockDisponible'] < 0) {
                $error = 'Veuillez remplir les champs obligatoires';
            } else {
                if ($this->model->create($data)) {
                    header('Location: ' . BASE_URL . '?controller=medicament');
                    exit;
                } else {
                    $error = 'Erreur lors de l\'ajout du médicament';
                }
            }
        }
        
        require_once 'views/medicaments/ajouter.php';
    }
    
    public function modifier() {
        $id = $_GET['id'] ?? 0;
        $medicament = $this->model->getById($id);
        $error = '';
        
        if (!$medicament) {
            header('Location: ' . BASE_URL . '?controller=medicament');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nomMedicament' => $_POST['nomMedicament'] ?? '',
                'nomMolecule' => $_POST['nomMolecule'] ?? '',
                'stockDisponible' => intval($_POST['stockDisponible'] ?? 0),
                'datePeremption' => $_POST['datePeremption'] ?? ''
            ];
            
            if ($this->model->update($id, $data)) {
                header('Location: ' . BASE_URL . '?controller=medicament');
                exit;
            } else {
                $error = 'Erreur lors de la modification';
            }
        }
        
        require_once 'views/medicaments/modifier.php';
    }
    
    public function reapprovisionner() {
        $id = $_GET['id'] ?? 0;
        $medicament = $this->model->getById($id);
        $error = '';
        
        if (!$medicament) {
            header('Location: ' . BASE_URL . '?controller=medicament');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $quantite = intval($_POST['quantite'] ?? 0);
            
            if ($quantite > 0) {
                $this->model->increaseStock($id, $quantite);
                header('Location: ' . BASE_URL . '?controller=medicament');
                exit;
            } else {
                $error = 'Veuillez entrer une quantité valide';
            }
        }
        
        require_once 'views/medicaments/reapprovisionner.php';
    }
    
    public function supprimer() {
        $id = $_GET['id'] ?? 0;
        
        if ($id && $this->model->delete($id)) {
            header('Location: ' . BASE_URL . '?controller=medicament');
            exit;
        }
        
        header('Location: ' . BASE_URL . '?controller=medicament');
        exit;
    }
}
