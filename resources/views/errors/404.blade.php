<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>404 - Page non trouvée</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            font-family: Arial, sans-serif;
            text-align: center;
        }

        .container { padding: 2rem; }

        .illustration {
            width: 160px;
            margin: 0 auto 1.2rem;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(-10px); }
        }

        .badge {
            background: rgba(255,255,255,0.15);
            color: white;
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 13px;
            display: inline-block;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .error-code {
            font-size: 100px;
            color: white;
            font-weight: bold;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        h2 {
            font-size: 22px;
            margin-bottom: 0.8rem;
            color: white;
        }

        p {
            color: rgba(255,255,255,0.7);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .btn-home {
            background: #1D9E75;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 15px;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .btn-home:hover {
            background: #0F6E56;
            color: white;
        }

        /* Étoiles décoratives */
        .stars {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            overflow: hidden;
            pointer-events: none;
        }
        .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            animation: twinkle 2s infinite alternate;
        }
        @keyframes twinkle {
            0%   { opacity: 0.2; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body>

    {{-- Étoiles décoratives --}}
    <div class="stars">
        <div class="star" style="width:3px;height:3px;top:10%;left:15%;animation-delay:0s"></div>
        <div class="star" style="width:2px;height:2px;top:20%;left:80%;animation-delay:0.5s"></div>
        <div class="star" style="width:4px;height:4px;top:70%;left:10%;animation-delay:1s"></div>
        <div class="star" style="width:2px;height:2px;top:50%;left:90%;animation-delay:0.3s"></div>
        <div class="star" style="width:3px;height:3px;top:85%;left:60%;animation-delay:0.8s"></div>
        <div class="star" style="width:2px;height:2px;top:30%;left:40%;animation-delay:1.2s"></div>
        <div class="star" style="width:3px;height:3px;top:60%;left:70%;animation-delay:0.6s"></div>
        <div class="star" style="width:2px;height:2px;top:15%;left:55%;animation-delay:1.5s"></div>
    </div>

    <div class="container">

        {{-- Illustration médecin SVG --}}
        <div class="illustration">
            <svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg">
                {{-- Tête --}}
                <circle cx="90" cy="55" r="28" fill="#FAC775"/>
                {{-- Yeux --}}
                <circle cx="80" cy="51" r="3" fill="#444"/>
                <circle cx="100" cy="51" r="3" fill="#444"/>
                {{-- Sourire --}}
                <path d="M82 63 Q90 70 98 63" fill="none" stroke="#633806" stroke-width="2" stroke-linecap="round"/>
                {{-- Blouse --}}
                <rect x="58" y="80" width="64" height="60" rx="12" fill="white" stroke="#1D9E75" stroke-width="2"/>
                {{-- Croix médicale --}}
                <rect x="85" y="92" width="10" height="3" rx="1.5" fill="#1D9E75"/>
                <rect x="88" y="89" width="4" height="9" rx="1.5" fill="#1D9E75"/>
                {{-- Stéthoscope --}}
                <path d="M78 105 Q72 120 80 127 Q90 133 100 127 Q108 120 102 105"
                      fill="none" stroke="#1D9E75" stroke-width="2.5" stroke-linecap="round"/>
                <circle cx="90" cy="133" r="5" fill="#1D9E75"/>
                {{-- Bras --}}
                <rect x="34" y="82" width="24" height="13" rx="6" fill="white" stroke="#1D9E75" stroke-width="2"/>
                <rect x="122" y="82" width="24" height="13" rx="6" fill="white" stroke="#1D9E75" stroke-width="2"/>
                {{-- Ligne ECG --}}
                <polyline
                    points="15,170 32,170 40,152 50,185 60,152 70,185 80,170 165,170"
                    fill="none" stroke="#1D9E75" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round" opacity="0.6"/>
            </svg>
        </div>

        {{-- Badge --}}
        <div class="badge">VSS — Virtual Sahha Solutions</div>

        {{-- Code erreur --}}
        <div class="error-code">404</div>

        {{-- Message --}}
        <h2>Page non trouvée</h2>
        <p>
            La page que vous recherchez n'existe pas ou a été déplacée.<br>
            Vérifiez l'URL ou retournez à l'accueil.
        </p>

        {{-- Bouton --}}
        <a href="{{ url('/liste-medecin') }}" class="btn-home">
            &#8962; Retour à l'accueil
        </a>

    </div>
</body>
</html>