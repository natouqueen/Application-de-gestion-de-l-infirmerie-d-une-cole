<?php
require_once 'config/db.php';

class MedicamentModel {
    private $pdo;
    
    public function __construct() {
        $this->pdo = $GLOBALS['pdo'];
    }
    
    public function getAll() {
        $stmt = $this->pdo->query("
            SELECT m.*, i.nom as infirmiere_nom, i.prenom as infirmiere_prenom 
            FROM medicament m 
            LEFT JOIN infirmiere i ON m.idInfirmiere = i.idInfirmiere 
            ORDER BY m.nomMedicament
        ");
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM medicament WHERE idMedicament = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getAvailable() {
        $stmt = $this->pdo->query("
            SELECT * FROM medicament 
            WHERE stockDisponible > 0 
            ORDER BY nomMedicament
        ");
        return $stmt->fetchAll();
    }
    
    public function getLowStock($seuil = 10) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM medicament 
            WHERE stockDisponible <= ? 
            ORDER BY stockDisponible
        ");
        $stmt->execute([$seuil]);
        return $stmt->fetchAll();
    }
    
    public function getExpired() {
        $stmt = $this->pdo->query("
            SELECT * FROM medicament 
            WHERE datePeremption < CURDATE() 
            ORDER BY datePeremption
        ");
        return $stmt->fetchAll();
    }
    
    public function getExpiringSoon($jours = 30) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM medicament 
            WHERE datePeremption BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
            AND stockDisponible > 0
            ORDER BY datePeremption
        ");
        $stmt->execute([$jours]);
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO medicament (nomMedicament, nomMolecule, stockDisponible, datePeremption, idInfirmiere) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['nomMedicament'],
            $data['nomMolecule'],
            $data['stockDisponible'],
            $data['datePeremption'],
            $_SESSION['infirmiere']['idInfirmiere'] ?? null
        ]);
    }
    
    public function update($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE medicament 
            SET nomMedicament=?, nomMolecule=?, stockDisponible=?, datePeremption=? 
            WHERE idMedicament=?
        ");
        return $stmt->execute([
            $data['nomMedicament'],
            $data['nomMolecule'],
            $data['stockDisponible'],
            $data['datePeremption'],
            $id
        ]);
    }
    
    // Diminue le stock après une prescription
    public function decreaseStock($idMedicament, $quantite) {
        $stmt = $this->pdo->prepare("
            UPDATE medicament 
            SET stockDisponible = GREATEST(stockDisponible - ?, 0) 
            WHERE idMedicament = ?
        ");
        return $stmt->execute([$quantite, $idMedicament]);
    }
    
    // Augmente le stock (réapprovisionnement)
    public function increaseStock($idMedicament, $quantite) {
        $stmt = $this->pdo->prepare("
            UPDATE medicament 
            SET stockDisponible = stockDisponible + ? 
            WHERE idMedicament = ?
        ");
        return $stmt->execute([$quantite, $idMedicament]);
    }
    
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM medicament WHERE idMedicament = ?");
        return $stmt->execute([$id]);
    }
    
    public function getCount() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM medicament");
        return $stmt->fetch()['total'];
    }
    
    public function getTotalStock() {
        $stmt = $this->pdo->query("SELECT SUM(stockDisponible) as total FROM medicament");
        return $stmt->fetch()['total'] ?? 0;
    }
    
    public function getStatistiquesStock() {
        $stmt = $this->pdo->query("
            SELECT 
                COUNT(*) as total_medicaments,
                SUM(stockDisponible) as total_unites,
                SUM(CASE WHEN stockDisponible <= 10 THEN 1 ELSE 0 END) as faible_stock,
                SUM(CASE WHEN datePeremption < CURDATE() THEN 1 ELSE 0 END) as expires,
                SUM(CASE WHEN datePeremption BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) THEN 1 ELSE 0 END) as expire_bientot
            FROM medicament
        ");
        return $stmt->fetch();
    }
}
