<?php
require_once 'models/Faculte.php';

class FaculteController {
    private $faculte;

    public function __construct() {
        $this->faculte = new Faculte();
    }

    public function index() {
        include 'views/layouts/header.php';
        
        $stmt = $this->faculte->read();
        $facultes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $total = $this->faculte->count();
        ?>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="bi bi-building"></i> Gestion des Facultés</h4>
                            <a href="index.php?controller=facultes&action=create" class="btn btn-light">
                                <i class="bi bi-plus-circle"></i> Nouvelle Faculté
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
                                            <th>Localisation</th>
                                            <th>Doyen</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($facultes as $faculte): ?>
                                        <tr>
                                            <td><strong><?php echo $faculte['code']; ?></strong></td>
                                            <td><?php echo $faculte['nom']; ?></td>
                                            <td><?php echo $faculte['localisation']; ?></td>
                                            <td><?php echo $faculte['doyen_nom']; ?></td>
                                            <td>
                                                <a href="index.php?controller=facultes&action=edit&code=<?php echo $faculte['code']; ?>" 
                                                   class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="index.php?controller=facultes&action=delete&code=<?php echo $faculte['code']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette faculté ?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="mt-3">
                                <span class="badge bg-primary">Total: <?php echo $total; ?> faculté(s)</span>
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
        
        ?>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="bi bi-plus-circle"></i> Nouvelle Faculté</h4>
                        </div>
                        <div class="card-body">
                            <?php if(isset($_GET['error'])): ?>
                                <div class="alert alert-danger">Une erreur s'est produite lors de l'enregistrement.</div>
                            <?php endif; ?>
                            
                            <form action="index.php?controller=facultes&action=store" method="POST">
                                <div class="mb-3">
                                    <label for="code" class="form-label">Code *</label>
                                    <input type="text" class="form-control" id="code" name="code" required maxlength="10">
                                    <small class="text-muted">Ex: FAC001, FAC002, etc.</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="nom" class="form-label">Nom *</label>
                                    <input type="text" class="form-control" id="nom" name="nom" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="localisation" class="form-label">Localisation *</label>
                                    <input type="text" class="form-control" id="localisation" name="localisation" required>
                                    <small class="text-muted">Bâtiment, étage, etc.</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="doyen_nom" class="form-label">Nom du Doyen *</label>
                                    <input type="text" class="form-control" id="doyen_nom" name="doyen_nom" required>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="index.php?controller=facultes" class="btn btn-secondary me-md-2">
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
            $this->faculte->code = $_POST['code'];
            $this->faculte->nom = $_POST['nom'];
            $this->faculte->localisation = $_POST['localisation'];
            $this->faculte->doyen_nom = $_POST['doyen_nom'];

            if($this->faculte->create()) {
                header("Location: index.php?controller=facultes&action=index&success=1");
            } else {
                header("Location: index.php?controller=facultes&action=create&error=1");
            }
        }
    }

    public function edit() {
        include 'views/layouts/header.php';
        
        if(isset($_GET['code'])) {
            $this->faculte->code = $_GET['code'];
            $faculte = $this->faculte->readOne();
            ?>
            <div class="container mt-4">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="bi bi-pencil"></i> Modifier la Faculté</h4>
                            </div>
                            <div class="card-body">
                                <?php if(isset($_GET['error'])): ?>
                                    <div class="alert alert-danger">Une erreur s'est produite lors de la mise à jour.</div>
                                <?php endif; ?>
                                
                                <form action="index.php?controller=facultes&action=update" method="POST">
                                    <div class="mb-3">
                                        <label for="code" class="form-label">Code</label>
                                        <input type="text" class="form-control" id="code" name="code" value="<?php echo $faculte['code']; ?>" readonly>
                                        <small class="text-muted">Le code ne peut pas être modifié</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="nom" class="form-label">Nom *</label>
                                        <input type="text" class="form-control" id="nom" name="nom" value="<?php echo $faculte['nom']; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="localisation" class="form-label">Localisation *</label>
                                        <input type="text" class="form-control" id="localisation" name="localisation" value="<?php echo $faculte['localisation']; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="doyen_nom" class="form-label">Nom du Doyen *</label>
                                        <input type="text" class="form-control" id="doyen_nom" name="doyen_nom" value="<?php echo $faculte['doyen_nom']; ?>" required>
                                    </div>
                                    
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <a href="index.php?controller=facultes" class="btn btn-secondary me-md-2">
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
            $this->faculte->code = $_POST['code'];
            $this->faculte->nom = $_POST['nom'];
            $this->faculte->localisation = $_POST['localisation'];
            $this->faculte->doyen_nom = $_POST['doyen_nom'];

            if($this->faculte->update()) {
                header("Location: index.php?controller=facultes&action=index&success=1");
            } else {
                header("Location: index.php?controller=facultes&action=edit&code=".$_POST['code']."&error=1");
            }
        }
    }

    public function delete() {
        if(isset($_GET['code'])) {
            $this->faculte->code = $_GET['code'];
            if($this->faculte->delete()) {
                header("Location: index.php?controller=facultes&action=index&success=1");
            } else {
                header("Location: index.php?controller=facultes&action=index&error=1");
            }
        }
    }
}

?>
