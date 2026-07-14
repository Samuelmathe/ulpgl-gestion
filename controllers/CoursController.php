<?php
require_once 'models/Cours.php';
require_once 'models/Professeur.php';

class CoursController {
    private $cours;
    private $professeur;

    public function __construct() {
        $this->cours = new Cours();
        $this->professeur = new Professeur();
    }

    // Afficher la liste des cours
    public function index() {
        include 'views/layouts/header.php';
        
        $stmt = $this->cours->read();
        $cours = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $total = $this->cours->count();
        ?>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="bi bi-book"></i> Gestion des Cours</h4>
                            <a href="index.php?controller=cours&action=create" class="btn btn-light">
                                <i class="bi bi-plus-circle"></i> Nouveau Cours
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
                                            <th>Code</th>
                                            <th>Intitulé</th>
                                            <th>Crédits</th>
                                            <th>Niveau</th>
                                            <th>Professeur</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($cours)): ?>
                                            <tr>
                                                <td colspan="6" class="text-center">Aucun cours enregistré</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach($cours as $cours_item): ?>
                                            <tr>
                                                <td><strong><?php echo $cours_item['code']; ?></strong></td>
                                                <td><?php echo $cours_item['intitule']; ?></td>
                                                <td>
                                                    <span class="badge bg-warning">
                                                        <?php echo $cours_item['credits']; ?> crédits
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $cours_item['niveau'] == 'L1' ? 'success' : 
                                                             ($cours_item['niveau'] == 'L2' ? 'info' : 
                                                             ($cours_item['niveau'] == 'L3' ? 'primary' : 
                                                             ($cours_item['niveau'] == 'M1' ? 'warning' : 'danger'))); 
                                                    ?>">
                                                        <?php echo $cours_item['niveau']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if($cours_item['professeur_nom']): ?>
                                                        <?php echo $cours_item['professeur_prenom'] . ' ' . $cours_item['professeur_nom']; ?>
                                                        <br>
                                                        <small class="text-muted"><?php echo $cours_item['departement_nom'] ?? ''; ?></small>
                                                    <?php else: ?>
                                                        <span class="text-danger">Non attribué</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="index.php?controller=cours&action=edit&code=<?php echo $cours_item['code']; ?>" 
                                                       class="btn btn-sm btn-warning">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="index.php?controller=cours&action=delete&code=<?php echo $cours_item['code']; ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                    <a href="index.php?controller=cours&action=etudiants&code=<?php echo $cours_item['code']; ?>" 
                                                       class="btn btn-sm btn-success">
                                                        <i class="bi bi-people"></i> Étudiants
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="mt-3">
                                <span class="badge bg-primary">Total: <?php echo $total; ?> cours</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    // Afficher le formulaire de création
    public function create() {
        include 'views/layouts/header.php';
        
        $stmt = $this->professeur->read();
        $professeurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="bi bi-plus-circle"></i> Nouveau Cours</h4>
                        </div>
                        <div class="card-body">
                            <?php if(isset($_GET['error'])): ?>
                                <div class="alert alert-danger">Une erreur s'est produite lors de l'enregistrement.</div>
                            <?php endif; ?>
                            
                            <form action="index.php?controller=cours&action=store" method="POST">
                                <div class="mb-3">
                                    <label for="code" class="form-label">Code *</label>
                                    <input type="text" class="form-control" id="code" name="code" required maxlength="20">
                                    <small class="text-muted">Ex: INF101, MAT201, etc.</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="intitule" class="form-label">Intitulé *</label>
                                    <input type="text" class="form-control" id="intitule" name="intitule" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="credits" class="form-label">Crédits *</label>
                                    <input type="number" class="form-control" id="credits" name="credits" 
                                           min="1" max="6" required>
                                    <small class="text-muted">Entre 1 et 6 crédits</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="niveau" class="form-label">Niveau *</label>
                                    <select class="form-select" id="niveau" name="niveau" required>
                                        <option value="">Sélectionnez le niveau</option>
                                        <option value="L1">L1 - Licence 1</option>
                                        <option value="L2">L2 - Licence 2</option>
                                        <option value="L3">L3 - Licence 3</option>
                                        <option value="M1">M1 - Master 1</option>
                                        <option value="M2">M2 - Master 2</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="professeur_matricule" class="form-label">Professeur</label>
                                    <select class="form-select" id="professeur_matricule" name="professeur_matricule">
                                        <option value="">Non attribué</option>
                                        <?php foreach($professeurs as $professeur): ?>
                                            <option value="<?php echo $professeur['matricule']; ?>">
                                                <?php echo $professeur['prenom'] . ' ' . $professeur['nom'] . ' (' . $professeur['departement_nom'] . ')'; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="index.php?controller=cours" class="btn btn-secondary me-md-2">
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

    // Enregistrer un nouveau cours
    public function store() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->cours->code = $_POST['code'];
            $this->cours->intitule = $_POST['intitule'];
            $this->cours->credits = $_POST['credits'];
            $this->cours->niveau = $_POST['niveau'];
            $this->cours->professeur_matricule = $_POST['professeur_matricule'] ?: null;

            if($this->cours->create()) {
                header("Location: index.php?controller=cours&action=index&success=1");
            } else {
                header("Location: index.php?controller=cours&action=create&error=1");
            }
        }
    }

    // Afficher le formulaire d'édition
    public function edit() {
        include 'views/layouts/header.php';
        
        if(isset($_GET['code'])) {
            $this->cours->code = $_GET['code'];
            $cours = $this->cours->readOne();
            
            $stmt = $this->professeur->read();
            $professeurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="container mt-4">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="bi bi-pencil"></i> Modifier le Cours</h4>
                            </div>
                            <div class="card-body">
                                <?php if(isset($_GET['error'])): ?>
                                    <div class="alert alert-danger">Une erreur s'est produite lors de la mise à jour.</div>
                                <?php endif; ?>
                                
                                <form action="index.php?controller=cours&action=update" method="POST">
                                    <div class="mb-3">
                                        <label for="code" class="form-label">Code</label>
                                        <input type="text" class="form-control" id="code" name="code" 
                                               value="<?php echo $cours['code']; ?>" readonly>
                                        <small class="text-muted">Le code ne peut pas être modifié</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="intitule" class="form-label">Intitulé *</label>
                                        <input type="text" class="form-control" id="intitule" name="intitule" 
                                               value="<?php echo $cours['intitule']; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="credits" class="form-label">Crédits *</label>
                                        <input type="number" class="form-control" id="credits" name="credits" 
                                               min="1" max="6" value="<?php echo $cours['credits']; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="niveau" class="form-label">Niveau *</label>
                                        <select class="form-select" id="niveau" name="niveau" required>
                                            <option value="">Sélectionnez le niveau</option>
                                            <option value="L1" <?php echo ($cours['niveau'] == 'L1') ? 'selected' : ''; ?>>L1 - Licence 1</option>
                                            <option value="L2" <?php echo ($cours['niveau'] == 'L2') ? 'selected' : ''; ?>>L2 - Licence 2</option>
                                            <option value="L3" <?php echo ($cours['niveau'] == 'L3') ? 'selected' : ''; ?>>L3 - Licence 3</option>
                                            <option value="M1" <?php echo ($cours['niveau'] == 'M1') ? 'selected' : ''; ?>>M1 - Master 1</option>
                                            <option value="M2" <?php echo ($cours['niveau'] == 'M2') ? 'selected' : ''; ?>>M2 - Master 2</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="professeur_matricule" class="form-label">Professeur</label>
                                        <select class="form-select" id="professeur_matricule" name="professeur_matricule">
                                            <option value="">Non attribué</option>
                                            <?php foreach($professeurs as $professeur): ?>
                                                <option value="<?php echo $professeur['matricule']; ?>"
                                                    <?php echo ($professeur['matricule'] == $cours['professeur_matricule']) ? 'selected' : ''; ?>>
                                                    <?php echo $professeur['prenom'] . ' ' . $professeur['nom'] . ' (' . $professeur['departement_nom'] . ')'; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <a href="index.php?controller=cours" class="btn btn-secondary me-md-2">
                                            <i class="bi bi-arrow-left"></i> Annuler
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Mettre à jour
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

    // Mettre à jour un cours
    public function update() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->cours->code = $_POST['code'];
            $this->cours->intitule = $_POST['intitule'];
            $this->cours->credits = $_POST['credits'];
            $this->cours->niveau = $_POST['niveau'];
            $this->cours->professeur_matricule = $_POST['professeur_matricule'] ?: null;

            if($this->cours->update()) {
                header("Location: index.php?controller=cours&action=index&success=1");
            } else {
                header("Location: index.php?controller=cours&action=edit&code=".$_POST['code']."&error=1");
            }
        }
    }

    // Supprimer un cours
    public function delete() {
        if(isset($_GET['code'])) {
            $this->cours->code = $_GET['code'];
            if($this->cours->delete()) {
                header("Location: index.php?controller=cours&action=index&success=1");
            } else {
                header("Location: index.php?controller=cours&action=index&error=1");
            }
        }
    }

    // Afficher les étudiants inscrits à un cours (à compléter plus tard)
    public function etudiants() {
        include 'views/layouts/header.php';
        
        if(isset($_GET['code'])) {
            $this->cours->code = $_GET['code'];
            $cours = $this->cours->readOne();
            ?>
            <div class="container mt-4">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="bi bi-people"></i> Étudiants inscrits au cours</h4>
                            </div>
                            <div class="card-body">
                                <h5><?php echo $cours['intitule']; ?></h5>
                                <p>Code: <?php echo $cours['code']; ?></p>
                                <p>Niveau: <?php echo $cours['niveau']; ?></p>
                                <hr>
                                
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i> Cette fonctionnalité sera disponible après la gestion des inscriptions.
                                </div>
                                
                                <a href="index.php?controller=cours" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Retour
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    }
}

?>
