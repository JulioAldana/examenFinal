@extends('layouts.app')

@section('title', 'Catálogo de Libros')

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
            @forelse ($books as $book)
                <tr>
                    <td data-label="Titulo">{{ $book->title }}</td>
                    <td data-label="Anio">{{ $book->year }}</td>
                    <td data-label="Autor">{{ $book->author->name }}</td>
                    <td data-label="Nacionalidad">{{ $book->author->nationality }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">No hay libros registrados.</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
