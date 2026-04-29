@extends('theme')

@section('contenu')

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">

            <div class="card overflow-hidden">
                
                <!-- BANNIERE -->
                <div class="position-relative" style="background: linear-gradient(135deg, #405189, #5b73e8); min-height: 220px;">

                    <div class="p-4 text-white">
                        <div class="row align-items-center">

                            <!-- gauche -->
                            <div class="col-lg-8">
                                <div class="d-flex align-items-center">

                                    <div class="me-3">
                                        <img src="{{ asset('assets/images/users/avatar-2.jpg') }}"
                                             alt="photo profil"
                                             class="rounded-circle img-thumbnail"
                                             style="width: 90px; height: 90px; object-fit: cover;">
                                    </div>

                                    <div>
                                        <h3 class="text-white mb-1">{{ Auth::user()->name }}</h3>
                                        <p class="mb-1 text-white-50">Étudiante en informatique | Big Data</p>
                                        <p class="mb-0 text-white-50">
                                            <i class="ri-map-pin-line me-1"></i> Sfax, Tunisie
                                        </p>
                                    </div>

                                </div>
                            </div>

                            <!-- droite -->
                            <div class="col-lg-4">
                                <div class="row text-center mt-4 mt-lg-0">
                                    <div class="col-6">
                                        <h3 class="text-white mb-1">24.9K</h3>
                                        <p class="text-white-50 mb-0">Abonnés</p>
                                    </div>
                                    <div class="col-6">
                                        <h3 class="text-white mb-1">1.2K</h3>
                                        <p class="text-white-50 mb-0">Abonnements</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- BOUTONS -->
                    <div class="px-4 pb-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <ul class="nav nav-pills profile-nav">
                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#apercu" type="button">
                                        Aperçu
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#activites" type="button">
                                        Activités
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#projets" type="button">
                                        Projets
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#documents" type="button">
                                        Documents
                                    </button>
                                </li>
                            </ul>

                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modifierProfilModal">
                                <i class="ri-edit-line me-1"></i> Modifier le profil
                            </button>

                        </div>
                    </div>
                </div>

                <!-- CONTENU DES BOUTONS -->
                <div class="card-body">
                    <div class="tab-content">

                        <!-- APERCU -->
                        <div class="tab-pane fade show active" id="apercu">
                            <div class="row">

                                <div class="col-xl-4">
                                    <div class="card border">
                                        <div class="card-body">
                                            <h5 class="card-title mb-3">Compléter votre profil</h5>
                                            <div class="progress" style="height: 12px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: 85%;">
                                                    85%
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card border">
                                        <div class="card-body">
                                            <h5 class="card-title mb-3">Informations</h5>

                                            <div class="mb-3">
                                                <small class="text-muted d-block">Nom complet</small>
                                                <strong id="nomAffiche">{{ Auth::user()->name }}</strong>
                                            </div>

                                            <div class="mb-3">
                                                <small class="text-muted d-block">Mobile</small>
                                                <strong id="mobileAffiche">+216 00 000 000</strong>
                                            </div>

                                            <div class="mb-3">
                                                <small class="text-muted d-block">E-mail</small>
                                                <strong id="emailAffiche">{{ Auth::user()->email }}</strong>
                                            </div>

                                            <div class="mb-3">
                                                <small class="text-muted d-block">Localisation</small>
                                                <strong id="villeAffiche">Sfax, Tunisie</strong>
                                            </div>

                                            <div class="mb-0">
                                                <small class="text-muted d-block">Spécialité</small>
                                                <strong id="specialiteAffiche">Big Data et Analyse de Données</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 2FA -->
                                      <!-- 2FA -->

                                </div>

                                <div class="col-xl-8">
                                    <div class="card border">
                                        <div class="card-body">
                                            <h5 class="card-title mb-3">À propos</h5>
                                            <p class="text-muted" style="line-height: 1.8;" id="aproposAffiche">
                                                Bonjour, je suis <strong>{{ Auth::user()->name }}</strong>, étudiante en Sciences Informatiques,
                                                spécialisée en <strong>Big Data et analyse de données</strong> à l’ISIMS.
                                                Dans le cadre de mon Projet de Fin d’Études, je développe une
                                                <strong>plateforme de télémédecine intelligente</strong> visant à améliorer la gestion
                                                des patients, des médecins, des rendez-vous et des dossiers médicaux.
                                                Passionnée par le développement web, je cherche à concevoir des solutions innovantes
                                                et utiles dans le domaine de la santé.
                                            </p>

                                            <div class="row mt-4">
                                                <div class="col-md-4 mb-3">
                                                    <div class="border rounded p-3 h-100">
                                                        <small class="text-muted d-block">Fonction</small>
                                                        <strong id="fonctionAffiche">Étudiante / Développeuse web</strong>
                                                    </div>
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <div class="border rounded p-3 h-100">
                                                        <small class="text-muted d-block">Technologies</small>
                                                        <strong id="technologiesAffiche">Laravel, PHP, MySQL, Bootstrap</strong>
                                                    </div>
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <div class="border rounded p-3 h-100">
                                                        <small class="text-muted d-block">Projet PFE</small>
                                                        <strong id="projetAffiche">Télémédecine Intelligente</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ACTIVITES -->
                        <div class="tab-pane fade" id="activites">
                            <div class="card border">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Activités récentes</h5>

                                    <div class="mb-3 border-bottom pb-3">
                                        <h6 class="mb-1">Mise à jour du profil</h6>
                                        <p class="text-muted mb-1">Les informations personnelles ont été modifiées.</p>
                                        <small class="text-muted">Il y a 2 heures</small>
                                    </div>

                                    <div class="mb-3 border-bottom pb-3">
                                        <h6 class="mb-1">Ajout d’un projet PFE</h6>
                                        <p class="text-muted mb-1">Le projet Télémédecine Intelligente a été ajouté.</p>
                                        <small class="text-muted">Hier</small>
                                    </div>

                                    <div>
                                        <h6 class="mb-1">Connexion au tableau de bord</h6>
                                        <p class="text-muted mb-1">Accès au système administrateur.</p>
                                        <small class="text-muted">Il y a 3 jours</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PROJETS -->
                        <div class="tab-pane fade" id="projets">
                            <div class="card border">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Mes projets</h5>

                                    <div class="border rounded p-3 mb-3">
                                        <h6 class="mb-1">Plateforme de Télémédecine Intelligente</h6>
                                        <p class="text-muted mb-0">
                                            Application web dédiée à la gestion des patients, médecins, dossiers médicaux et rendez-vous.
                                        </p>
                                    </div>

                                    <div class="border rounded p-3">
                                        <h6 class="mb-1">TaskFlow</h6>
                                        <p class="text-muted mb-0">
                                            Plateforme de gestion de projets, tâches et utilisateurs.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- DOCUMENTS -->
                        <div class="tab-pane fade" id="documents">
                            <div class="card border">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Documents</h5>

                                    <div class="border rounded p-3 mb-3">
                                        <h6 class="mb-1">Rapport PFE</h6>
                                        <p class="text-muted mb-0">Version préliminaire du rapport de fin d’études.</p>
                                    </div>

                                    <div class="border rounded p-3">
                                        <h6 class="mb-1">Présentation soutenance</h6>
                                        <p class="text-muted mb-0">Slides de présentation du projet de télémédecine.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- MODAL MODIFIER -->
