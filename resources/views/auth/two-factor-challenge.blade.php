@extends('theme')

@section('contenu')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border">
                <div class="card-body">
                    <h4 class="mb-3 text-center">Authentification à 2 facteurs</h4>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('two-factor.login') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Code de vérification</label>
                            <input type="text" name="code" class="form-control" placeholder="Entrer le code à 6 chiffres">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Valider
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection