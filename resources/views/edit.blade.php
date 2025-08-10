<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create</title>
    <link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css"
>
</head>
<body>
    <h1 class="title">Edit a Book</h1>
    <form action="{{route('update', $book->id)}}" method="POST">
        @csrf
        @method('PUT')
        <table class="table">
            <tbody>
                <tr>
                    <td>Nama</td>
                    <td><input class="input" type="text" name="nama" value="{{$book->nama}}"></td>
                </tr>
                <tr>
                    <td>Penulis</td>
                    <td><input class="input" type="text" name="penulis" value="{{$book->penulis}}"></td>
                </tr>
                <tr>
                    <td>Pengarang</td>
                    <td><input class="input" type="text" name="penerbit" value="{{$book->penerbit}}"></td>
                </tr>
                <tr>
                    <td>&nbsp</td>
                    <td><button class="button is-link" type="submit">Create</button></td>
                </tr>
            </tbody>
        </table>
        <a href="{{route('index')}}" class="button is-light">Cancel</a>
    </form>
</body>
</html>