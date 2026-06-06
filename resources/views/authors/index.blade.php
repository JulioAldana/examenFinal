@extends('layouts.app', ['title' => 'Autores - Biblioteca Examen'])

@section('content')
    <section class="page-title">
        <div>
            <h1>Autores</h1>
            <p class="summary">{{ $authors->count() }} autores registrados</p>
        </div>
    </section>

    <section class="grid">
        @foreach ($authors as $author)
            <article class="card">
                <h2>{{ $author->name }}</h2>
                <div class="meta">{{ $author->nationality }}</div>

                <ul>
                    @foreach ($author->books as $book)
                        <li>{{ $book->title }} <span class="meta">({{ $book->year }})</span></li>
                    @endforeach
                </ul>
            </article>
        @endforeach
    </section>
@endsection
