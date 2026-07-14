<?php
require_once 'models/Inscription.php';
require_once 'models/Note.php';
require_once 'models/Etudiant.php';
require_once 'models/Cours.php';

class InscriptionController {
    private $inscription;
    private $note;
    private $etudiant;
    private $cours;

    public function __construct() {
        $this->inscription = new Inscription();
        $this->note = new Note();
        $this->etudiant = new Etudiant();
        $this->cours = new Cours();
    }

    // Afficher toutes les inscriptions
    public function index() {
        include 'views/layouts/header.php';
        
        $stmt = $this->inscription->read();
        $inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $total = $this->inscription->count();
        ?>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="bi bi-pencil-square"></i> Gestion des Inscriptions</h4>
                            <a href="index.php?controller=inscriptions&action=create" class="btn btn-light">
                                <i class="bi bi-plus-circle"></i> Nouvelle Inscription
                            </a>
                        </div>
                        <div class="card-body">
                            <?php if(isset($_GET['success'])): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    Opération effectuée avec succès !
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if(isset($_GET['error'])): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    Une erreur s'est produite !
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Étudiant</th>
                                            <th>Cours</th>
                                            <th>Année</th>
                                            <th>TP</th>
                                            <th>Examen</th>
                                            <th>Finale</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($inscriptions)): ?>
                                            <tr>
                                                <td colspan="9" class="text-center">Aucune inscription enregistrée</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach($inscriptions as $inscription): ?>
                                            <tr>
                                                <td><?php echo $inscription['id']; ?></td>
                                                <td><?php echo $inscription['etudiant_prenom'] . ' ' . $inscription['etudiant_nom']; ?></td>
                                                <td><?php echo $inscription['cours_intitule']; ?></td>
                                                <td><?php echo $inscription['annee_academique']; ?></td>
                                                <td><?php echo $inscription['note_tp'] ?? '-'; ?></td>
                                                <td><?php echo $inscription['note_examen'] ?? '-'; ?></td>
                                                <td>
                                                    <strong>
                                                        <?php echo $inscription['note_finale'] ?? '-'; ?>
                                                    </strong>
                                                </td>
                                                <td>
                                                    <?php if($inscription['reussi'] === null): ?>
                                                        <span class="badge bg-secondary">Non évalué</span>
                                                    <?php elseif($inscription['reussi']): ?>
                                                        <span class="badge bg-success">✅ Réussi</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">❌ Échoué</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="index.php?controller=inscriptions&action=notes&id=<?php echo $inscription['id']; ?>" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="bi bi-pencil-square"></i> Notes
                                                    </a>
                                                    <a href="index.php?controller=inscriptions&action=delete&id=<?php echo $inscription['id']; ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette inscription ?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="mt-3">
                                <span class="badge bg-primary">Total: <?php echo $total; ?> inscription(s)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    // Afficher le formulaire de création d'inscription
    public function create() {
        include 'views/layouts/header.php';
        
        $stmt_etudiants = $this->etudiant->read();
        $etudiants = $stmt_etudiants->fetchAll(PDO::FETCH_ASSOC);
        
        $stmt_cours = $this->cours->read();
        $cours = $stmt_cours->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="bi bi-plus-circle"></i> Nouvelle Inscription</h4>
                        </div>
                        <div class="card-body">
                            <?php if(isset($_GET['error'])): ?>
                                <div class="alert alert-danger">Une erreur s'est produite. L'étudiant est peut-être déjà inscrit à ce cours pour cette année.</div>
                            <?php endif; ?>
                            
                            <form action="index.php?controller=inscriptions&action=store" method="POST">
                                <div class="mb-3">
                                    <label for="etudiant_matricule" class="form-label">Étudiant *</label>
                                    <select class="form-select" id="etudiant_matricule" name="etudiant_matricule" required>
                                        <option value="">Sélectionnez un étudiant</option>
                                        <?php foreach($etudiants as $etudiant): ?>
                                            <option value="<?php echo $etudiant['matricule']; ?>">
                                                <?php echo $etudiant['matricule'] . ' - ' . $etudiant['prenom'] . ' ' . $etudiant['nom']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="cours_code" class="form-label">Cours *</label>
                                    <select class="form-select" id="cours_code" name="cours_code" required>
                                        <option value="">Sélectionnez un cours</option>
                                        <?php foreach($cours as $cours_item): ?>
                                            <option value="<?php echo $cours_item['code']; ?>">
                                                <?php echo $cours_item['code'] . ' - ' . $cours_item['intitule'] . ' (' . $cours_item['niveau'] . ')'; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="annee_academique" class="form-label">Année académique *</label>
                                    <input type="text" class="form-control" id="annee_academique" name="annee_academique" 
                                           value="<?php echo date('Y') . '-' . (date('Y')+1); ?>" required>
                                    <small class="text-muted">Format: 2024-2025</small>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="index.php?controller=inscriptions" class="btn btn-secondary me-md-2">
                                        <i class="bi bi-arrow-left"></i> Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save"></i> Enregistrer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    // Enregistrer une nouvelle inscription
    public function store() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->inscription->etudiant_matricule = $_POST['etudiant_matricule'];
            $this->inscription->cours_code = $_POST['cours_code'];
            $this->inscription->annee_academique = $_POST['annee_academique'];

            if($this->inscription->create()) {
                header("Location: index.php?controller=inscriptions&action=index&success=1");
            } else {
                header("Location: index.php?controller=inscriptions&action=create&error=1");
            }
        }
    }

    // Gérer les notes d'une inscription
    public function notes() {
        include 'views/layouts/header.php';
        
        if(isset($_GET['id'])) {
            $this->inscription->id = $_GET['id'];
            $inscription = $this->inscription->readOne();
            
            $note = $this->note->readByInscription($inscription['id']);
            ?>
            <div class="container mt-4">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="bi bi-pencil-square"></i> Saisie des Notes</h4>
                            </div>
                            <div class="card-body">
                                <h5><?php echo $inscription['etudiant_prenom'] . ' ' . $inscription['etudiant_nom']; ?></h5>
                                <p><strong>Cours:</strong> <?php echo $inscription['cours_intitule']; ?></p>
                                <p><strong>Année:</strong> <?php echo $inscription['annee_academique']; ?></p>
                                <hr>
                                
                                <?php if(isset($_GET['error'])): ?>
                                    <div class="alert alert-danger">Une erreur s'est produite lors de l'enregistrement des notes.</div>
                                <?php endif; ?>
                                
                                <form action="index.php?controller=inscriptions&action=updateNotes" method="POST">
                                    <input type="hidden" name="inscription_id" value="<?php echo $inscription['id']; ?>">
                                    
                                    <div class="mb-3">
                                        <label for="note_tp" class="form-label">Note TP (0-20)</label>
                                        <input type="number" class="form-control" id="note_tp" name="note_tp" 
                                               step="0.01" min="0" max="20"
                                               value="<?php echo $note['note_tp'] ?? ''; ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="note_examen" class="form-label">Note Examen (0-20)</label>
                                        <input type="number" class="form-control" id="note_examen" name="note_examen" 
                                               step="0.01" min="0" max="20"
                                               value="<?php echo $note['note_examen'] ?? ''; ?>">
                                    </div>
                                    
                                    <?php if(isset($note['note_finale'])): ?>
                                        <div class="alert alert-info">
                                            <strong>Note finale calculée :</strong> <?php echo number_format($note['note_finale'], 2); ?>/20
                                            <br>
                                            <strong>Statut :</strong> 
                                            <?php if($note['reussi']): ?>
                                                <span class="badge bg-success">✅ Réussi</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">❌ Échoué</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <a href="index.php?controller=inscriptions" class="btn btn-secondary me-md-2">
                                            <i class="bi bi-arrow-left"></i> Annuler
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Enregistrer les notes
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    }

    // Mettre à jour les notes
    public function updateNotes() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->note->inscription_id = $_POST['inscription_id'];
            $this->note->note_tp = $_POST['note_tp'] ?: null;
            $this->note->note_examen = $_POST['note_examen'] ?: null;

            if($this->note->save()) {
                header("Location: index.php?controller=inscriptions&action=index&success=1");
            } else {
                header("Location: index.php?controller=inscriptions&action=notes&id=".$_POST['inscription_id']."&error=1");
            }
        }
    }

    // Supprimer une inscription
    public function delete() {
        if(isset($_GET['id'])) {
            $this->inscription->id = $_GET['id'];
            if($this->inscription->delete()) {
                header("Location: index.php?controller=inscriptions&action=index&success=1");
            } else {
                header("Location: index.php?controller=inscriptions&action=index&error=1");
            }
        }
    }
}

?>
