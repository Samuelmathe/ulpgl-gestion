<?php
require_once 'config/database.php';

class Inscription {
    private $conn;
    private $table = 'inscriptions';

    public $id;
    public $etudiant_matricule;
    public $cours_code;
    public $annee_academique;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Récupérer toutes les inscriptions avec détails
    public function read() {
        $query = "SELECT i.*, 
                         e.nom as etudiant_nom, e.prenom as etudiant_prenom,
                         c.intitule as cours_intitule,
                         n.note_tp, n.note_examen, n.note_finale, n.reussi
                  FROM " . $this->table . " i
                  LEFT JOIN etudiants e ON i.etudiant_matricule = e.matricule
                  LEFT JOIN cours c ON i.cours_code = c.code
                  LEFT JOIN notes n ON i.id = n.inscription_id
                  ORDER BY i.annee_academique DESC, e.nom";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer les inscriptions d'un étudiant
    public function readByEtudiant($matricule) {
        $query = "SELECT i.*, 
                         c.intitule as cours_intitule, c.code as cours_code, c.credits,
                         n.note_tp, n.note_examen, n.note_finale, n.reussi
                  FROM " . $this->table . " i
                  LEFT JOIN cours c ON i.cours_code = c.code
                  LEFT JOIN notes n ON i.id = n.inscription_id
                  WHERE i.etudiant_matricule = :matricule
                  ORDER BY i.annee_academique DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':matricule', $matricule);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer les étudiants inscrits à un cours
    public function readByCours($cours_code) {
        $query = "SELECT i.*, 
                         e.nom as etudiant_nom, e.prenom as etudiant_prenom,
                         n.note_tp, n.note_examen, n.note_finale, n.reussi
                  FROM " . $this->table . " i
                  LEFT JOIN etudiants e ON i.etudiant_matricule = e.matricule
                  LEFT JOIN notes n ON i.id = n.inscription_id
                  WHERE i.cours_code = :cours_code
                  ORDER BY e.nom";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cours_code', $cours_code);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer une inscription par ID
    public function readOne() {
        $query = "SELECT i.*, 
                         e.nom as etudiant_nom, e.prenom as etudiant_prenom,
                         c.intitule as cours_intitule,
                         n.note_tp, n.note_examen, n.note_finale, n.reussi
                  FROM " . $this->table . " i
                  LEFT JOIN etudiants e ON i.etudiant_matricule = e.matricule
                  LEFT JOIN cours c ON i.cours_code = c.code
                  LEFT JOIN notes n ON i.id = n.inscription_id
                  WHERE i.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Vérifier si un étudiant est déjà inscrit à un cours
    public function exists() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " 
                  WHERE etudiant_matricule = :etudiant_matricule 
                  AND cours_code = :cours_code 
                  AND annee_academique = :annee_academique";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':etudiant_matricule', $this->etudiant_matricule);
        $stmt->bindParam(':cours_code', $this->cours_code);
        $stmt->bindParam(':annee_academique', $this->annee_academique);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] > 0;
    }

    // Créer une inscription
    public function create() {
        // Vérifier si l'inscription existe déjà
        if($this->exists()) {
            return false;
        }

        $query = "INSERT INTO " . $this->table . " 
                  SET etudiant_matricule=:etudiant_matricule, 
                      cours_code=:cours_code, 
                      annee_academique=:annee_academique";
        $stmt = $this->conn->prepare($query);
        
        $this->etudiant_matricule = htmlspecialchars(strip_tags($this->etudiant_matricule));
        $this->cours_code = htmlspecialchars(strip_tags($this->cours_code));
        $this->annee_academique = htmlspecialchars(strip_tags($this->annee_academique));

        $stmt->bindParam(':etudiant_matricule', $this->etudiant_matricule);
        $stmt->bindParam(':cours_code', $this->cours_code);
        $stmt->bindParam(':annee_academique', $this->annee_academique);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // Supprimer une inscription
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    // Compter le nombre d'inscriptions
    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>