<?php
require_once 'config/database.php';

class Note {
    private $conn;
    private $table = 'notes';

    public $id;
    public $inscription_id;
    public $note_tp;
    public $note_examen;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Récupérer les notes d'une inscription
    public function readByInscription($inscription_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE inscription_id = :inscription_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':inscription_id', $inscription_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Créer ou mettre à jour les notes
    public function save() {
        // Vérifier si les notes existent déjà
        $existing = $this->readByInscription($this->inscription_id);
        
        if($existing) {
            // Mettre à jour
            $query = "UPDATE " . $this->table . " 
                      SET note_tp = :note_tp, note_examen = :note_examen 
                      WHERE inscription_id = :inscription_id";
        } else {
            // Créer
            $query = "INSERT INTO " . $this->table . " 
                      SET inscription_id = :inscription_id, 
                          note_tp = :note_tp, 
                          note_examen = :note_examen";
        }
        
        $stmt = $this->conn->prepare($query);
        
        $this->inscription_id = htmlspecialchars(strip_tags($this->inscription_id));
        $this->note_tp = htmlspecialchars(strip_tags($this->note_tp));
        $this->note_examen = htmlspecialchars(strip_tags($this->note_examen));

        $stmt->bindParam(':inscription_id', $this->inscription_id);
        $stmt->bindParam(':note_tp', $this->note_tp);
        $stmt->bindParam(':note_examen', $this->note_examen);

        return $stmt->execute();
    }
}
?>