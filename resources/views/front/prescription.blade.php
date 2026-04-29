<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demande de prescription</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f8ff;
            color: #17233c;
        }

        .navbar {
            height: 80px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 60px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        .logo img {
            width: 130px;
        }

        .menu a {
            margin: 0 18px;
            text-decoration: none;
            color: #17233c;
            font-weight: 600;
        }

        .menu .active {
            background: #4f63f6;
            color: white;
            padding: 14px 22px;
            border-radius: 8px;
        }

        .hero {
            padding: 55px 90px 30px;
        }

        .title-box {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .title-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #e7ecff;
            color: #4f63f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        h1 {
            margin: 0;
            font-size: 32px;
        }

        .subtitle {
            color: #66708a;
            margin-top: 10px;
        }

        .success {
            margin-top: 30px;
            background: #eefcf3;
            border: 1px solid #6ed89a;
            color: #06923e;
            padding: 18px 25px;
            border-radius: 8px;
            width: 58%;
            font-size: 17px;
        }

        .success i {
            margin-right: 10px;
        }

        .main-card {
            margin-top: 30px;
            background: white;
            border-radius: 14px;
            display: grid;
            grid-template-columns: 60% 40%;
            box-shadow: 0 12px 35px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .form-side {
            padding: 40px;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 10px;
            margin-top: 20px;
        }

        .input-group {
            display: flex;
            border: 1px solid #cdd6e5;
            border-radius: 8px;
            overflow: hidden;
            background: white;
        }

        .input-group span {
            width: 55px;
            background: #eef3ff;
            color: #4f63f6;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        input, select, textarea {
            width: 100%;
            border: none;
            outline: none;
            padding: 17px;
            font-size: 15px;
            color: #17233c;
        }

        textarea {
            height: 130px;
            resize: none;
        }

        .btn {
            margin-top: 25px;
            background: #4f63f6;
            color: white;
            border: none;
            padding: 16px 32px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn i {
            margin-right: 10px;
        }

        .image-side {
            padding: 35px;
            background: linear-gradient(135deg, #f8fbff, #edf5ff);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .image-side img {
            width: 100%;
            max-width: 380px;
            margin: auto;
        }

        .help h3 {
            color: #4f63f6;
        }

        .help p {
            color: #4d5875;
            font-size: 15px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            padding: 35px 90px;
            background: white;
            margin-top: 35px;
            border-top: 1px solid #e5e9f2;
        }

        .feature {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .feature i {
            font-size: 30px;
            color: #4f63f6;
        }

        .feature h4 {
            margin: 0;
        }

        .feature p {
            margin: 5px 0 0;
            color: #66708a;
            font-size: 14px;
        }

        footer {
            text-align: center;
            padding: 22px;
            color: #66708a;
            background: white;
            border-top: 1px solid #e5e9f2;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="logo">
        <img src="{{ asset('assets/images/logo-dark.png') }}" alt="VSS" alt="Logo">
    </div>

    <div class="menu">
        <a href="#">Accueil</a>
        <a href="#">À propos</a>
        <a href="#">Qui nous servons</a>
        <a href="#">Services</a>
        <a href="#">Contact</a>
        <a href="#" class="active">Prescription</a>
    </div>
</nav>

<section class="hero">

    <div class="title-box">
        <div class="title-icon">
            <i class="fa-solid fa-file-prescription"></i>
        </div>

        <div>
            <h1>Demande de prescription</h1>
            <p class="subtitle">
                Remplissez le formulaire ci-dessous pour envoyer votre demande de prescription à un médecin qualifié.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="main-card">

        <div class="form-side">
            <form method="POST" action="#">
                @csrf

                <label>Type de maladie</label>
                <div class="input-group">
                    <span><i class="fa-solid fa-virus"></i></span>
                    <input type="text" name="type_maladie" placeholder="Entrez le type de maladie">
                </div>

                <label>Choisir médecin</label>
                <div class="input-group">
                    <span><i class="fa-solid fa-user-doctor"></i></span>
                       <select name="medecin_id" class="form-control mb-3" required>
    <option value="">Choisir médecin</option>

    @foreach($medecins as $medecin)
        <option value="{{ $medecin->id }}">
            Dr. {{ $medecin->name }}
            - {{ $medecin->biographie ?? 'Spécialité non définie' }}
            - Disponibilité: {{ $medecin->disponibilite ?? 'Non définie' }}
        </option>
    @endforeach
</select>
                </div>

                <label>Description</label>
                <div class="input-group">
                    <span><i class="fa-solid fa-pen"></i></span>
                    <textarea name="description" placeholder="Décrivez votre état de santé, vos symptômes, et toute information utile..."></textarea>
                </div>

                <button type="submit" class="btn">
                    <i class="fa-solid fa-paper-plane"></i>
                    Envoyer
                </button>
            </form>
        </div>

        <div class="image-side">
            <img src="{{ asset('assets/images/prescription.png') }}" alt="Prescription">

            <div class="help">
                <h3>Besoin d’aide ?</h3>
                <p><i class="fa-solid fa-shield-halved"></i> Votre demande sera envoyée au médecin choisi.</p>
                <p><i class="fa-solid fa-clock"></i> Vous recevrez une réponse après validation.</p>
                <p><i class="fa-solid fa-lock"></i> Vos informations sont confidentielles et sécurisées.</p>
            </div>
        </div>

    </div>
</section>

<section class="features">
    <div class="feature">
        <i class="fa-solid fa-shield-heart"></i>
        <div>
            <h4>Confidentialité</h4>
            <p>Vos données sont protégées</p>
        </div>
    </div>

    <div class="feature">
        <i class="fa-solid fa-clock"></i>
        <div>
            <h4>Réponse rapide</h4>
            <p>Réponse sous 24h</p>
        </div>
    </div>

    <div class="feature">
        <i class="fa-solid fa-user-doctor"></i>
        <div>
            <h4>Médecins qualifiés</h4>
            <p>Des professionnels à votre écoute</p>
        </div>
    </div>

    <div class="feature">
        <i class="fa-solid fa-headset"></i>
        <div>
            <h4>Support 24/7</h4>
            <p>Nous sommes là pour vous aider</p>
        </div>
    </div>
</section>

<footer>
    © 2026 VSS - Virtual Santé Solutions. Tous droits réservés.
</footer>

</body>
</html>