<?php
require_once 'config/database.php';

class Etudiant {
    private $conn;
    private $table = 'etudiants';

    public $matricule;
    public $nom;
    public $prenom;
    public $date_naissance;
    public $sexe;
    public $adresse;
    public $departement_code;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Récupérer tous les étudiants avec leur département
    public function read() {
        $query = "SELECT e.*, d.nom as departement_nom, d.code as departement_code 
                  FROM " . $this->table . " e
                  LEFT JOIN departements d ON e.departement_code = d.code
                  ORDER BY e.nom";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer les étudiants d'un département
    public function readByDepartement($departement_code) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE departement_code = :departement_code 
                  ORDER BY nom";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':departement_code', $departement_code);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer un étudiant par son matricule
    public function readOne() {
        $query = "SELECT e.*, d.nom as departement_nom 
                  FROM " . $this->table . " e
                  LEFT JOIN departements d ON e.departement_code = d.code
                  WHERE e.matricule = :matricule";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':matricule', $this->matricule);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Créer un étudiant
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  SET matricule=:matricule, nom=:nom, prenom=:prenom, 
                      date_naissance=:date_naissance, sexe=:sexe, 
                      adresse=:adresse, departement_code=:departement_code";
        $stmt = $this->conn->prepare($query);
        
        $this->matricule = htmlspecialchars(strip_tags($this->matricule));
        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->prenom = htmlspecialchars(strip_tags($this->prenom));
        $this->date_naissance = htmlspecialchars(strip_tags($this->date_naissance));
        $this->sexe = htmlspecialchars(strip_tags($this->sexe));
        $this->adresse = htmlspecialchars(strip_tags($this->adresse));
        $this->departement_code = htmlspecialchars(strip_tags($this->departement_code));

        $stmt->bindParam(':matricule', $this->matricule);
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':prenom', $this->prenom);
        $stmt->bindParam(':date_naissance', $this->date_naissance);
        $stmt->bindParam(':sexe', $this->sexe);
        $stmt->bindParam(':adresse', $this->adresse);
        $stmt->bindParam(':departement_code', $this->departement_code);

        return $stmt->execute();
    }

    // Mettre à jour un étudiant
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET nom=:nom, prenom=:prenom, date_naissance=:date_naissance, 
                      sexe=:sexe, adresse=:adresse, departement_code=:departement_code 
                  WHERE matricule=:matricule";
        $stmt = $this->conn->prepare($query);
        
        $this->matricule = htmlspecialchars(strip_tags($this->matricule));
        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->prenom = htmlspecialchars(strip_tags($this->prenom));
        $this->date_naissance = htmlspecialchars(strip_tags($this->date_naissance));
        $this->sexe = htmlspecialchars(strip_tags($this->sexe));
        $this->adresse = htmlspecialchars(strip_tags($this->adresse));
        $this->departement_code = htmlspecialchars(strip_tags($this->departement_code));

        $stmt->bindParam(':matricule', $this->matricule);
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':prenom', $this->prenom);
        $stmt->bindParam(':date_naissance', $this->date_naissance);
        $stmt->bindParam(':sexe', $this->sexe);
        $stmt->bindParam(':adresse', $this->adresse);
        $stmt->bindParam(':departement_code', $this->departement_code);

        return $stmt->execute();
    }

    // Supprimer un étudiant
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE matricule = :matricule";
        $stmt = $this->conn->prepare($query);
        $this->matricule = htmlspecialchars(strip_tags($this->matricule));
        $stmt->bindParam(':matricule', $this->matricule);
        return $stmt->execute();
    }

    // Compter le nombre d'étudiants
    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>