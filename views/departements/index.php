<?php include 'views/layouts/header.php'; ?>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>