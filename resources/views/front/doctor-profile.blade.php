@extends('front.index')

@section('content')

<section style="background:#f6f8fc; padding:50px 0;">
    <div class="container">

        <a href="{{ route('front.doctors') }}" style="text-decoration:none; color:#333;">
            ← Retour
        </a>

        <div class="d-flex align-items-center mt-3 mb-4">
            <div style="width:55px;height:55px;border-radius:50%;background:#ff5c7c;color:white;
                        display:flex;align-items:center;justify-content:center;font-size:25px;margin-right:15px;">
                ❤️
            </div>
            <div>
                <h2 class="fw-bold mb-0">{{ $docteur->specialite ?? 'Médecin' }}</h2>
                <p class="text-muted mb-0">Découvrez le profil détaillé du médecin</p>
            </div>
        </div>

        <div class="card shadow-sm border-0 p-4" style="border-radius:15px;">
            <div class="row align-items-center">

                <div class="col-md-3 text-center">
                    
            @php
    
        $name = strtolower(str_replace('dr.', '', $docteur->name));
        $prenom = trim(explode(' ', $name)[0]);

        $sexe = strtolower($docteur->sexe ?? '');

        $nomsFemmes = ['siwar', 'rimma', 'issra', 'mariem', 'salma', 'ines', 'amira', 'sana', 'asma', 'hela', 'ons'];

        $isFemme = $sexe == 'femme' || in_array($prenom, $nomsFemmes);
    @endphp

   

    @if($isFemme)
        <img src="{{ asset('assets/images/avatar-femme.png') }}"
             style="width:150px;height:150px;border-radius:50%;object-fit:cover;">
    @else
        <img src="{{ asset('assets/images/avatar-homme.png') }}"
             style="width:150px;height:150px;border-radius:50%;object-fit:cover;">
    @endif

</div>
</div>
                <div class="col-md-9">
                    <h3 class="fw-bold mb-1">Dr. {{ $docteur->name }}</h3>

                    <p style="color:#ff4f7b; font-weight:700;">
                        {{ $docteur->specialite ?? 'Médecin généraliste' }}
                    </p>

                    <p style="font-size:16px; line-height:1.8; color:#444;">
                        Dr. {{ $docteur->name }} est un médecin spécialisé en
                        {{ $docteur->specialite ?? 'médecine générale' }}. 
                        Il assure un suivi médical personnalisé, accompagne les patients
                        dans leur parcours de soins et propose des consultations adaptées
                        selon l’état de santé de chaque patient.
                    </p>

                    <p><strong>Email :</strong> {{ $docteur->email }}</p>
   

@php
$telephones = [
    1 => '+216 55 111 111',
    2 => '+216 55 222 222',
    3 => '+216 55 333 333',
    4 => '+216 55 444 444',
    5 => '+216 55 555 555',
];
@endphp

<p>
    <strong>Téléphone :</strong>
    {{ $telephones[$docteur->id] ?? '+216 55 000 000' }}
</p>

                        

<p>
   
</p>
                    <p><strong>Disponibilité :</strong> {{ $docteur->disponibilite ?? 'Non disponible' }}</p>

                   
                </div>

            </div>
        </div>

    </div>
</section>

@endsection