<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Vérification email</title>
</head>
<body>
    <h2>Vérifiez votre adresse email</h2>

    @if (session('message'))
        <p style="color: green;">{{ session('message') }}</p>
    @endif

    <p>Un email de confirmation vous a été envoyé.</p>
    <p>Cliquez sur le lien dans votre boîte mail pour activer votre compte.</p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">Renvoyer le lien</button>
    </form>
</body>
</html>