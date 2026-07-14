<?php
require_once 'models/Professeur.php';
require_once 'models/Departement.php';

class ProfesseurController {
    private $professeur;
    private $departement;

    public function __construct() {
        $this->professeur = new Professeur();
        $this->departement = new Departement();
    }

    // Afficher la liste des professeurs
    public function index() {
        include 'views/layouts/header.php';
        
        $stmt = $this->professeur->read();
        $professeurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $total = $this->professeur->count();
        ?>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="bi bi-person-badge"></i> Gestion des Professeurs</h4>
                            <a href="index.php?controller=professeurs&action=create" class="btn btn-light">
                                <i class="bi bi-plus-circle"></i> Nouveau Professeur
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
                                            <th>Matricule</th>
                                            <th>Nom complet</th>
                                            <th>Grade</th>
                                            <th>Email</th>
                                            <th>Département</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($professeurs)): ?>
                                            <tr>
                                                <td colspan="6" class="text-center">Aucun professeur enregistré</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach($professeurs as $professeur): ?>
                                            <tr>
                                                <td><strong><?php echo $professeur['matricule']; ?></strong></td>
                                                <td><?php echo $professeur['prenom'] . ' ' . $professeur['nom']; ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $professeur['grade'] == 'PROFESSEUR_ORDINAIRE' ? 'danger' : 
                                                             ($professeur['grade'] == 'PROFESSEUR_ASSOCIE' ? 'warning' : 
                                                             ($professeur['grade'] == 'CHEF_DE_TRAVAUX' ? 'info' : 'secondary')); 
                                                    ?>">
                                                        <?php echo str_replace('_', ' ', $professeur['grade']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $professeur['email']; ?></td>
                                                <td>
                                                    <span class="badge bg-primary">
                                                        <?php echo $professeur['departement_nom'] ?? 'Non assigné'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="index.php?controller=professeurs&action=edit&matricule=<?php echo $professeur['matricule']; ?>" 
                                                       class="btn btn-sm btn-warning">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="index.php?controller=professeurs&action=delete&matricule=<?php echo $professeur['matricule']; ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce professeur ?')">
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
                                <span class="badge bg-primary">Total: <?php echo $total; ?> professeur(s)</span>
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
        
        $stmt = $this->departement->read();
        $departements = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="bi bi-plus-circle"></i> Nouveau Professeur</h4>
                        </div>
                        <div class="card-body">
                            <?php if(isset($_GET['error'])): ?>
                                <div class="alert alert-danger">Une erreur s'est produite lors de l'enregistrement.</div>
                            <?php endif; ?>
                            
                            <form action="index.php?controller=professeurs&action=store" method="POST">
                                <div class="mb-3">
                                    <label for="matricule" class="form-label">Matricule *</label>
                                    <input type="text" class="form-control" id="matricule" name="matricule" required maxlength="20">
                                    <small class="text-muted">Ex: PROF001, PROF002, etc.</small>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nom" class="form-label">Nom *</label>
                                        <input type="text" class="form-control" id="nom" name="nom" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="prenom" class="form-label">Prénom *</label>
                                        <input type="text" class="form-control" id="prenom" name="prenom" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="grade" class="form-label">Grade *</label>
                                    <select class="form-select" id="grade" name="grade" required>
                                        <option value="">Sélectionnez un grade</option>
                                        <option value="ASSISTANT">Assistant</option>
                                        <option value="CHEF_DE_TRAVAUX">Chef de Travaux</option>
                                        <option value="PROFESSEUR_ASSOCIE">Professeur Associé</option>
                                        <option value="PROFESSEUR_ORDINAIRE">Professeur Ordinaire</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                    <small class="text-muted">Email unique</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="departement_code" class="form-label">Département *</label>
                                    <select class="form-select" id="departement_code" name="departement_code" required>
                                        <option value="">Sélectionnez un département</option>
                                        <?php foreach($departements as $departement): ?>
                                            <option value="<?php echo $departement['code']; ?>">
                                                <?php echo $departement['code'] . ' - ' . $departement['nom']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="index.php?controller=professeurs" class="btn btn-secondary me-md-2">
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

    // Enregistrer un nouveau professeur
    public function store() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->professeur->matricule = $_POST['matricule'];
            $this->professeur->nom = $_POST['nom'];
            $this->professeur->prenom = $_POST['prenom'];
            $this->professeur->grade = $_POST['grade'];
            $this->professeur->email = $_POST['email'];
            $this->professeur->departement_code = $_POST['departement_code'];

            if($this->professeur->create()) {
                header("Location: index.php?controller=professeurs&action=index&success=1");
            } else {
                header("Location: index.php?controller=professeurs&action=create&error=1");
            }
        }
    }

    // Afficher le formulaire d'édition
    public function edit() {
        include 'views/layouts/header.php';
        
        if(isset($_GET['matricule'])) {
            $this->professeur->matricule = $_GET['matricule'];
            $professeur = $this->professeur->readOne();
            
            $stmt = $this->departement->read();
            $departements = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="container mt-4">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="bi bi-pencil"></i> Modifier le Professeur</h4>
                            </div>
                            <div class="card-body">
                                <?php if(isset($_GET['error'])): ?>
                                    <div class="alert alert-danger">Une erreur s'est produite lors de la mise à jour.</div>
                                <?php endif; ?>
                                
                                <form action="index.php?controller=professeurs&action=update" method="POST">
                                    <div class="mb-3">
                                        <label for="matricule" class="form-label">Matricule</label>
                                        <input type="text" class="form-control" id="matricule" name="matricule" 
                                               value="<?php echo $professeur['matricule']; ?>" readonly>
                                        <small class="text-muted">Le matricule ne peut pas être modifié</small>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="nom" class="form-label">Nom *</label>
                                            <input type="text" class="form-control" id="nom" name="nom" 
                                                   value="<?php echo $professeur['nom']; ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="prenom" class="form-label">Prénom *</label>
                                            <input type="text" class="form-control" id="prenom" name="prenom" 
                                                   value="<?php echo $professeur['prenom']; ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="grade" class="form-label">Grade *</label>
                                        <select class="form-select" id="grade" name="grade" required>
                                            <option value="">Sélectionnez un grade</option>
                                            <option value="ASSISTANT" <?php echo ($professeur['grade'] == 'ASSISTANT') ? 'selected' : ''; ?>>Assistant</option>
                                            <option value="CHEF_DE_TRAVAUX" <?php echo ($professeur['grade'] == 'CHEF_DE_TRAVAUX') ? 'selected' : ''; ?>>Chef de Travaux</option>
                                            <option value="PROFESSEUR_ASSOCIE" <?php echo ($professeur['grade'] == 'PROFESSEUR_ASSOCIE') ? 'selected' : ''; ?>>Professeur Associé</option>
                                            <option value="PROFESSEUR_ORDINAIRE" <?php echo ($professeur['grade'] == 'PROFESSEUR_ORDINAIRE') ? 'selected' : ''; ?>>Professeur Ordinaire</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo $professeur['email']; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="departement_code" class="form-label">Département *</label>
                                        <select class="form-select" id="departement_code" name="departement_code" required>
                                            <option value="">Sélectionnez un département</option>
                                            <?php foreach($departements as $departement): ?>
                                                <option value="<?php echo $departement['code']; ?>"
                                                    <?php echo ($departement['code'] == $professeur['departement_code']) ? 'selected' : ''; ?>>
                                                    <?php echo $departement['code'] . ' - ' . $departement['nom']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <a href="index.php?controller=professeurs" class="btn btn-secondary me-md-2">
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

    // Mettre à jour un professeur
    public function update() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->professeur->matricule = $_POST['matricule'];
            $this->professeur->nom = $_POST['nom'];
            $this->professeur->prenom = $_POST['prenom'];
            $this->professeur->grade = $_POST['grade'];
            $this->professeur->email = $_POST['email'];
            $this->professeur->departement_code = $_POST['departement_code'];

            if($this->professeur->update()) {
                header("Location: index.php?controller=professeurs&action=index&success=1");
            } else {
                header("Location: index.php?controller=professeurs&action=edit&matricule=".$_POST['matricule']."&error=1");
            }
        }
    }

    // Supprimer un professeur
    public function delete() {
        if(isset($_GET['matricule'])) {
            $this->professeur->matricule = $_GET['matricule'];
            if($this->professeur->delete()) {
                header("Location: index.php?controller=professeurs&action=index&success=1");
            } else {
                header("Location: index.php?controller=professeurs&action=index&error=1");
            }
        }
    }
}

?>
