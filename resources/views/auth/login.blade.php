@extends('themeLogin')

@section('contenu')

<form method="POST" action="{{ route('show.qr') }}">
    @csrf

    <div class="row mb-3">
        <label for="email" class="col-md-4 col-form-label text-md-end">Email Address</label>

        <div class="col-md-6">
            <input id="email" type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   name="email"
                   value="{{ $email ?? old('email') }}"
                   required
                   autocomplete="email"
                   autofocus>

            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label for="password" class="col-md-4 col-form-label text-md-end">Password</label>

        <div class="col-md-6">
            <input id="password" type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   name="password"
                   required
                   autocomplete="current-password">

            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6 offset-md-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">
                    Remember Me
                </label>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-8 offset-md-4">
            <button type="submit" class="btn btn-primary">
                FA / Afficher QR
            </button>
        </div>
    </div>
</form>

@if(!empty($showQr) && !empty($qrCodeImage))
    <div class="text-center mb-3">
        <p><strong>Scanner avec Google Authenticator</strong></p>
        {!! $qrCodeImage !!}
    </div>

    <form method="POST" action="{{ route('login.verify2fa') }}">
        @csrf

        <input type="hidden" name="email" value="{{ $email ?? old('email') }}">
        <input type="hidden" name="password" value="{{ $password ?? '' }}">

        <div class="row mb-3">
            <label for="one_time_password" class="col-md-4 col-form-label text-md-end">Code 2FA</label>

            <div class="col-md-6">
                <input id="one_time_password" type="text"
                       class="form-control @error('one_time_password') is-invalid @enderror"
                       name="one_time_password"
                       maxlength="6"
                       placeholder="Entrer les 6 chiffres"
                       required>

                @error('one_time_password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>

        <div class="row mb-0">
            <div class="col-md-8 offset-md-4">
                <button type="submit" class="btn btn-success">
                    Entrer
                </button>
            </div>
        </div>
    </form>
@endif

@endsection