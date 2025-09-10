@extends('layouts.master')

@section('content')

<div class="container padding">
    <h1 class="text-primary my-3">Categories</h1>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <table class="table table-bordered">

        <div class="d-flex justify-content-between align-items-center">
            <p>Data</p>
            <a href={{ route ('category.create') }} class="btn btn-info btn-sm"><abbr title="Tambah data"><i class="fa fa-plus"></i></abbr></a>
        </div>

    
        <thead class="thead-dark">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $key => $item)
                <tr>
                    <th scope="row">{{ $key + 1 }}</th>
                    <td>{{ $item->name }}</td>
                    <form action="/categories/{{$item->id}}" method="post">
                     @csrf
                    <td><a href="/categories/{{$item->id}}/edit" class="btn btn-warning btn-sm"><abbr title="Tambah data"><i class="fa fa-pencil-square"></i></abbr></a>

                    @method('delete')

                    <button type="submit" class="btn btn-danger btn-sm">
                    <abbr title="Tambah data"> <i class="fa fa-trash"></i></abbr>    
                       
                    </button>
                    
                </form>
            </td>
            </tr>
            @empty
                <tr>
                    <td colspan="3">Tidak ada Data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection