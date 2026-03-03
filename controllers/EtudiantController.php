<?php
require_once 'models/EtudiantModel.php';

class EtudiantController {
    private $model;
    
    public function __construct() {
        $this->model = new EtudiantModel();
    }
    
    public function index() {
        $search = $_GET['search'] ?? '';
        
        if ($search) {
            $etudiants = $this->model->search($search);
        } else {
            $etudiants = $this->model->getAll();
        }
        
        require_once 'views/etudiants/index.php';
    }
    
    public function ajouter() {
        $error = '';
        $success = false;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'matricule' => $_POST['matricule'] ?? '',
                'nom' => $_POST['nom'] ?? '',
                'prenom' => $_POST['prenom'] ?? '',
                'dateNaiss' => $_POST['dateNaiss'] ?? '',
                'sexe' => $_POST['sexe'] ?? '',
                'classe' => $_POST['classe'] ?? '',
                'contact' => $_POST['contact'] ?? '',
                'adresse' => $_POST['adresse'] ?? ''
            ];
            
            if (empty($data['matricule']) || empty($data['nom']) || empty($data['prenom']) || empty($data['dateNaiss'])) {
                $error = 'Veuillez remplir les champs obligatoires';
            } else {
                if ($this->model->create($data)) {
                    $success = true;
                    header('Location: ' . BASE_URL . '?controller=etudiant');
                    exit;
                } else {
                    $error = 'Erreur lors de l\'ajout de l\'étudiant';
                }
            }
        }
        
        require_once 'views/etudiants/ajouter.php';
    }
    
    public function modifier() {
        $id = $_GET['id'] ?? 0;
        $etudiant = $this->model->getById($id);
        $error = '';
        
        if (!$etudiant) {
            header('Location: ' . BASE_URL . '?controller=etudiant');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'matricule' => $_POST['matricule'] ?? '',
                'nom' => $_POST['nom'] ?? '',
                'prenom' => $_POST['prenom'] ?? '',
                'dateNaiss' => $_POST['dateNaiss'] ?? '',
                'sexe' => $_POST['sexe'] ?? '',
                'classe' => $_POST['classe'] ?? '',
                'contact' => $_POST['contact'] ?? '',
                'adresse' => $_POST['adresse'] ?? ''
            ];
            
            if ($this->model->update($id, $data)) {
                header('Location: ' . BASE_URL . '?controller=etudiant');
                exit;
            } else {
                $error = 'Erreur lors de la modification';
            }
        }
        
        require_once 'views/etudiants/modifier.php';
    }
    
    public function supprimer() {
        $id = $_GET['id'] ?? 0;
        
        if ($id && $this->model->delete($id)) {
            header('Location: ' . BASE_URL . '?controller=etudiant');
            exit;
        }
        
        header('Location: ' . BASE_URL . '?controller=etudiant');
        exit;
    }
}
