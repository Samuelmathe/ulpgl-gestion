<?php
// Inclure les contrôleurs
require_once 'controllers/FaculteController.php';
require_once 'controllers/DepartementController.php';
require_once 'controllers/ProfesseurController.php';
require_once 'controllers/EtudiantController.php';
require_once 'controllers/CoursController.php';
require_once 'controllers/InscriptionController.php';

// Récupérer l'action depuis l'URL
$action = isset($_GET['action']) ? $_GET['action'] : 'home';
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'home';

// Router simple
switch($controller) {
    case 'facultes':
        $controllerObj = new FaculteController();
        switch($action) {
            case 'index':
                $controllerObj->index();
                break;
            case 'create':
                $controllerObj->create();
                break;
            case 'store':
                $controllerObj->store();
                break;
            case 'edit':
                $controllerObj->edit();
                break;
            case 'update':
                $controllerObj->update();
                break;
            case 'delete':
                $controllerObj->delete();
                break;
            default:
                $controllerObj->index();
        }
        break;
        
    case 'departements':
        $controllerObj = new DepartementController();
        switch($action) {
            case 'index':
                $controllerObj->index();
                break;
            case 'create':
                $controllerObj->create();
                break;
            case 'store':
                $controllerObj->store();
                break;
            case 'edit':
                $controllerObj->edit();
                break;
            case 'update':
                $controllerObj->update();
                break;
            case 'delete':
                $controllerObj->delete();
                break;
            default:
                $controllerObj->index();
        }
        break;
        
    case 'professeurs':
        $controllerObj = new ProfesseurController();
        switch($action) {
            case 'index':
                $controllerObj->index();
                break;
            case 'create':
                $controllerObj->create();
                break;
            case 'store':
                $controllerObj->store();
                break;
            case 'edit':
                $controllerObj->edit();
                break;
            case 'update':
                $controllerObj->update();
                break;
            case 'delete':
                $controllerObj->delete();
                break;
            default:
                $controllerObj->index();
        }
        break;
        
    case 'etudiants':
        $controllerObj = new EtudiantController();
        switch($action) {
            case 'index':
                $controllerObj->index();
                break;
            case 'create':
                $controllerObj->create();
                break;
            case 'store':
                $controllerObj->store();
                break;
            case 'edit':
                $controllerObj->edit();
                break;
            case 'update':
                $controllerObj->update();
                break;
            case 'delete':
                $controllerObj->delete();
                break;
            case 'cours':
                $controllerObj->cours();
                break;
            default:
                $controllerObj->index();
        }
        break;
        
    case 'cours':
        $controllerObj = new CoursController();
        switch($action) {
            case 'index':
                $controllerObj->index();
                break;
            case 'create':
                $controllerObj->create();
                break;
            case 'store':
                $controllerObj->store();
                break;
            case 'edit':
                $controllerObj->edit();
                break;
            case 'update':
                $controllerObj->update();
                break;
            case 'delete':
                $controllerObj->delete();
                break;
            case 'etudiants':
                $controllerObj->etudiants();
                break;
            default:
                $controllerObj->index();
        }
        break;
        
    case 'inscriptions':
        $controllerObj = new InscriptionController();
        switch($action) {
            case 'index':
                $controllerObj->index();
                break;
            case 'create':
                $controllerObj->create();
                break;
            case 'store':
                $controllerObj->store();
                break;
            case 'notes':
                $controllerObj->notes();
                break;
            case 'updateNotes':
                $controllerObj->updateNotes();
                break;
            default:
                $controllerObj->index();
        }
        break;
        
    default:
        // Page d'accueil
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>ULPGL - Gestion Pédagogique</title>
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
            <link rel="stylesheet" href="assets/css/style.css">
        </head>
        <body>
            <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
                <div class="container">
                    <a class="navbar-brand" href="index.php">
                        <i class="bi bi-mortarboard"></i> ULPGL Gestion
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?controller=facultes">
                                    <i class="bi bi-building"></i> Facultés
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?controller=departements">
                                    <i class="bi bi-diagram-3"></i> Départements
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?controller=professeurs">
                                    <i class="bi bi-person-badge"></i> Professeurs
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?controller=etudiants">
                                    <i class="bi bi-people"></i> Étudiants
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?controller=cours">
                                    <i class="bi bi-book"></i> Cours
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?controller=inscriptions">
                                    <i class="bi bi-pencil-square"></i> Inscriptions
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            
            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12 text-center animated fadeInUp">
                        <p class="eyebrow">Université Libre des Pays des Grands Lacs</p>
                        <h1 class="display-4">Bienvenue sur ULPGL Gestion</h1>
                        <p class="lead">Système de gestion pédagogique de l'Université Libre des Pays des Grands Lacs</p>
                        <div class="hero-divider"></div>
                    </div>
                </div>

                <div class="row mt-4 g-4">
                    <div class="col-md-4">
                        <div class="home-card animated fadeInUp" style="animation-delay:0.05s">
                            <div class="home-icon-circle icon-primary">
                                <i class="bi bi-building"></i>
                            </div>
                            <h5>Facultés</h5>
                            <a href="index.php?controller=facultes" class="btn btn-primary">Gérer</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="home-card animated fadeInUp" style="animation-delay:0.1s">
                            <div class="home-icon-circle icon-success">
                                <i class="bi bi-diagram-3"></i>
                            </div>
                            <h5>Départements</h5>
                            <a href="index.php?controller=departements" class="btn btn-success">Gérer</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="home-card animated fadeInUp" style="animation-delay:0.15s">
                            <div class="home-icon-circle icon-warning">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <h5>Professeurs</h5>
                            <a href="index.php?controller=professeurs" class="btn btn-warning">Gérer</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="home-card animated fadeInUp" style="animation-delay:0.2s">
                            <div class="home-icon-circle icon-info">
                                <i class="bi bi-people"></i>
                            </div>
                            <h5>Étudiants</h5>
                            <a href="index.php?controller=etudiants" class="btn btn-info">Gérer</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="home-card animated fadeInUp" style="animation-delay:0.25s">
                            <div class="home-icon-circle icon-danger">
                                <i class="bi bi-book"></i>
                            </div>
                            <h5>Cours</h5>
                            <a href="index.php?controller=cours" class="btn btn-danger">Gérer</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="home-card animated fadeInUp" style="animation-delay:0.3s">
                            <div class="home-icon-circle icon-secondary">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <h5>Inscriptions</h5>
                            <a href="index.php?controller=inscriptions" class="btn btn-secondary">Gérer</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        </body>
        </html>
        <?php
}
?>