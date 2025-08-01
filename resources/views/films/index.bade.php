@extends('layout')

@section('content')
    <h1>Catalogo Film</h1>
    @auth
        @if(Auth::user()->is_admin)
            <a href="{{ url('/films/create') }}" class="btn btn-primary">Aggiungi un nuovo film</a>
        @endif
    @endauth

    <div class="row">
        @foreach($films as $film)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="{{ $film->cover }}" class="card-img-top" alt="{{ $film->title }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $film->title }}</h5>
                        <p class="card-text">{{ Str::limit($film->description, 100) }}</p>
                        <a href="#" class="btn btn-primary">Dettagli</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection