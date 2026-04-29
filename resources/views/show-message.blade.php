@extends('master')

@section('title','Afficher message')

@section('contenu')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h5>Sujet du message</h5>
        </div>
        <div class="card-body">
            <p>{{ $message->sujet }}</p>
        </div>
    </div>
</div>
@endsection