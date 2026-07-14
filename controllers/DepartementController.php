<?php
require_once 'models/Departement.php';
require_once 'models/Faculte.php';

class DepartementController {
    private $departement;
    private $faculte;

    public function __construct() {
        $this->departement = new Departement();
        $this->faculte = new Faculte();
    }

    public function index() {
        include 'views/layouts/header.php';
        
        $stmt = $this->departement->read();
        $departements = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $total = $this->departement->count();
        ?>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="bi bi-diagram-3"></i> Gestion des Départements</h4>
                            <a href="index.php?controller=departements&action=create" class="btn btn-light">
                                <i class="bi bi-plus-circle"></i> Nouveau Département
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
                                            <th>Nom</th>
                                            <th>Chef</th>
                                            <th>Faculté</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($departements)): ?>
                                            <tr>
                                                <td colspan="5" class="text-center">Aucun département enregistré</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach($departements as $departement): ?>
                                            <tr>
                                                <td><strong><?php echo $departement['code']; ?></strong></td>
                                                <td><?php echo $departement['nom']; ?></td>
                                                <td><?php echo $departement['chef_nom']; ?></td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        <?php echo $departement['faculte_nom'] ?? 'Non assigné'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="index.php?controller=departements&action=edit&code=<?php echo $departement['code']; ?>" 
                                                       class="btn btn-sm btn-warning">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="index.php?controller=departements&action=delete&code=<?php echo $departement['code']; ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce département ?')">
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
                                <span class="badge bg-primary">Total: <?php echo $total; ?> département(s)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    public function create() {
        include 'views/layouts/header.php';
        
        $stmt = $this->faculte->read();
        $facultes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="bi bi-plus-circle"></i> Nouveau Département</h4>
                        </div>
                        <div class="card-body">
                            <?php if(isset($_GET['error'])): ?>
                                <div class="alert alert-danger">Une erreur s'est produite lors de l'enregistrement.</div>
                            <?php endif; ?>
                            
                            <form action="index.php?controller=departements&action=store" method="POST">
                                <div class="mb-3">
                                    <label for="code" class="form-label">Code *</label>
                                    <input type="text" class="form-control" id="code" name="code" required maxlength="10">
                                    <small class="text-muted">Ex: DEP001, DEP002, etc.</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="nom" class="form-label">Nom *</label>
                                    <input type="text" class="form-control" id="nom" name="nom" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="chef_nom" class="form-label">Chef de département *</label>
                                    <input type="text" class="form-control" id="chef_nom" name="chef_nom" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="faculte_code" class="form-label">Faculté *</label>
                                    <select class="form-select" id="faculte_code" name="faculte_code" required>
                                        <option value="">Sélectionnez une faculté</option>
                                        <?php foreach($facultes as $faculte): ?>
                                            <option value="<?php echo $faculte['code']; ?>">
                                                <?php echo $faculte['code'] . ' - ' . $faculte['nom']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="index.php?controller=departements" class="btn btn-secondary me-md-2">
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

    public function store() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->departement->code = $_POST['code'];
            $this->departement->nom = $_POST['nom'];
            $this->departement->chef_nom = $_POST['chef_nom'];
            $this->departement->faculte_code = $_POST['faculte_code'];

            if($this->departement->create()) {
                header("Location: index.php?controller=departements&action=index&success=1");
            } else {
                header("Location: index.php?controller=departements&action=create&error=1");
            }
        }
    }

    public function edit() {
        include 'views/layouts/header.php';
        
        if(isset($_GET['code'])) {
            $this->departement->code = $_GET['code'];
            $departement = $this->departement->readOne();
            
            $stmt = $this->faculte->read();
            $facultes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="container mt-4">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="bi bi-pencil"></i> Modifier le Département</h4>
                            </div>
                            <div class="card-body">
                                <?php if(isset($_GET['error'])): ?>
                                    <div class="alert alert-danger">Une erreur s'est produite lors de la mise à jour.</div>
                                <?php endif; ?>
                                
                                <form action="index.php?controller=departements&action=update" method="POST">
                                    <div class="mb-3">
                                        <label for="code" class="form-label">Code</label>
                                        <input type="text" class="form-control" id="code" name="code" 
                                               value="<?php echo $departement['code']; ?>" readonly>
                                        <small class="text-muted">Le code ne peut pas être modifié</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="nom" class="form-label">Nom *</label>
                                        <input type="text" class="form-control" id="nom" name="nom" 
                                               value="<?php echo $departement['nom']; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="chef_nom" class="form-label">Chef de département *</label>
                                        <input type="text" class="form-control" id="chef_nom" name="chef_nom" 
                                               value="<?php echo $departement['chef_nom']; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="faculte_code" class="form-label">Faculté *</label>
                                        <select class="form-select" id="faculte_code" name="faculte_code" required>
                                            <option value="">Sélectionnez une faculté</option>
                                            <?php foreach($facultes as $faculte): ?>
                                                <option value="<?php echo $faculte['code']; ?>"
                                                    <?php echo ($faculte['code'] == $departement['faculte_code']) ? 'selected' : ''; ?>>
                                                    <?php echo $faculte['code'] . ' - ' . $faculte['nom']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <a href="index.php?controller=departements" class="btn btn-secondary me-md-2">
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

    public function update() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->departement->code = $_POST['code'];
            $this->departement->nom = $_POST['nom'];
            $this->departement->chef_nom = $_POST['chef_nom'];
            $this->departement->faculte_code = $_POST['faculte_code'];

            if($this->departement->update()) {
                header("Location: index.php?controller=departements&action=index&success=1");
            } else {
                header("Location: index.php?controller=departements&action=edit&code=".$_POST['code']."&error=1");
            }
        }
    }

    public function delete() {
        if(isset($_GET['code'])) {
            $this->departement->code = $_GET['code'];
            if($this->departement->delete()) {
                header("Location: index.php?controller=departements&action=index&success=1");
            } else {
                header("Location: index.php?controller=departements&action=index&error=1");
            }
        }
    }
}

?>
