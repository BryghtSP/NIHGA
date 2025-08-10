@extends('master')
@section('content')

    {{-- <link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css"
> --}}


    <h1 class="title">Book Index Page</h1>
    <table border="1" cellpadding = "10" cellspacing="10" class="table">
        <thead>
            <th>No</th>
            <th>Nama</th>
            <th>Penulis</th>
            <th>Penerbit</th>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{$book->nama}}</td>
                    <td>{{$book->penulis}}</td>
                    <td>{{$book->penerbit}}</td>
                    <td><a href="{{route('edit', $book->id)}}" class="btn btn-warning">Edit</a>
                    <form action="{{route('delete', $book->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </td>
                </tr>
            @endforeach
        </tbody>    
    </table>
    <a href="{{route('create')}}" class="btn btn-info">Create</a>


@endsection