@extends('master')
@section('title')
<title>Categories</title>
@endsection

@section('content')
<section class="section">
          <div class="section-header">
            <h1 class="font-weight-normal">Create Page</h1>
          </div>

          <div class="section-body">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-primary">Create a Category</h4>
                </div>
                <div class="card-body">
                    <form action="{{route('categories.store')}}" method="POST">
                        @csrf   
                        @method('POST')
                        <table class="table table-bordered">
                            <tr>
                                <td>Nama</td>
                                <td><Input type="text" name="name" class="form-control"></Input></td>
                            </tr>
                            <tr>
                                <td>&nbsp;</td>
                                <td><button class="btn btn-primary" type="submit">Create</button></td>
                            </tr>
                        </table>
                    </form>
                </div>
            </div>
    </div>
        </section>
@endsection