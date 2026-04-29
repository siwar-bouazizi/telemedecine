@extends('theme')

@section('title')
Dashboard
@endsection

@section('contenu')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Tableau de bord administrateur</h4>
        </div>
    </div>
</div>

<!-- Barre du haut -->

<!-- Cartes statistiques -->
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total(s) Admin</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                            <span class="counter-value" data-target="{{$countadmin}}">{{$countadmin}}</span>
                        </h4>
                        <a href="/liste-admin" class="text-decoration-underline">Afficher admin(s)</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                         <span class="avatar-title bg-success text-white rounded fs-3">
                            <i class="bx bx-user-pin"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total patient(s)</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                            <span class="counter-value" data-target="{{$countpatient}}">{{$countpatient}}</span>
                        </h4>
                        <a href="/liste-patient" class="text-decoration-underline">Afficher patient(s)</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-info text-white rounded fs-3">
                            <i class="bx bx-user-voice"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total medecin(s)</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                            <span class="counter-value" data-target="{{$countmedecin}}">{{$countmedecin}}</span>
                        </h4>
                        <a href="/liste-medecin" class="text-decoration-underline">Afficher medecin(s)</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-warning text-white rounded fs-3">
                            <i class= " bx bx-street-view"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Diagnostic</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                            <span class="counter-value" data-target="{{$countdiagnostic}}">{{$countdiagnostic}}</span>
                        </h4>
                        <a href="/liste-diagonstic" class="text-decoration-underline">Afficher diagnostic(s)</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-primary text-white rounded fs-3">
                            <i class="bx bx-copy-alt"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Graphiques -->
<div class="row">
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header border-0 align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Statistiques des rendez-vous</h4>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="flex-grow-1">
                        <h3 class="mb-0">396</h3>
                        <p class="text-muted mb-0">Confirmés</p>
                    </div>
                    <div class="flex-shrink-0">
                        <h3 class="mb-0 text-danger">120</h3>
                        <p class="text-muted mb-0">Annulés</p>
                    </div>
                </div>
                <canvas id="rendezvousChart" height="220"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-header border-0 align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Évolution des prescriptions</h4>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="flex-grow-1">
                        <h3 class="mb-0">246</h3>
                        <p class="text-muted mb-0">Validées</p>
                    </div>
                    <div class="flex-shrink-0">
                        <h3 class="mb-0 text-warning">90</h3>
                        <p class="text-muted mb-0">En attente</p>
                    </div>
                </div>
                <canvas id="prescriptionChart" height="220"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-header border-0 align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Répartition des acteurs</h4>
            </div>
            <div class="card-body">
                <canvas id="acteurChart" height="220"></canvas>
                <div class="mt-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="ri-checkbox-blank-circle-fill text-primary me-1"></i> Assurance</span>
                        <span>45%</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="ri-checkbox-blank-circle-fill text-info me-1"></i> Patient</span>
                        <span>35%</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span><i class="ri-checkbox-blank-circle-fill text-warning me-1"></i> Médecin</span>
                        <span>20%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Répertoire + actions rapides -->
<div class="row">
    <div class="col-xl-9">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Répertoire des trajectoires</h4>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6 col-lg-4">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm me-3">
                                    <span class="avatar-title bg-info-subtle text-info rounded-circle">
                                        <i class="bx bx-street-view"></i>
                                    </span>
                                </div>
                                <div>
                                    <h5 class="mb-1"> {{ $medecinData ? $medecinData->name : 'Aucun médecin' }}</h5>
                                    <p class="text-muted mb-0"> {{ $medecinData ? $medecinData->biographie : '' }}</p>
                                </div>
                            </div>
                            <p class="mb-2">Progression</p>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-info" style="width: 85%"></div>
                            </div>
                            <div class="text-end mt-2"><strong>85%</strong></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm me-3">
                                    <span class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                        <i class="bx bx-user-voice"></i>
                                    </span>
                                </div>
                              <div>
    <p class="text-muted mb-0">
        {{ $patientData ? $patientData->groupe_sanguin : '' }}
    </p>

    <h5 class="mb-1">
        {{ $patientData ? $patientData->name : 'Aucun patient' }}
    </h5>
