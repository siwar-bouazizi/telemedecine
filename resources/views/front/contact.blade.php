@extends('front.index')

@section('content')

<section class="py-5" style="background:#f4f7fb; min-height:90vh;">
    <div class="container py-5">
        <div class="row align-items-center g-5">

            <!-- LEFT -->
            <div class="col-lg-6">
                <p style="color:#45a6a8; font-weight:600;">• RESTEZ EN CONTACT</p>

                <h1 class="fw-bold mb-3" style="font-size:48px; color:#0f172a;">
                    Contactez-nous
                </h1>

                <p style="color:#64748b; font-size:17px; line-height:1.8;">
                    Vous avez une question, une suggestion ou vous souhaitez en savoir plus ?
                    N'hésitez pas à nous contacter.
                </p>

                <!-- Info -->
                <div class="mt-4">

                    <div class="d-flex align-items-center mb-3">
                        <div style="background:#45a6a8; width:45px; height:45px; border-radius:50%; display:flex; align-items:center; justify-content:center; color:white;">
                            <i class="uil uil-envelope"></i>
                        </div>
                        <div class="ms-3">
                            <b>Email</b><br>
                            contact@vsahha.com
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div style="background:#45a6a8; width:45px; height:45px; border-radius:50%; display:flex; align-items:center; justify-content:center; color:white;">
                            <i class="uil uil-phone"></i>
                        </div>
                        <div class="ms-3">
                            <b>Téléphone</b><br>
                            +216 27 123 456
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div style="background:#45a6a8; width:45px; height:45px; border-radius:50%; display:flex; align-items:center; justify-content:center; color:white;">
                            <i class="uil uil-map-marker"></i>
                        </div>
                        <div class="ms-3">
                            <b>Adresse</b><br>
                            Tunis, Tunisie
                        </div>
                    </div>

                </div>
            </div>

            <!-- RIGHT FORM -->
            <div class="col-lg-6">
                <div style="background:white; padding:35px; border-radius:18px; box-shadow:0 10px 30px rgba(0,0,0,0.08);">

                    <h3 class="fw-bold mb-4">Envoyez-nous un message</h3>

                    @if(session('message'))
                        <div class="alert alert-success">
                            {{ session('message') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Votre nom" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Votre email" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <input type="text" name="sujet" class="form-control" placeholder="Sujet" required>
                        </div>

                        <div class="mb-3">
                            <textarea name="message" class="form-control" rows="5" placeholder="Votre message" required></textarea>
                        </div>

                        <button type="submit" class="w-100" style="
                            background:#45a6a8;
                            color:white;
                            border:none;
                            padding:12px;
                            border-radius:8px;
                            font-weight:600;
                        ">
                            ✈️ Envoyer le message
                        </button>

                    </form>

                    <p class="mt-3 text-center" style="color:#94a3b8;">
                        🔒 Vos données sont sécurisées
                    </p>

                </div>
            </div>

        </div>

        <!-- FEATURES -->
        <div class="row mt-5 text-center">

            <div class="col-md-3">
                <h5>⏱ Réponse rapide</h5>
                <p>Réponse rapide à vos messages</p>
            </div>

            <div class="col-md-3">
                <h5>🔒 Confidentialité</h5>
                <p>Vos données sont protégées</p>
            </div>

            <div class="col-md-3">
                <h5>🎧 Support dédié</h5>
                <p>Nous sommes à votre écoute</p>
            </div>

            <div class="col-md-3">
                <h5>👨‍⚕️ Service pro</h5>
                <p>Qualité et confiance</p>
            </div>

        </div>

    </div>
</section>

@endsection