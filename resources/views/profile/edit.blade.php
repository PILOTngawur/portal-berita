@extends('layouts.master')

@section('content')
<div class="container paddding">
    <h1 class="text-primary my-2">Update Profile</h1>

    <form action="/profile/{{ $profile->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Age --}}
        <div class="form-group">
            <label for="age">Age</label>
            <input 
                type="number" 
                class="form-control" 
                id="age" 
                name="age" 
                value="{{ $profile->age }}"
            >
            @error('age')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        {{-- Biodata --}}
        <div class="form-group mt-3">
            <label for="bio">Biodata</label>
            <textarea 
                name="bio" 
                id="bio" 
                class="form-control" 
                cols="30" 
                rows="5"
            >{{ $profile->bio }}</textarea>
            @error('bio')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        {{-- Address --}}
        <div class="form-group mt-3">
            <label for="address">Address</label>
            <textarea 
                name="address" 
                id="address" 
                class="form-control" 
                cols="30" 
                rows="5"
            >{{ $profile->address }}</textarea>
            @error('address')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        {{-- Photo Profile --}}
        <div class="form-group mt-3">
            <label for="photo_profile">Photo Profile</label>
            <input 
                type="file" 
                name="photo_profile" 
                id="photo_profile" 
                class="form-control"
            >
            @error('photo_profile')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="btn btn-primary mt-4">Update</button>
    </form>
</div>
@endsection