<div class="modal fade" id="modifierProfilModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier le profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="formProfil">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom complet</label>
                            <input type="text" class="form-control" id="nomInput" value="{{ Auth::user()->name }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="text" class="form-control" id="mobileInput" value="+216 00 000 000">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="emailInput" value="{{ Auth::user()->email }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Localisation</label>
                            <input type="text" class="form-control" id="villeInput" value="Sfax, Tunisie">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Spécialité</label>
                            <input type="text" class="form-control" id="specialiteInput" value="Big Data et Analyse de Données">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fonction</label>
                            <input type="text" class="form-control" id="fonctionInput" value="Étudiante / Développeuse web">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Technologies</label>
                            <input type="text" class="form-control" id="technologiesInput" value="Laravel, PHP, MySQL, Bootstrap">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Projet PFE</label>
                            <input type="text" class="form-control" id="projetInput" value="Télémédecine Intelligente">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">À propos</label>
                            <textarea class="form-control" rows="5" id="aproposInput">Bonjour, je suis {{ Auth::user()->name }}, étudiante en Sciences Informatiques, spécialisée en Big Data et analyse de données à l’ISIMS. Dans le cadre de mon Projet de Fin d’Études, je développe une plateforme de télémédecine intelligente visant à améliorer la gestion des patients, des médecins, des rendez-vous et des dossiers médicaux. Passionnée par le développement web, je cherche à concevoir des solutions innovantes et utiles dans le domaine de la santé.</textarea>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-success" onclick="enregistrerProfil()">Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<style>
    .profile-nav .nav-link {
        color: #fff;
        background: transparent;
        border: 1px solid transparent;
        margin-right: 8px;
    }

    .profile-nav .nav-link.active {
        background-color: rgba(255,255,255,0.18);
        color: #fff;
        border-color: rgba(255,255,255,0.25);
    }

    .profile-nav .nav-link:hover {
        color: #fff;
        border-color: rgba(255,255,255,0.25);
    }
    
    svg {
        width: 180px !important;
        height: 180px !important;
    }
</style>

<script>
    function enregistrerProfil() {
        document.getElementById('nomAffiche').innerText = document.getElementById('nomInput').value;
        document.getElementById('mobileAffiche').innerText = document.getElementById('mobileInput').value;
        document.getElementById('emailAffiche').innerText = document.getElementById('emailInput').value;
        document.getElementById('villeAffiche').innerText = document.getElementById('villeInput').value;
        document.getElementById('specialiteAffiche').innerText = document.getElementById('specialiteInput').value;
        document.getElementById('fonctionAffiche').innerText = document.getElementById('fonctionInput').value;
        document.getElementById('technologiesAffiche').innerText = document.getElementById('technologiesInput').value;
        document.getElementById('projetAffiche').innerText = document.getElementById('projetInput').value;
        document.getElementById('aproposAffiche').innerText = document.getElementById('aproposInput').value;

        let modal = bootstrap.Modal.getInstance(document.getElementById('modifierProfilModal'));
        modal.hide();
    }
</script>

@endsection