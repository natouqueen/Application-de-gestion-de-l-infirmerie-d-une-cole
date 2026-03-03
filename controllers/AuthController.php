<?php
require_once 'models/InfirmiereModel.php';

class AuthController {
    private $model;
    
    public function __construct() {
        $this->model = new InfirmiereModel();
    }
    
    public function login() {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = $_POST['nom'] ?? '';
            $mot_de_passe = $_POST['mot_de_passe'] ?? '';
            
            if (empty($nom) || empty($mot_de_passe)) {
                $error = 'Veuillez remplir tous les champs';
            } else {
                $infirmiere = $this->model->loginByName($nom, $mot_de_passe);
                
                if ($infirmiere) {
                    $_SESSION['infirmiere'] = $infirmiere;
                    $_SESSION['logged_in'] = true;
                    header('Location: ' . BASE_URL . '?controller=dashboard');
                    exit;
                } else {
                    $error = 'Nom ou mot de passe incorrect';
                }
            }
        }
        
        require_once 'views/auth/login.php';
    }
    
    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . '?controller=auth&action=login');
        exit;
    }
    
    public function checkAuth() {
        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header('Location: ' . BASE_URL . '?controller=auth&action=login');
            exit;
        }
    }
}
