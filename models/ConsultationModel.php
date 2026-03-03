<?php
require_once 'config/db.php';

class ConsultationModel {
    private $pdo;
    
    public function __construct() {
        $this->pdo = $GLOBALS['pdo'];
    }
    
    public function getAll() {
        $stmt = $this->pdo->query("
            SELECT c.*, e.nom as etudiant_nom, e.prenom as etudiant_prenom, e.matricule,
                   i.nom as infirmiere_nom, i.prenom as infirmiere_prenom
            FROM consultation c
            LEFT JOIN etudiant e ON c.idEtudiant = e.idEtudiant
            LEFT JOIN infirmiere i ON c.idInfirmiere = i.idInfirmiere
            ORDER BY c.dateConsultation DESC
        ");
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->pdo->prepare("
            SELECT c.*, e.nom as etudiant_nom, e.prenom as etudiant_prenom, e.matricule,
                   i.nom as infirmiere_nom, i.prenom as infirmiere_prenom
            FROM consultation c
            LEFT JOIN etudiant e ON c.idEtudiant = e.idEtudiant
            LEFT JOIN infirmiere i ON c.idInfirmiere = i.idInfirmiere
            WHERE c.idConsultation = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getByEtudiant($idEtudiant) {
        $stmt = $this->pdo->prepare("
            SELECT c.*, e.nom as etudiant_nom, e.prenom as etudiant_prenom,
                   i.nom as infirmiere_nom, i.prenom as infirmiere_prenom
            FROM consultation c
            LEFT JOIN etudiant e ON c.idEtudiant = e.idEtudiant
            LEFT JOIN infirmiere i ON c.idInfirmiere = i.idInfirmiere
            WHERE c.idEtudiant = ?
            ORDER BY c.dateConsultation DESC
        ");
        $stmt->execute([$idEtudiant]);
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO consultation (dateConsultation, motif, diagnostic, traitement, idEtudiant, idInfirmiere) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $result = $stmt->execute([
            $data['dateConsultation'],
            $data['motif'],
            $data['diagnostic'],
            $data['traitement'],
            $data['idEtudiant'],
            $_SESSION['infirmiere']['idInfirmiere']
        ]);
        
        if ($result) {
            return $this->pdo->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE consultation 
            SET dateConsultation=?, motif=?, diagnostic=?, traitement=? 
            WHERE idConsultation=?
        ");
        return $stmt->execute([
            $data['dateConsultation'],
            $data['motif'],
            $data['diagnostic'],
            $data['traitement'],
            $id
        ]);
    }
    
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM consultation WHERE idConsultation = ?");
        return $stmt->execute([$id]);
    }
    
    public function getCount() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM consultation");
        return $stmt->fetch()['total'];
    }
    
    public function getTodayCount() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM consultation WHERE dateConsultation = CURDATE()");
        return $stmt->fetch()['total'];
    }
    
    public function getStatistiques($dateDebut = null, $dateFin = null) {
        $sql = "SELECT 
                    DATE(c.dateConsultation) as date,
                    COUNT(*) as total,
                    COUNT(DISTINCT c.idEtudiant) as eleves_diff
                FROM consultation c";
        
        $params = [];
        if ($dateDebut && $dateFin) {
            $sql .= " WHERE c.dateConsultation BETWEEN ? AND ?";
            $params = [$dateDebut, $dateFin];
        }
        
        $sql .= " GROUP BY DATE(c.dateConsultation) ORDER BY date DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
