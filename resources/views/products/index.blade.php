@extends('master')
@section('title')
    <title>Categories</title>
@endsection

@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="font-weight-normal">Products</h1>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="text-primary"> Product List</h4>
                            <a href="{{ route('products.create') }}" class="btn btn-primary">Create a Category</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>SKU</th>
                                            <th>Product Name</th>
                                            <th>Category ID</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($products as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{$item->sku}}</td>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->category_id }}</td>
                                                <td>{{ $item->price }}</td>
                                                <td>{{ $item->stock }}</td>A
                                                <td>
                                                    <a href="#" class="btn btn-warning">Edit</a>
                                                    <form action="" method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger" type="submit">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center">No data found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
@endsection
