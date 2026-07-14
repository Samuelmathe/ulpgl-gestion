<?php
require_once 'config/database.php';

class Professeur {
    private $conn;
    private $table = 'professeurs';

    public $matricule;
    public $nom;
    public $prenom;
    public $grade;
    public $email;
    public $departement_code;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Récupérer tous les professeurs avec leur département
    public function read() {
        $query = "SELECT p.*, d.nom as departement_nom, d.code as departement_code 
                  FROM " . $this->table . " p
                  LEFT JOIN departements d ON p.departement_code = d.code
                  ORDER BY p.nom";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer les professeurs d'un département
    public function readByDepartement($departement_code) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE departement_code = :departement_code 
                  ORDER BY nom";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':departement_code', $departement_code);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer un professeur par son matricule
    public function readOne() {
        $query = "SELECT p.*, d.nom as departement_nom 
                  FROM " . $this->table . " p
                  LEFT JOIN departements d ON p.departement_code = d.code
                  WHERE p.matricule = :matricule";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':matricule', $this->matricule);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Créer un professeur
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  SET matricule=:matricule, nom=:nom, prenom=:prenom, 
                      grade=:grade, email=:email, departement_code=:departement_code";
        $stmt = $this->conn->prepare($query);
        
        $this->matricule = htmlspecialchars(strip_tags($this->matricule));
        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->prenom = htmlspecialchars(strip_tags($this->prenom));
        $this->grade = htmlspecialchars(strip_tags($this->grade));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->departement_code = htmlspecialchars(strip_tags($this->departement_code));

        $stmt->bindParam(':matricule', $this->matricule);
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':prenom', $this->prenom);
        $stmt->bindParam(':grade', $this->grade);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':departement_code', $this->departement_code);

        return $stmt->execute();
    }

    // Mettre à jour un professeur
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET nom=:nom, prenom=:prenom, grade=:grade, 
                      email=:email, departement_code=:departement_code 
                  WHERE matricule=:matricule";
        $stmt = $this->conn->prepare($query);
        
        $this->matricule = htmlspecialchars(strip_tags($this->matricule));
        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->prenom = htmlspecialchars(strip_tags($this->prenom));
        $this->grade = htmlspecialchars(strip_tags($this->grade));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->departement_code = htmlspecialchars(strip_tags($this->departement_code));

        $stmt->bindParam(':matricule', $this->matricule);
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':prenom', $this->prenom);
        $stmt->bindParam(':grade', $this->grade);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':departement_code', $this->departement_code);

        return $stmt->execute();
    }

    // Supprimer un professeur
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE matricule = :matricule";
        $stmt = $this->conn->prepare($query);
        $this->matricule = htmlspecialchars(strip_tags($this->matricule));
        $stmt->bindParam(':matricule', $this->matricule);
        return $stmt->execute();
    }

    // Compter le nombre de professeurs
    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>