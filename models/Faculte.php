<?php
require_once 'config/database.php';

class Faculte {
    private $conn;
    private $table = 'facultes';

    public $code;
    public $nom;
    public $localisation;
    public $doyen_nom;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY nom";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE code = :code";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':code', $this->code);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  SET code=:code, nom=:nom, localisation=:localisation, doyen_nom=:doyen_nom";
        $stmt = $this->conn->prepare($query);
        
        $this->code = htmlspecialchars(strip_tags($this->code));
        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->localisation = htmlspecialchars(strip_tags($this->localisation));
        $this->doyen_nom = htmlspecialchars(strip_tags($this->doyen_nom));

        $stmt->bindParam(':code', $this->code);
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':localisation', $this->localisation);
        $stmt->bindParam(':doyen_nom', $this->doyen_nom);

        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET nom=:nom, localisation=:localisation, doyen_nom=:doyen_nom 
                  WHERE code=:code";
        $stmt = $this->conn->prepare($query);
        
        $this->code = htmlspecialchars(strip_tags($this->code));
        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->localisation = htmlspecialchars(strip_tags($this->localisation));
        $this->doyen_nom = htmlspecialchars(strip_tags($this->doyen_nom));

        $stmt->bindParam(':code', $this->code);
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':localisation', $this->localisation);
        $stmt->bindParam(':doyen_nom', $this->doyen_nom);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE code = :code";
        $stmt = $this->conn->prepare($query);
        $this->code = htmlspecialchars(strip_tags($this->code));
        $stmt->bindParam(':code', $this->code);
        return $stmt->execute();
    }

    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?> 
