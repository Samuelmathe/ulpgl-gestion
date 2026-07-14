<?php
require_once 'models/Etudiant.php';
require_once 'models/Departement.php';

class EtudiantController {
    private $etudiant;
    private $departement;

    public function __construct() {
        $this->etudiant = new Etudiant();
        $this->departement = new Departement();
    }

    // Afficher la liste des étudiants
    public function index() {
        include 'views/layouts/header.php';
        
        $stmt = $this->etudiant->read();
        $etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $total = $this->etudiant->count();
        ?>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="bi bi-people"></i> Gestion des Étudiants</h4>
                            <a href="index.php?controller=etudiants&action=create" class="btn btn-light">
                                <i class="bi bi-plus-circle"></i> Nouvel Étudiant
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
                                            <th>Sexe</th>
                                            <th>Date naissance</th>
                                            <th>Département</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($etudiants)): ?>
                                            <tr>
                                                <td colspan="6" class="text-center">Aucun étudiant enregistré</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach($etudiants as $etudiant): ?>
                                            <tr>
                                                <td><strong><?php echo $etudiant['matricule']; ?></strong></td>
                                                <td><?php echo $etudiant['prenom'] . ' ' . $etudiant['nom']; ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $etudiant['sexe'] == 'M' ? 'primary' : 'danger'; ?>">
                                                        <?php echo $etudiant['sexe'] == 'M' ? 'Masculin' : 'Féminin'; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('d/m/Y', strtotime($etudiant['date_naissance'])); ?></td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        <?php echo $etudiant['departement_nom'] ?? 'Non assigné'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="index.php?controller=etudiants&action=edit&matricule=<?php echo $etudiant['matricule']; ?>" 
                                                       class="btn btn-sm btn-warning">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="index.php?controller=etudiants&action=delete&matricule=<?php echo $etudiant['matricule']; ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                    <a href="index.php?controller=etudiants&action=cours&matricule=<?php echo $etudiant['matricule']; ?>" 
                                                       class="btn btn-sm btn-success">
                                                        <i class="bi bi-book"></i> Cours
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="mt-3">
                                <span class="badge bg-primary">Total: <?php echo $total; ?> étudiant(s)</span>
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
                            <h4><i class="bi bi-plus-circle"></i> Nouvel Étudiant</h4>
                        </div>
                        <div class="card-body">
                            <?php if(isset($_GET['error'])): ?>
                                <div class="alert alert-danger">Une erreur s'est produite lors de l'enregistrement.</div>
                            <?php endif; ?>
                            
                            <form action="index.php?controller=etudiants&action=store" method="POST">
                                <div class="mb-3">
                                    <label for="matricule" class="form-label">Matricule *</label>
                                    <input type="text" class="form-control" id="matricule" name="matricule" required maxlength="20">
                                    <small class="text-muted">Ex: ETU001, ETU002, etc.</small>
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
                                    <label for="date_naissance" class="form-label">Date de naissance *</label>
                                    <input type="date" class="form-control" id="date_naissance" name="date_naissance" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="sexe" class="form-label">Sexe *</label>
                                    <select class="form-select" id="sexe" name="sexe" required>
                                        <option value="">Sélectionnez le sexe</option>
                                        <option value="M">Masculin</option>
                                        <option value="F">Féminin</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="adresse" class="form-label">Adresse *</label>
                                    <textarea class="form-control" id="adresse" name="adresse" rows="3" required></textarea>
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
                                    <a href="index.php?controller=etudiants" class="btn btn-secondary me-md-2">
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

    // Enregistrer un nouvel étudiant
    public function store() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->etudiant->matricule = $_POST['matricule'];
            $this->etudiant->nom = $_POST['nom'];
            $this->etudiant->prenom = $_POST['prenom'];
            $this->etudiant->date_naissance = $_POST['date_naissance'];
            $this->etudiant->sexe = $_POST['sexe'];
            $this->etudiant->adresse = $_POST['adresse'];
            $this->etudiant->departement_code = $_POST['departement_code'];

