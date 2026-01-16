@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Book Details</h2>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">Back to Dashboard</a>

    <table class="table table-bordered">
        <tr>
            <th>Title</th>
            <td>{{ $book->title }}</td>
        </tr>
        <tr>
            <th>Price</th>
            <td>{{ $book->price }}</td>
        </tr>
        <tr>
            <th>Description</th>
            <td>{{ $book->description }}</td>
        </tr>
        <tr>
            <th>Author</th>
            <td>{{ $book->user->name }}</td>
        </tr>
    </table>

    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Delete</button>
    </form>
</div>
@endsection
