<?php
require_once 'config/database.php';

class Departement {
    private $conn;
    private $table = 'departements';

    public $code;
    public $nom;
    public $chef_nom;
    public $faculte_code;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Récupérer tous les départements avec leur faculté
    public function read() {
        $query = "SELECT d.*, f.nom as faculte_nom 
                  FROM " . $this->table . " d
                  LEFT JOIN facultes f ON d.faculte_code = f.code
                  ORDER BY d.nom";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer les départements d'une faculté
    public function readByFaculte($faculte_code) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE faculte_code = :faculte_code 
                  ORDER BY nom";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':faculte_code', $faculte_code);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer un département par son code
    public function readOne() {
        $query = "SELECT d.*, f.nom as faculte_nom 
                  FROM " . $this->table . " d
                  LEFT JOIN facultes f ON d.faculte_code = f.code
                  WHERE d.code = :code";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':code', $this->code);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Créer un département
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  SET code=:code, nom=:nom, chef_nom=:chef_nom, faculte_code=:faculte_code";
        $stmt = $this->conn->prepare($query);
        
        $this->code = htmlspecialchars(strip_tags($this->code));
        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->chef_nom = htmlspecialchars(strip_tags($this->chef_nom));
        $this->faculte_code = htmlspecialchars(strip_tags($this->faculte_code));

        $stmt->bindParam(':code', $this->code);
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':chef_nom', $this->chef_nom);
        $stmt->bindParam(':faculte_code', $this->faculte_code);

        return $stmt->execute();
    }

    // Mettre à jour un département
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET nom=:nom, chef_nom=:chef_nom, faculte_code=:faculte_code 
                  WHERE code=:code";
        $stmt = $this->conn->prepare($query);
        
        $this->code = htmlspecialchars(strip_tags($this->code));
        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->chef_nom = htmlspecialchars(strip_tags($this->chef_nom));
        $this->faculte_code = htmlspecialchars(strip_tags($this->faculte_code));

        $stmt->bindParam(':code', $this->code);
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':chef_nom', $this->chef_nom);
        $stmt->bindParam(':faculte_code', $this->faculte_code);

        return $stmt->execute();
    }

    // Supprimer un département
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE code = :code";
        $stmt = $this->conn->prepare($query);
        $this->code = htmlspecialchars(strip_tags($this->code));
        $stmt->bindParam(':code', $this->code);
        return $stmt->execute();
    }

    // Compter le nombre de départements
    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Compter les départements par faculté
    public function countByFaculte($faculte_code) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " 
                  WHERE faculte_code = :faculte_code";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':faculte_code', $faculte_code);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>