</div>
</div>
                            <p class="mb-2">État du dossier</p>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-primary" style="width: 72%"></div>
                            </div>
                            <div class="text-end mt-2"><strong>72%</strong></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm me-3">
                                    <span class="avatar-title bg-success-subtle text-success rounded-circle">
                                        <i class="bx bx-terminal"></i>
                                    </span>
                                </div>
                                   <div>
                            <p class="text-muted mb-0 small">
                               Taux remboursement : {{ $assuranceData?->taux_remboursement ?? 0 }}% </p>
    

                      <h5 class="mb-1"> {{ $assuranceData?->name ?? 'Aucune assurance' }} </h5>
        
    
                               </div>
                            </div>
                            <p class="mb-2">Validation</p>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-success" style="width: 90%"></div>
                            </div>
                            <div class="text-end mt-2"><strong>90%</strong></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm me-3">
                                    <span class="avatar-title bg-warning-subtle text-warning rounded-circle">
                                        <i class="bx bx-book-content"></i>
                                    </span>
                                </div>
                                <div>
                                    <h5 class="mb-1">Dossier médical</h5>
                                    <p class="text-muted mb-0"> {{ $dossierData ? $dossierData->antecedents_medicaux : 'Aucun dossier médical' }}</p>
                                </div>
                            </div>
                            <p class="mb-2">Complétion</p>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-warning" style="width: 68%"></div>
                            </div>
                            <div class="text-end mt-2"><strong>68%</strong></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm me-3">
                                    <span class="avatar-title bg-danger-subtle text-danger rounded-circle">
                                        <i class="bx bx-registered"></i>
                                    </span>
                                </div>
                                <div>
                                    <h5 class="mb-1">Rendez-vous</h5>
                                    <p class="text-muted mb-0"> {{ $rendezvousData ? $rendezvousData->type_consultation : 'Aucun rendez-vous' }}</p>
                                </div>
                            </div>
                            <p class="mb-2">Confirmation</p>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-danger" style="width: 82%"></div>
                            </div>
                            <div class="text-end mt-2"><strong>82%</strong></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm me-3">
                                    <span class="avatar-title bg-secondary-subtle text-secondary rounded-circle">
                                        <i class="bx bx-spreadsheet"></i>
                                    </span>
                                </div>
                                <div>
                                    <h5 class="mb-1">Prescription</h5>
                                    <p class="text-muted mb-0">{{ $prescriptionData ? $prescriptionData->medicaments : 'Aucune prescription' }}</p>
                                </div>
                            </div>
                            <p class="mb-2">Traitement</p>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-secondary" style="width: 76%"></div>
                            </div>
                            <div class="text-end mt-2"><strong>76%</strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activités récentes -->
                <!-- Activités récentes -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Activités récentes</h4>
            </div>
            <div class="card-body">
                <div class="acitivity-timeline acitivity-main">
                    @forelse($activities as $activity)
                        <div class="acitivity-item d-flex mb-3">
                            <div class="flex-shrink-0 avatar-xs acitivity-avatar">
                                <div class="avatar-title rounded-circle
                                    @if($activity->type == 'patient') bg-primary-subtle text-primary
                                    @elseif($activity->type == 'rendezvous') bg-success-subtle text-success
                                    @elseif($activity->type == 'dossier') bg-warning-subtle text-warning
                                    @elseif($activity->type == 'prescription') bg-info-subtle text-info
                                    @else bg-secondary-subtle text-secondary
                                    @endif">
                                    
                                    @if($activity->type == 'patient')
                                        <i class="ri-user-add-line"></i>
                                    @elseif($activity->type == 'rendezvous')
                                        <i class="bx bx-registered"></i>
                                    @elseif($activity->type == 'dossier')
                                        <i class="bx bx-book-content"></i>
                                    @elseif($activity->type == 'prescription')
                                        <i class="bx bx-spreadsheet"></i>
                                    @else
                                        <i class="bx bx-book-content"></i>
                                    @endif
                                </div>
                            </div>

                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">{{ $activity->titre }}</h6>
                                <p class="text-muted mb-1">{{ $activity->description }}</p>
                                <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Aucune activité récente.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="col-xl-3">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Actions rapides</h4>
            </div>
            <div class="card-body d-grid gap-3">
                <a href="/ajouter-patient" class="btn btn-primary">
                    <i class="bx bx-user-voice"></i> Ajouter patient
                </a>
                <a href="/ajouter-medecin" class="btn btn-primary">
                    <i class="bx bx-street-view"></i> Ajouter médecin
                </a>
                <a href="/ajouter-rendez-vous" class="btn btn-primary">
                    <i class="bx bx-registered"></i> Ajouter rendez-vous
                </a>
                <a href="/ajouter-prescription" class="btn btn-primary">
                    <i class="bx bx-spreadsheet"></i> Ajouter prescription
                </a>
                <a href="/ajouter-dossier-medicale" class="btn btn-primary">
                    <i class="bx bx-book-content"></i> Ajouter dossier médical
                </a>
                <a href="/ajouter-assurance" class="btn btn-primary">
                    <i class="bx bx-terminal"></i> Ajouter assurance
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const rdvCtx = document.getElementById('rendezvousChart');
    if (rdvCtx) {
        new Chart(rdvCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                datasets: [
                    {
                        label: 'Confirmés',
                        data: [20, 35, 50, 70, 95, 140],
                        borderColor: '#5b73e8',
                        backgroundColor: 'rgba(91,115,232,0.15)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Annulés',
                        data: [5, 8, 15, 25, 45, 75],
                        borderColor: '#f06548',
                        backgroundColor: 'rgba(240,101,72,0.10)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'top' } }
            }
        });
    }

    const prescriptionCtx = document.getElementById('prescriptionChart');
    if (prescriptionCtx) {
        new Chart(prescriptionCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                datasets: [
                    {
                        label: 'Validées',
                        data: [10, 25, 40, 42, 55, 50],
                        borderColor: '#299cdb',
                        backgroundColor: 'rgba(41,156,219,0.12)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'En attente',
                        data: [8, 20, 28, 30, 40, 55],
                        borderColor: '#f7b84b',
                        backgroundColor: 'rgba(247,184,75,0.12)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'top' } }
            }
        });
    }

    const acteurCtx = document.getElementById('acteurChart');
    if (acteurCtx) {
        new Chart(acteurCtx, {
            type: 'doughnut',
            data: {
                labels: ['Assurance', 'Patient', 'Médecin'],
                datasets: [{
                    data: [45, 35, 20],
                    backgroundColor: ['#5b73e8', '#34c38f', '#f7b84b'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

});
</script>
@endsection
    
    
