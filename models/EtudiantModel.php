    <?php
    require_once 'config/db.php';

    class EtudiantModel {
        private $pdo;
        
        public function __construct() {
            $this->pdo = $GLOBALS['pdo'];
        }
        
        public function getAll() {
            $stmt = $this->pdo->query("
                SELECT e.*, i.nom as infirmiere_nom, i.prenom as infirmiere_prenom 
                FROM etudiant e 
                LEFT JOIN infirmiere i ON e.idInfirmiere = i.idInfirmiere 
                ORDER BY e.nom, e.prenom
            ");
            return $stmt->fetchAll();
        }
        
        public function getById($id) {
            $stmt = $this->pdo->prepare("SELECT * FROM etudiant WHERE idEtudiant = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        }
        
        public function search($keyword) {
            $stmt = $this->pdo->prepare("
                SELECT * FROM etudiant 
                WHERE nom LIKE ? OR prenom LIKE ? OR matricule LIKE ? 
                ORDER BY nom, prenom
            ");
            $keyword = "%$keyword%";
            $stmt->execute([$keyword, $keyword, $keyword]);
            return $stmt->fetchAll();
        }
        
        public function create($data) {
            $stmt = $this->pdo->prepare("INSERT INTO etudiant (matricule, nom, prenom, dateNaiss, sexe, classe, contact, adresse, idInfirmiere) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            return $stmt->execute([
                $data['matricule'],
                $data['nom'],
                $data['prenom'],
                $data['dateNaiss'],
                $data['sexe'],
                $data['classe'],
                $data['contact'],
                $data['adresse'],
                $_SESSION['infirmiere']['idInfirmiere'] ?? null
            ]);
        }
        
        public function update($id, $data) {
            $stmt = $this->pdo->prepare("UPDATE etudiant SET matricule=?, nom=?, prenom=?, dateNaiss=?, sexe=?, classe=?, contact=?, adresse=? WHERE idEtudiant=?");
            return $stmt->execute([
                $data['matricule'],
                $data['nom'],
                $data['prenom'],
                $data['dateNaiss'],
                $data['sexe'],
                $data['classe'],
                $data['contact'],
                $data['adresse'],
                $id
            ]);
        }
        
        public function delete($id) {
            $stmt = $this->pdo->prepare("DELETE FROM etudiant WHERE idEtudiant = ?");
            return $stmt->execute([$id]);
        }
        
        public function getCount() {
            $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM etudiant");
            return $stmt->fetch()['total'];
        }
        
        public function getByClasse($classe) {
            $stmt = $this->pdo->prepare("SELECT * FROM etudiant WHERE classe = ? ORDER BY nom, prenom");
            $stmt->execute([$classe]);
            return $stmt->fetchAll();
        }
        
        public function getClasses() {
            $stmt = $this->pdo->query("SELECT DISTINCT classe FROM etudiant ORDER BY classe");
            return $stmt->fetchAll();
        }
    }
