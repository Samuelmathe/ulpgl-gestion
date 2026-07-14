<?php include 'views/layouts/header.php'; ?>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>