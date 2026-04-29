@extends('front.index')

@section('content')

<style>
    body {
        background: #f4f8ff;
    }

    .doctors-page {
        padding: 60px 20px;
    }

    .speciality-section {
        background: #fff9fb;
        border: 1px solid #ffd0d8;
        border-radius: 25px;
        padding: 30px;
        margin-bottom: 35px;
    }

    .speciality-header {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 30px;
    }

    .speciality-icon {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        background: #ff4f78;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 35px;
    }

    .speciality-header h2 {
        font-weight: 800;
        color: #06132d;
        margin: 0;
    }

    .speciality-header p {
        color: #7b8494;
        margin: 5px 0 0;
    }

    .doctor-card {
        background: white;
        border-radius: 18px;
        padding: 30px 25px;
        text-align: center;
        height: 100%;
        border: 1px solid #e8edf5;
        box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        transition: 0.3s;
    }

    .doctor-card:hover {
        transform: translateY(-5px);
    }

    .doctor-img {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 20px;
    }

    .doctor-card h4 {
        font-weight: 800;
        color: #06132d;
        margin-bottom: 5px;
    }

    .doctor-card .specialite {
        color: #ff2f62;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .doctor-card p {
        color: #26364d;
        min-height: 60px;
        font-size: 16px;
    }

    .doctor-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 25px;
    }

    .btn-profile {
        border: 2px solid #246bff;
        color: #246bff;
        background: white;
        padding: 12px 45px;
        border-radius: 8px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-profile:hover {
        background: #246bff;
        color: white;
    }

    .btn-rdv {
        background: #17b978;
        color: white;
        padding: 13px 45px;
        border-radius: 8px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-rdv:hover {
        background: #119965;
        color: white;
    }
</style>

<section class="doctors-page">
    <div class="container-fluid">

        @foreach($specialites as $specialite => $docteurs)

            <div class="speciality-section">

                <div class="speciality-header">
                    <div class="speciality-icon">
                        @if(strtolower($specialite) == 'cardiologie')
                            ❤
                        @elseif(strtolower($specialite) == 'neurologie')
                            🧠
                        @elseif(strtolower($specialite) == 'dermatologie')
                            🩺
                        @else
                            👨‍⚕️
                        @endif
                    </div>

                    <div>
                        <h2>{{ $specialite ?: 'Médecin généraliste' }}</h2>
                        <p>Nos meilleurs {{ strtolower($specialite ?: 'médecins') }} à votre service</p>
                    </div>
                </div>

                <div class="row g-4">

                    @foreach($docteurs as $docteur)

                        <div class="col-lg-4 col-md-6">
                            <div class="doctor-card">

                         @if(strtolower(trim($docteur->sexe)) == 'homme')
    <img src="{{ asset('assets/images/avatar-homme.png') }}" class="doctor-img">
@else
    <img src="{{ asset('assets/images/avatar-femme.png') }}" class="doctor-img">
@endif



                                <h4>Dr. {{ $docteur->name }}</h4>

                                  <div class="specialite">
    {{ ucfirst($specialite) }}
</div>
                                <p>
@php
    $general = [
        "Médecin généraliste expérimenté en soins primaires.",
        "Spécialiste en consultation générale et suivi des patients.",
        "Expert en diagnostic et traitement des maladies courantes.",
        "Médecin dédié au suivi médical et à la prévention."
    ];

    $dermato = [
        "Spécialiste du traitement des maladies de la peau.",
        "Expert en dermatologie clinique et esthétique.",
        "Médecin spécialisé dans les soins dermatologiques avancés."
    ];

    $cardio = [
        "Spécialiste des maladies cardiaques.",
        "Expert en cardiologie et suivi cardiovasculaire.",
        "Diagnostic et traitement des troubles du cœur.",
        "Médecin spécialisé en hypertension et maladies cardiaques."
    ];
@endphp

@if(strtolower($specialite) == 'dermatologue')
    {{ $dermato[$loop->index % count($dermato)] }}

@elseif(strtolower($specialite) == 'cardiologue')
    {{ $cardio[$loop->index % count($cardio)] }}

@else
    {{ $general[$loop->index % count($general)] }}
@endif
</p>
</p>


                                <div class="doctor-buttons">
                                    <a href="{{ route('doctor.profile', $docteur->id) }}" class="btn-profile">
                                        View profile
                                    <a href="{{ route('front.rdv.create', $docteur->id) }}" class="btn-rdv">Prendre rendez-vous </a>
                            
                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>

            </div>

        @endforeach

    </div>
</section>

@endsection