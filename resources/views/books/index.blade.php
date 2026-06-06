@extends('layouts.app', ['title' => 'Libros - Biblioteca Examen'])

@section('content')
    <section class="page-title">
        <div>
            <h1>Libros</h1>
            <p class="summary">{{ $books->count() }} libros registrados</p>
        </div>
    </section>

    <table>
        <thead>
            <tr>
                <th>Titulo</th>
                <th>Anio</th>
                <th>Autor</th>
                <th>Nacionalidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr>
                    <td data-label="Titulo">{{ $book->title }}</td>
                    <td data-label="Anio">{{ $book->year }}</td>
                    <td data-label="Autor">{{ $book->author->name }}</td>
                    <td data-label="Nacionalidad">{{ $book->author->nationality }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