            if($this->etudiant->create()) {
                header("Location: index.php?controller=etudiants&action=index&success=1");
            } else {
                header("Location: index.php?controller=etudiants&action=create&error=1");
            }
        }
    }

    // Afficher le formulaire d'édition
    public function edit() {
        include 'views/layouts/header.php';
        
        if(isset($_GET['matricule'])) {
            $this->etudiant->matricule = $_GET['matricule'];
            $etudiant = $this->etudiant->readOne();
            
            $stmt = $this->departement->read();
            $departements = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="container mt-4">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="bi bi-pencil"></i> Modifier l'Étudiant</h4>
                            </div>
                            <div class="card-body">
                                <?php if(isset($_GET['error'])): ?>
                                    <div class="alert alert-danger">Une erreur s'est produite lors de la mise à jour.</div>
                                <?php endif; ?>
                                
                                <form action="index.php?controller=etudiants&action=update" method="POST">
                                    <div class="mb-3">
                                        <label for="matricule" class="form-label">Matricule</label>
                                        <input type="text" class="form-control" id="matricule" name="matricule" 
                                               value="<?php echo $etudiant['matricule']; ?>" readonly>
                                        <small class="text-muted">Le matricule ne peut pas être modifié</small>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="nom" class="form-label">Nom *</label>
                                            <input type="text" class="form-control" id="nom" name="nom" 
                                                   value="<?php echo $etudiant['nom']; ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="prenom" class="form-label">Prénom *</label>
                                            <input type="text" class="form-control" id="prenom" name="prenom" 
                                                   value="<?php echo $etudiant['prenom']; ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="date_naissance" class="form-label">Date de naissance *</label>
                                        <input type="date" class="form-control" id="date_naissance" name="date_naissance" 
                                               value="<?php echo $etudiant['date_naissance']; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="sexe" class="form-label">Sexe *</label>
                                        <select class="form-select" id="sexe" name="sexe" required>
                                            <option value="">Sélectionnez le sexe</option>
                                            <option value="M" <?php echo ($etudiant['sexe'] == 'M') ? 'selected' : ''; ?>>Masculin</option>
                                            <option value="F" <?php echo ($etudiant['sexe'] == 'F') ? 'selected' : ''; ?>>Féminin</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="adresse" class="form-label">Adresse *</label>
                                        <textarea class="form-control" id="adresse" name="adresse" rows="3" required><?php echo $etudiant['adresse']; ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="departement_code" class="form-label">Département *</label>
                                        <select class="form-select" id="departement_code" name="departement_code" required>
                                            <option value="">Sélectionnez un département</option>
                                            <?php foreach($departements as $departement): ?>
                                                <option value="<?php echo $departement['code']; ?>"
                                                    <?php echo ($departement['code'] == $etudiant['departement_code']) ? 'selected' : ''; ?>>
                                                    <?php echo $departement['code'] . ' - ' . $departement['nom']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <a href="index.php?controller=etudiants" class="btn btn-secondary me-md-2">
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

    // Mettre à jour un étudiant
    public function update() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->etudiant->matricule = $_POST['matricule'];
            $this->etudiant->nom = $_POST['nom'];
            $this->etudiant->prenom = $_POST['prenom'];
            $this->etudiant->date_naissance = $_POST['date_naissance'];
            $this->etudiant->sexe = $_POST['sexe'];
            $this->etudiant->adresse = $_POST['adresse'];
            $this->etudiant->departement_code = $_POST['departement_code'];

            if($this->etudiant->update()) {
                header("Location: index.php?controller=etudiants&action=index&success=1");
            } else {
                header("Location: index.php?controller=etudiants&action=edit&matricule=".$_POST['matricule']."&error=1");
            }
        }
    }

    // Supprimer un étudiant
    public function delete() {
        if(isset($_GET['matricule'])) {
            $this->etudiant->matricule = $_GET['matricule'];
            if($this->etudiant->delete()) {
                header("Location: index.php?controller=etudiants&action=index&success=1");
            } else {
                header("Location: index.php?controller=etudiants&action=index&error=1");
            }
        }
    }

    // Afficher les cours d'un étudiant avec ses notes (à compléter plus tard)
    public function cours() {
        include 'views/layouts/header.php';
        
        if(isset($_GET['matricule'])) {
            $this->etudiant->matricule = $_GET['matricule'];
            $etudiant = $this->etudiant->readOne();
            ?>
            <div class="container mt-4">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="bi bi-book"></i> Cours de l'étudiant</h4>
                            </div>
                            <div class="card-body">
                                <h5><?php echo $etudiant['prenom'] . ' ' . $etudiant['nom']; ?></h5>
                                <p>Matricule: <?php echo $etudiant['matricule']; ?></p>
                                <p>Département: <?php echo $etudiant['departement_nom'] ?? 'Non assigné'; ?></p>
                                <hr>
                                
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i> Cette fonctionnalité sera disponible après la gestion des inscriptions.
                                </div>
                                
                                <a href="index.php?controller=etudiants" class="btn btn-secondary">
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
