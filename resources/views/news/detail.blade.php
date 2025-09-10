@extends('layouts.master')
@section('content')
<div class="container padding">
    <img src="{{ asset('/uploads/'.$news->thumbnail) }}" width="100%" height="500px" alt="">
    <div class="my-3">
        <h1 class="text-primary">{{ $news->title }}</h1>
        <span class="badge badge-primary">
            <a href="/categories/{{$news->category_id->id}}" style="text-decoration: none;">{{ $news->category->name }}</a>
        </span>
        <hr>
        <p>{{ $news->content }}</p>
        <hr>
        <h3>List Komentar</h3>
        @auth
        <hr>
        <form action="/comment/{{$news->id}}" method="POST">
            @csrf
            <div class="form-group">
                <textarea name="content" id="content" placeholder="Isi Komentar" class="form-control" cols="30" rows="10"></textarea>
            </div>
            @error('content')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <input type="submit" class="btn btn-primary btn-lg" value="kirim">
        </form>
        @endauth
        <hr>
        <a href="/" class="btn btn-lg btn-secondary">Home</a>
    </div>
</div>
@endsection