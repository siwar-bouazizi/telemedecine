@extends('front.index')

@section('content')

<section style="background:#f4f7fb; min-height:80vh; padding:70px 0;">
    <div class="container">
        <div class="card border-0 shadow-sm p-5" style="border-radius:25px;">
            <div class="row align-items-center">

                <div class="col-md-6">
                    <h1 style="font-weight:800; color:#263238;">
                        Bienvenue patient
                    </h1>

                    <p style="font-size:18px; color:#6c757d; line-height:1.8;">
                        Consultez les médecins disponibles et prenez rendez-vous
                        facilement en ligne.
                    </p>

                    <a href="{{ route('front.doctors') }}"
                       class="btn text-white mt-3"
                       style="background:#12b886; padding:14px 32px; border-radius:12px; font-weight:600;">
                        Voir les docteurs
                    </a>
                </div>

               <div class="col-md-6 text-center" style="position:relative; z-index:10;">
             <img src="https://images.unsplash.com/photo-1576765608866-5b51046452be?auto=format&fit=crop&w=800&q=60"
     alt="Consultation médecin patient"
     style="max-width:420px; width:100%; border-radius:20px;">
</div>
                

            </div>
        </div>
    </div>
</section>

@endsection