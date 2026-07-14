<?php
require_once 'config/database.php';

class Cours {
    private $conn;
    private $table = 'cours';

    public $code;
    public $intitule;
    public $credits;
    public $niveau;
    public $professeur_matricule;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Récupérer tous les cours avec leur professeur
    public function read() {
        $query = "SELECT c.*, p.nom as professeur_nom, p.prenom as professeur_prenom,
                         p.matricule as professeur_matricule, d.nom as departement_nom
                  FROM " . $this->table . " c
                  LEFT JOIN professeurs p ON c.professeur_matricule = p.matricule
                  LEFT JOIN departements d ON p.departement_code = d.code
                  ORDER BY c.niveau, c.intitule";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer les cours par niveau
    public function readByNiveau($niveau) {
        $query = "SELECT c.*, p.nom as professeur_nom, p.prenom as professeur_prenom
                  FROM " . $this->table . " c
                  LEFT JOIN professeurs p ON c.professeur_matricule = p.matricule
                  WHERE c.niveau = :niveau
                  ORDER BY c.intitule";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':niveau', $niveau);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer les cours d'un professeur
    public function readByProfesseur($professeur_matricule) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE professeur_matricule = :professeur_matricule 
                  ORDER BY intitule";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':professeur_matricule', $professeur_matricule);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer un cours par son code
    public function readOne() {
        $query = "SELECT c.*, p.nom as professeur_nom, p.prenom as professeur_prenom,
                         p.matricule as professeur_matricule
                  FROM " . $this->table . " c
                  LEFT JOIN professeurs p ON c.professeur_matricule = p.matricule
                  WHERE c.code = :code";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':code', $this->code);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Créer un cours
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  SET code=:code, intitule=:intitule, credits=:credits, 
                      niveau=:niveau, professeur_matricule=:professeur_matricule";
        $stmt = $this->conn->prepare($query);
        
        $this->code = htmlspecialchars(strip_tags($this->code));
        $this->intitule = htmlspecialchars(strip_tags($this->intitule));
        $this->credits = htmlspecialchars(strip_tags($this->credits));
        $this->niveau = htmlspecialchars(strip_tags($this->niveau));
        $this->professeur_matricule = htmlspecialchars(strip_tags($this->professeur_matricule));

        $stmt->bindParam(':code', $this->code);
        $stmt->bindParam(':intitule', $this->intitule);
        $stmt->bindParam(':credits', $this->credits);
        $stmt->bindParam(':niveau', $this->niveau);
        $stmt->bindParam(':professeur_matricule', $this->professeur_matricule);

        return $stmt->execute();
    }

    // Mettre à jour un cours
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET intitule=:intitule, credits=:credits, 
                      niveau=:niveau, professeur_matricule=:professeur_matricule 
                  WHERE code=:code";
        $stmt = $this->conn->prepare($query);
        
        $this->code = htmlspecialchars(strip_tags($this->code));
        $this->intitule = htmlspecialchars(strip_tags($this->intitule));
        $this->credits = htmlspecialchars(strip_tags($this->credits));
        $this->niveau = htmlspecialchars(strip_tags($this->niveau));
        $this->professeur_matricule = htmlspecialchars(strip_tags($this->professeur_matricule));

        $stmt->bindParam(':code', $this->code);
        $stmt->bindParam(':intitule', $this->intitule);
        $stmt->bindParam(':credits', $this->credits);
        $stmt->bindParam(':niveau', $this->niveau);
        $stmt->bindParam(':professeur_matricule', $this->professeur_matricule);

        return $stmt->execute();
    }

    // Supprimer un cours
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE code = :code";
        $stmt = $this->conn->prepare($query);
        $this->code = htmlspecialchars(strip_tags($this->code));
        $stmt->bindParam(':code', $this->code);
        return $stmt->execute();
    }

    // Compter le nombre de cours
    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Compter les cours par niveau
    public function countByNiveau($niveau) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " 
                  WHERE niveau = :niveau";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':niveau', $niveau);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>