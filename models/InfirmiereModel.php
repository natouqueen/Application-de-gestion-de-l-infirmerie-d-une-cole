<?php
require_once 'config/db.php';

class InfirmiereModel {
    private $pdo;
    
    public function __construct() {
        $this->pdo = $GLOBALS['pdo'];
    }
    
    public function login($contact, $mot_de_passe) {
        $stmt = $this->pdo->prepare("SELECT * FROM infirmiere WHERE contact = ?");
        $stmt->execute([$contact]);
        $infirmiere = $stmt->fetch();
        
        if ($infirmiere && password_verify($mot_de_passe, $infirmiere['mot_de_passe'])) {
            return $infirmiere;
        }
        return false;
    }
    
    // Connexion par nom
    public function loginByName($nom, $mot_de_passe) {
        $stmt = $this->pdo->prepare("SELECT * FROM infirmiere WHERE nom = ?");
        $stmt->execute([$nom]);
        $infirmiere = $stmt->fetch();
        
        if ($infirmiere) {
            // D'abord vérifier en texte brut (plus simple)
            if ($mot_de_passe === $infirmiere['mot_de_passe']) {
                return $infirmiere;
            }
            // Ensuite vérifier si hashé
            if (password_verify($mot_de_passe, $infirmiere['mot_de_passe'])) {
                return $infirmiere;
            }
        }
        return false;
    }
    
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM infirmiere ORDER BY nom, prenom");
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM infirmiere WHERE idInfirmiere = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO infirmiere (nom, prenom, sexe, contact, adresse, mot_de_passe) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['sexe'],
            $data['contact'],
            $data['adresse'],
            password_hash($data['mot_de_passe'], PASSWORD_DEFAULT)
        ]);
    }
    
    public function update($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE infirmiere SET nom=?, prenom=?, sexe=?, contact=?, adresse=? WHERE idInfirmiere=?");
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['sexe'],
            $data['contact'],
            $data['adresse'],
            $id
        ]);
    }
    
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM infirmiere WHERE idInfirmiere = ?");
        return $stmt->execute([$id]);
    }
}
