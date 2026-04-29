@extends('front.index')

@section('content')
<section class="container py-5">
    <div class="card p-4 mx-auto" style="max-width:700px;">
        <h3>Prendre rendez-vous</h3>

        <p><strong>Médecin :</strong> Dr {{ $docteur->name }}</p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('front.rdv.store', $docteur->id) }}">
            @csrf

            <label>Date :</label>
            <input type="date" name="date" class="form-control mb-3" required>

            <label>Heure :</label>
            <input type="time" name="heure" class="form-control mb-3" required>

            <label>Type de consultation :</label>
            <select name="type_consultation" class="form-control mb-3" required>
                <option value="">Choisir le type</option>
                <option value="en ligne">En ligne</option>
                <option value="au cabinet">Au cabinet</option>
            </select>

            <label>Message :</label>
            <textarea name="motif" class="form-control mb-3"
                      placeholder="Décrivez vos symptômes..." required></textarea>

            <button type="submit" class="btn btn-success">Confirmer</button>
        </form>
    </div>
</section>
@endsection